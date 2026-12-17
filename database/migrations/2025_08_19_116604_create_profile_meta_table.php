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
        Schema::table('profile_meta', function (Blueprint $table) {
            $table->enum('job_type', ['permanent', 'contractual'])->nullable();
            $table->enum('nature_of_job', ['full_time', 'part_time'])->nullable();
            $table->enum('preferred_shift', ['day', 'night'])->nullable();

            $table->string('current_city')->nullable();
            $table->string('current_salary')->nullable();

            $table->text('profile_summary')->nullable();

            // Industries
            $table->enum('current_industry', [
                'IT',
                'Medical',
                'Finance',
                'Education',
                'Manufacturing',
                'Retail',
                'Hospitality',
                'Other'
            ])->nullable();

            // Departments
            $table->enum('current_department', [
                'Software Development',
                'HR',
                'Sales',
                'Marketing',
                'Operations',
                'Customer Support',
                'Administration',
                'Other'
            ])->nullable();

            $table->date('joining_date')->nullable();
            $table->text('current_experience')->nullable();
            $table->text('previous_experience')->nullable();

            $table->text('education_detail')->nullable();
            $table->boolean('disability_status')->default(false);
            $table->boolean('career_break')->default(false);

            $table->text('language_known')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('profile_meta');
    }
};