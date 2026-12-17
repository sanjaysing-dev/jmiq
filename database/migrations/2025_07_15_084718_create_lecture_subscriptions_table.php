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
        Schema::create('lecture_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('lecture_id');
            $table->unsignedBigInteger('course_id');
            $table->timestamp('preferred_date')->nullable();
            $table->string('payment_method')->nullable();      
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->decimal('wallet_used', 10, 2)->default(0);
            $table->string('currency', 10)->default('INR');
            $table->string('order_id')->nullable();
            $table->string('payment_status')->default('pending'); 
            $table->string('payment_id')->nullable();
            $table->longText('payment_response')->nullable();     
            $table->timestamps();

            // Optional: Add foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('lecture_id')->references('id')->on('lectures')->onDelete('cascade');
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lecture_subscriptions');
    }
};
