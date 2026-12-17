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
        Schema::create('company_quiz_invitation', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); 
            $table->enum('sent_invitation', ['true', 'false'])->default('false');
            $table->integer('quiz_id');
            $table->enum('test_attempt', ['true', 'false'])->default('false');
            $table->timestamp('sent_invitation_date')->nullable();
            $table->timestamp('test_start_date')->nullable();
            $table->timestamp('test_expire_date')->nullable();
            $table->timestamp('test_attempt_date')->nullable();
            $table->enum('cancel_invitation', ['true', 'false'])->default('false');
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')->on('users')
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
        Schema::dropIfExists('company_quiz_invitation');
    }
};
