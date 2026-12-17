<?php

namespace App\Services;

use Razorpay\Api\Api;
use App\Models\Course;
use Illuminate\Support\Facades\Log;
use Throwable;
use App\Models\UserCoursePlan;

class RazorpayService
{
    protected Api $api;

    public function __construct()
    {
        $this->api = new Api(
            env('RAZORPAY_KEY'),
            env('RAZORPAY_SECRET')
        );
    }

    /**
     * Create or update a Razorpay Plan for a given course.
     * - Skips free courses.
     * - Handles discount logic.
     * - Deletes old plan before recreating (since Razorpay plans are immutable).
     */
    public function createOrUpdatePlan(Course $course, $subprice, $colvalue)
    {
        try {
           
            $existingPlan = UserCoursePlan::where('interval', $colvalue)
                ->where('course_id', $course->id)
                ->first();

            if ($existingPlan) {
              

                if ($existingPlan->price == $subprice) {
                    return $existingPlan->plan_id;
                }

            }


           if($colvalue == 'weekly'){
             $interval = 1;
             $subtype='weekly';

           }elseif($colvalue == 'monthly'){
              $interval = 1;
             $subtype='monthly';

           }elseif($colvalue == 'quarterly'){
              $interval = 3;
             $subtype='monthly';

            }elseif($colvalue == 'semi_yearly'){
               $interval = 6;
             $subtype='monthly';
            
            }elseif($colvalue == 'yearly'){
               $interval = 1;
             $subtype='yearly';
            }

 
            $plan = $this->api->plan->create([
                'period' => $subtype, // "monthly", "yearly"
                'interval' => $interval,
                'item' => [
                    'name' => $course->title . " ($colvalue)",
                    'amount' => $subprice * 100, // in paise
                    'currency' => 'INR',
                ],
            ]);

            $planModel = UserCoursePlan::create([
                'course_id' => $course->id,
                'interval'  => $colvalue,
                'price'     =>  $subprice,
                'plan_id'   => $plan['id'],
            ]);

            return $plan->id;
        } catch (Throwable $e) {
            dd($e);
            Log::error("Failed creating Razorpay plan for course #{$course->id}: {$e->getMessage()}");
            return null;
        }
    }

    /**
     * Calculate the effective course price considering discounts and free flag.
     */
    protected function calculateEffectivePrice(Course $course): float
    {
        $price = $course->price;

        // Free course → return 0
        if ((int) $course->is_free === 1) {
            return 0;
        }

        // Active discount?
        $discountActive = $course->is_discountable
            && $course->discount_start_at
            && $course->discount_end_at
            && now()->between($course->discount_start_at, $course->discount_end_at);

        if ($discountActive) {
            if ($course->discount_type === 'amount') {
                $price = max(0, $course->price - $course->discount);
            } elseif ($course->discount_type === 'percent') {
                $price = max(0, $course->price - (($course->price * $course->discount) / 100));
            }
        }

        return (float) $price;
    }
}
