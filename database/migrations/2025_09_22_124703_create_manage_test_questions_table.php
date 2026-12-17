<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateManageTestQuestionsTable extends Migration
{
    public function up()
    {
        Schema::create('manage_test_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('test_id');
            $table->unsignedBigInteger('question_id');
            $table->unsignedBigInteger('section_id')->nullable();
            $table->integer('marks')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();

            $table->foreign('test_id')->references('id')->on('manage_tests')->onDelete('cascade');
            $table->foreign('question_id')->references('id')->on('manage_questions')->onDelete('cascade');

            $table->unique(['test_id','question_id']); // prevent duplicates
        });
    }

    public function down()
    {
        Schema::dropIfExists('manage_test_questions');
    }
}

