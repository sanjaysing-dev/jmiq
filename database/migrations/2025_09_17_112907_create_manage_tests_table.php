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
        Schema::create('manage_tests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('duration')->comment('in minutes');
            $table->integer('total_questions')->default(0);
            $table->integer('total_sections')->default(0);
            $table->integer('total_points')->default(0);
            $table->integer('candidate_count')->default(0);
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->unsignedBigInteger('created_by');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('manage_tests');
    }
};
