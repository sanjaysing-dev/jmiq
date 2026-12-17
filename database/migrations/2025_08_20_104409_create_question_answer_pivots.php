<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Main question_answers table
        Schema::create('question_answers', function (Blueprint $table) {
            $table->id();
            $table->text('question');
            $table->longText('answer');
            $table->string('keywords')->nullable();
            $table->timestamps();
        });

        // For classes
        Schema::create('question_answer_classroom', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_answer_id')->constrained('question_answers')->onDelete('cascade');
            $table->foreignId('classroom_id')->constrained()->onDelete('cascade');
            $table->unique(['question_answer_id', 'classroom_id'], 'qa_class_unique');
        });

        // For subjects
        Schema::create('question_answer_subject', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_answer_id')->constrained('question_answers')->onDelete('cascade');
            $table->foreignId('class_subject_id')->constrained()->onDelete('cascade');
            $table->unique(['question_answer_id', 'class_subject_id'], 'qa_subject_unique');
        });

        // For topics
        Schema::create('question_answer_topic', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_answer_id')->constrained('question_answers')->onDelete('cascade');
            $table->foreignId('topic_id')->constrained()->onDelete('cascade');
            $table->unique(['question_answer_id', 'topic_id'], 'qa_topic_unique');
        });
    }

    public function down(): void {
        Schema::dropIfExists('question_answer_topic');
        Schema::dropIfExists('question_answer_subject');
        Schema::dropIfExists('question_answer_classroom');
        Schema::dropIfExists('question_answers');
    }
};
