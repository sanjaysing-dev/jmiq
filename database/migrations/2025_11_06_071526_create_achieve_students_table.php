<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('achieve_students', function (Blueprint $table) {
            $table->id();

            // 🔑 Relations
            $table->unsignedBigInteger('user_id')->index();
            $table->string('student_id')->unique();

            // 📅 Month-Year (tracking)
            $table->string('month_year', 20)->nullable();

            // ===================== STEP 1: Personal Information =====================
            $table->string('full_name')->nullable();
            $table->string('class_grade', 10)->nullable();
            $table->string('school_name')->nullable();
            $table->date('dob')->nullable();
            $table->string('gender', 20)->nullable();
            $table->string('parent_name')->nullable();
            $table->string('parent_contact', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('city_state')->nullable();
            $table->string('profile_photo')->nullable();

            // ===================== STEP 2: Interests & Subjects =====================
            $table->json('favorite_subjects')->nullable();
            $table->json('interested_subject')->nullable();
            $table->json('subject_hours')->nullable();

            // 🗣️ Languages
            $table->json('known_languages')->nullable();
            $table->string('language_goal')->nullable();

            // 🎯 Career Goals
           $table->json('career_target')->nullable();
            $table->integer('career_interest_level')->nullable();

            // 🏃 Sports
            $table->json('favorite_sport')->nullable();
            $table->json('sport_hours')->nullable();

            // 🎨 Hobbies
            $table->json('hobbies')->nullable();
            $table->json('hobby_hours')->nullable();

            // 💭 Motivation & Ratings
            $table->text('motivation_reason')->nullable();
            $table->string('inspiration')->nullable();
            $table->integer('confidence')->nullable();
            $table->integer('time_management')->nullable();
            $table->integer('stress_level')->nullable();

            $table->json('least_favorite_subjects')->nullable();
            $table->json('learning_modes')->nullable();


            // 🕒 Meta
            $table->timestamps();
            $table->softDeletes();

            // 🧩 Indexes
            $table->index(['user_id', 'month_year']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('achieve_students');
    }
};
