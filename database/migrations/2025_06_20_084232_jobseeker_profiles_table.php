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
        Schema::create('jobseeker_profiles', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->string('highest_qualification');
            $table->integer('graduation_year');
            $table->string('university');
            $table->string('specialization');
            $table->string('employment_status');
            $table->string('work_experience')->nullable();
            $table->string('current_job_title')->nullable();
            $table->string('current_company')->nullable();
            $table->string('preferred_job_roles');
            $table->string('preferred_industry');
            $table->string('preferred_locations');
            $table->string('key_skills');
            $table->string('languages_known');
            $table->text('certifications')->nullable();
            $table->string('resume_path')->nullable();
            $table->string('willing_to_relocate');
            $table->string('notice_period');
            $table->string('expected_salary')->nullable();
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
        Schema::dropIfExists('jobseeker_profiles');
    }
};
