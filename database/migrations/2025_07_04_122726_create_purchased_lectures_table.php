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
        Schema::create('purchased_lectures', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('lecture_id');
            $table->string('payment_method')->nullable(); // wallet / razorpay
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->decimal('wallet_used', 10, 2)->default(0);
            $table->string('currency')->nullable(); 
            $table->string('order_id')->nullable(); 
            $table->string('payment_status')->default('pending'); // success, failed, pending
            $table->string('payment_id')->nullable();             // Razorpay ID or txn ID
            $table->text('payment_response')->nullable();
             $table->dateTime('start_date');
            $table->dateTime('end_date');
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
        Schema::dropIfExists('purchased_lectures');
    }
};
