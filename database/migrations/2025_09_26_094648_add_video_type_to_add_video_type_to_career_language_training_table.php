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
        Schema::table('career_language_training', function (Blueprint $table) {
            $table->enum('video_type', ['vimeo', 'youtube', 'upload'])
                  ->default('vimeo')
                  ->after('video_path');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('career_language_training', function (Blueprint $table) {
            $table->dropColumn('video_type');
        });
    }
};
