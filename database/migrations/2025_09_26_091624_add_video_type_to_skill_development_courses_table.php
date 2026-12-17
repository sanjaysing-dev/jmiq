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
        Schema::table('skill_development_courses', function (Blueprint $table) {
            $table->enum('video_type', ['vimeo', 'youtube', 'upload'])
                  ->default('vimeo')
                  ->before('video_url');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('skill_development_courses', function (Blueprint $table) {
            $table->dropColumn('video_type');
        });
    }
};
