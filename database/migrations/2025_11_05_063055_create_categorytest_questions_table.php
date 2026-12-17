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
    public function up(): void
    {
        Schema::create('categorytest_questions', function (Blueprint $table) {
            $table->id();
            $table->integer('category_test_id');
            $table->string('question_text');
            $table->enum('question_type', ['rating', 'text', 'multiple_choice'])->default('rating');
            $table->unsignedTinyInteger('max_rating')->default(5);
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
        Schema::dropIfExists('categorytest_questions');
    }
};
