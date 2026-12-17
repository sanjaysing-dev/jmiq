<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Carbon\Carbon;
use Throwable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ExpireSubscriptions extends Command
{
    protected $signature = 'subscriptions:expire';
    protected $description = 'Expire user subscriptions and set enrolls.status = \'0\' if expired';

    public function handle()
    {
        $this->info("🔍 Checking subscriptions...");

        $expiredCount = 0;
        $errorCount   = 0;
        $processed    = 0;

        // Keep your original eager-load: users -> checkouts -> enrolls -> enrollable
        $users = User::with([
            'checkouts.enrolls.enrollable' => function ($q) {
                // select only fields we need from the enrollable (course)
                $q->select(['id','is_free','payment_type']);
            }
        ])->get();

        foreach ($users as $user) {
            try {
                foreach ($user->checkouts as $checkout) {
                    try {
                        // skip if no enrolls on this checkout
                        if (! isset($checkout->enrolls) || $checkout->enrolls->isEmpty()) {
                            continue;
                        }

                        foreach ($checkout->enrolls as $enroll) {
                            $processed++;

                            try {
                                // enroll.status is ENUM('1','0') — treat as string
                                if ((string) data_get($enroll, 'status') !== '1') {
                                    continue;
                                }

                                $course = $enroll->enrollable;

                                // skip if no enrollable or course marked free
                                if (! $course || (string) data_get($course, 'is_free') === '1') {
                                    continue;
                                }

                                // skip non-subscription courses; we only handle subscription expiries here
                                if ((string) data_get($course, 'payment_type') !== 'subscription') {
                                    continue;
                                }

                                // prefer enroll.sub_type (the actual chosen plan), fallback to course subscription_duration
                                $subType = data_get($enroll, 'sub_type');

                                if (! $subType) {
                                    // Can't determine subscription length — skip
                                    continue;
                                }

                                // start date: prefer enroll.created_at, fallback to checkout.created_at
                                $startedAtRaw = data_get($enroll, 'created_at') ?: data_get($checkout, 'created_at') ?: now();
                                $startedAt = Carbon::parse($startedAtRaw);

                                // compute expiry
                                $expiresAt = match ($subType) {
                                    'weekly'      => $startedAt->copy()->addWeek(),
                                    'monthly'     => $startedAt->copy()->addMonth(),
                                    'quarterly'   => $startedAt->copy()->addMonths(3),
                                    'semi_yearly' => $startedAt->copy()->addMonths(6),
                                    'yearly'      => $startedAt->copy()->addYear(),
                                    default       => null,
                                };

                                if (! $expiresAt) {
                                    // unknown subscription type — skip
                                    continue;
                                }

                                // if expired -> update enrolls.status = '0'
                                if (now()->gte($expiresAt)) {
                                    try {
                                        DB::table('enrolls')
                                            ->where('id', $enroll->id)
                                            ->update([
                                                'status'     => '0', // must be string for ENUM
                                                'updated_at' => now(),
                                            ]);

                                        $expiredCount++;
                                        $this->line(sprintf(
                                            "⏰ Expired enroll #%d (user: %s) — checkout #%s, course #%s, subType: %s, started: %s, expired: %s",
                                            $enroll->id,
                                            $user->id ?? 'N/A',
                                            $checkout->id ?? 'N/A',
                                            $course->id ?? 'N/A',
                                            $subType,
                                            $startedAt->toDateTimeString(),
                                            $expiresAt->toDateTimeString()
                                        ));
                                    } catch (Throwable $u) {
                                        $errorCount++;
                                        $this->warn("⚠️ Failed to update enroll #{$enroll->id}: " . $u->getMessage());
                                        Log::error('ExpireSubscriptions:update failed', [
                                            'enroll_id'   => $enroll->id,
                                            'checkout_id' => data_get($checkout, 'id'),
                                            'user_id'     => $user->id ?? null,
                                            'error'       => $u->getMessage(),
                                            'trace'       => $u->getTraceAsString(),
                                        ]);
                                    }
                                }
                            } catch (Throwable $e) {
                                $errorCount++;
                                $this->warn("⚠️ Error processing enroll #".data_get($enroll, 'id')." (checkout #{$checkout->id}, user #{$user->id}): " . $e->getMessage());
                                Log::error('ExpireSubscriptions:enroll processing error', [
                                    'user_id'     => $user->id ?? null,
                                    'checkout_id' => $checkout->id ?? null,
                                    'enroll_id'   => data_get($enroll, 'id'),
                                    'error'       => $e->getMessage(),
                                    'trace'       => $e->getTraceAsString(),
                                ]);
                                continue; // move to next enroll
                            }
                        } // end enrolls loop
                    } catch (Throwable $e) {
                        $errorCount++;
                        $this->warn("⚠️ Error in checkout #{$checkout->id} for user #{$user->id}: " . $e->getMessage());
                        Log::error('ExpireSubscriptions:checkout error', [
                            'user_id'     => $user->id ?? null,
                            'checkout_id' => $checkout->id ?? null,
                            'error'       => $e->getMessage(),
                            'trace'       => $e->getTraceAsString(),
                        ]);
                        continue; // next checkout
                    }
                } // end checkout loop
            } catch (Throwable $e) {
                $errorCount++;
                $this->warn("⚠️ Error for user #{$user->id}: " . $e->getMessage());
                Log::error('ExpireSubscriptions:user error', [
                    'user_id' => $user->id ?? null,
                    'error'   => $e->getMessage(),
                    'trace'   => $e->getTraceAsString(),
                ]);
                continue; // next user
            }
        } // end users loop

        $this->info("✅ Processed: {$processed}. Expired enrolls: {$expiredCount}. Errors: {$errorCount}.");

        return Command::SUCCESS;
    }
}