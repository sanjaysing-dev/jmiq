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
        Schema::create('test_feedback', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('test_id')->index()->nullable();
            $table->tinyInteger('q1')->nullable()->comment('Overall experience rating 1-10');
            $table->tinyInteger('q2')->nullable()->comment('Ease of understanding 1-10');
            $table->tinyInteger('q3')->nullable()->comment('Recommendation rating 1-10');
            $table->text('comments')->nullable()->comment('User comments');
            $table->timestamps();

            // optional foreign keys
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            // $table->foreign('test_id')->references('id')->on('tests')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_feedback');
    }
};
