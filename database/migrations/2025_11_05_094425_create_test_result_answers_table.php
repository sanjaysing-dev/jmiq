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
    Schema::create('test_result_answers', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('achievestudent_id')->nullable();
        $table->unsignedBigInteger('category_test_id')->nullable();
        $table->unsignedBigInteger('question_id')->nullable();
        $table->string('month_year'); 
        $table->integer('rating')->nullable(); 
        $table->json('answers')->nullable();   
        $table->float('average_score')->nullable(); 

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
        Schema::dropIfExists('test_result_answers');
    }
};
