<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('manage_questions', function (Blueprint $table) {
            // Add new columns
            $table->string('title')->after('category_id');
            $table->enum('difficulty', ['easy', 'medium', 'hard'])->default('easy')->after('type');
            $table->integer('time_limit')->default(1)->after('marks');
        });
    }

    public function down(): void
    {
        Schema::table('manage_questions', function (Blueprint $table) {
            $table->dropColumn(['title', 'difficulty', 'time_limit']);
        });
    }
};
