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
        Schema::create('company_quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('section_id'); 
            $table->enum('type', ['mcq', 'true_false', 'short_answer']);
            $table->text('question');
            $table->text('options')->nullable();
            $table->text('correct_answer');
            $table->timestamps();

            $table->foreign('section_id')
                ->references('id')->on('company_quiz_section')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('company_quiz_questions');
    }
};
