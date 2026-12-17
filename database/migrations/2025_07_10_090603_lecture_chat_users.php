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
     Schema::create('lecture_chat_users', function (Blueprint $table) {
    $table->id();
    $table->foreignId('lecture_id');
    $table->foreignId('user_id');
    $table->text('group_id');
    $table->enum('status', ['pending', 'joined', 'rejected'])->default('pending');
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
        Schema::dropIfExists('lecture_chat_users');
    }
};
