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
        Schema::create('upcoming_exams', function (Blueprint $table) {
            $table->id();
            $table->text('title');
            $table->text('tagline')->nullable();
            $table->date('test_date')->nullable();
            $table->integer('country');
            $table->integer('exam_category_id');
            $table->text('seo_title')->nullable();
            $table->text('overview')->nullable();
            $table->text('how_to_prepare')->nullable();
            $table->text('important_dates')->nullable();
            $table->text('important_links')->nullable();
            $table->text('image')->nullable();
            $table->bigInteger('image_media_id')->nullable();
            $table->text('meta_title')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->text('meta_image')->nullable();
            $table->text('meta_description')->nullable();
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
        Schema::dropIfExists('upcoming_exams');
    }
};
