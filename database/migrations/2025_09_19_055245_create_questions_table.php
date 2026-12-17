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
    Schema::create('manage_questions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')
              ->constrained('manage_categories')
              ->onDelete('cascade');
        
        $table->string('title'); 
        $table->text('question_text');

        $table->enum('type', ['mcq', 'true_false', 'short'])->default('mcq');

        $table->enum('difficulty', ['easy', 'medium', 'hard'])->default('easy'); // 👈 Difficulty level

        $table->integer('marks')->default(1);
        $table->integer('time_limit')->default(1);
        $table->unsignedBigInteger('created_by')->nullable();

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
        Schema::dropIfExists('manage_questions');
    }
};
