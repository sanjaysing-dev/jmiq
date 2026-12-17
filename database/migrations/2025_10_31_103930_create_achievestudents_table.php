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
        Schema::create('achievestudents', function (Blueprint $table) {
            $table->id();
            $table->string('student_id')->unique();
            $table->string('full_name');
            $table->string('class_grade');
            $table->string('school_name')->nullable();
            $table->date('dob')->nullable();
            $table->enum('gender', ['Male', 'Female', 'Other'])->nullable();
            $table->string('parent_name')->nullable();
            $table->string('parent_contact', 15)->nullable();
            $table->string('email')->nullable();
            $table->string('city_state')->nullable();
            $table->string('profile_photo')->nullable();

            // Interest Fields
            $table->json('favorite_subjects')->nullable();
            $table->json('least_favorite_subjects')->nullable();
            $table->string('career_target')->nullable();
            $table->integer('career_interest_level')->nullable();
            $table->json('learning_modes')->nullable();
            $table->integer('study_hours_per_day')->nullable();
            $table->json('known_languages')->nullable();
            $table->string('language_goal')->nullable();
            $table->string('favorite_sport')->nullable();
            $table->integer('sport_hours_week')->nullable();
            $table->json('hobbies')->nullable();
            $table->integer('extra_activity_hours')->nullable();
            $table->text('motivation_reason')->nullable();
            $table->string('inspiration')->nullable();
            $table->integer('confidence')->nullable();
            $table->integer('time_management')->nullable();
            $table->integer('stress_level')->nullable();

            // Monthly Self Assessment
            $table->string('month_year')->nullable();
            $table->json('subjects_revised')->nullable();
            $table->text('new_topics')->nullable();
            $table->float('avg_study_hours')->nullable();
            $table->float('extra_activity_hours_month')->nullable();
            $table->float('sports_hours_month')->nullable();
            $table->enum('confidence_change', ['Increased', 'Decreased', 'Same'])->nullable();
            $table->text('difficult_topics')->nullable();
            $table->text('next_goal')->nullable();
            $table->text('feedback')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('achievestudents');
    }
};
