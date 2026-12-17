<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tution_classes', function (Blueprint $table) {

            // ✅ Remove old or unused columns (only if they exist)
            if (Schema::hasColumn('tution_classes', 'start_date')) {
                $table->dropColumn('start_date');
            }
            if (Schema::hasColumn('tution_classes', 'end_date')) {
                $table->dropColumn('end_date');
            }
            if (Schema::hasColumn('tution_classes', 'scheduled_at')) {
                $table->dropColumn('scheduled_at');
            }

            // ✅ Add new fields (only if they don’t already exist)
            if (!Schema::hasColumn('tution_classes', 'topic_title')) {
                $table->string('topic_title')->after('subject_id');
            }

            if (!Schema::hasColumn('tution_classes', 'topic_description')) {
                $table->text('topic_description')->nullable()->after('topic_title');
            }

            if (!Schema::hasColumn('tution_classes', 'topic_duration')) {
                $table->string('topic_duration')->nullable()->comment('Duration in minutes')->after('topic_description');
            }

            if (!Schema::hasColumn('tution_classes', 'price_inr')) {
                $table->decimal('price_inr', 10, 2)->default(0)->after('topic_duration');
            }

            if (!Schema::hasColumn('tution_classes', 'price_usd')) {
                $table->decimal('price_usd', 10, 2)->default(0)->after('price_inr');
            }

            if (!Schema::hasColumn('tution_classes', 'booking_slots')) {
                $table->json('booking_slots')->nullable()->comment('e.g. [{"from":"10:00","to":"11:00"}]')->after('price_usd');
            }

            if (!Schema::hasColumn('tution_classes', 'meeting_method')) {
                $table->enum('meeting_method', ['zoom', 'google_meet', 'jitsi', 'team', 'microsoft_team'])
                      ->default('zoom')
                      ->after('booking_slots');
            }

            if (!Schema::hasColumn('tution_classes', 'meeting_link')) {
                $table->string('meeting_link')->nullable()->after('meeting_method');
            }

            if (!Schema::hasColumn('tution_classes', 'meeting_id')) {
                $table->string('meeting_id')->nullable()->after('meeting_link');
            }

            if (!Schema::hasColumn('tution_classes', 'meeting_password')) {
                $table->string('meeting_password')->nullable()->after('meeting_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tution_classes', function (Blueprint $table) {
            $table->dropColumn([
                'topic_title',
                'topic_description',
                'topic_duration',
                'price_inr',
                'price_usd',
                'booking_slots',
                'meeting_method',
                'meeting_link',
                'meeting_id',
                'meeting_password',
            ]);

            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamp('scheduled_at')->nullable();
        });
    }
};
