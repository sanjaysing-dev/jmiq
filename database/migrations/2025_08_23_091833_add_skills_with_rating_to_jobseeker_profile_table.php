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
        Schema::table('jobseeker_profiles', function (Blueprint $table) {
            $table->json('skills_with_rating')->nullable()->after('key_skills');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('jobseeker_profiles', function (Blueprint $table) {
            $table->dropColumn('skills_with_rating');
        });
    }
};
