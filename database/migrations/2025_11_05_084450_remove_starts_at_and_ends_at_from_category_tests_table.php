<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('category-tests', function (Blueprint $table) {
            $table->dropColumn(['starts_at', 'ends_at']);
        });
    }

    /**
     * Reverse the migrations (if you rollback).
     */
    public function down(): void
    {
        Schema::table('category_tests', function (Blueprint $table) {
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
        });
    }
};
