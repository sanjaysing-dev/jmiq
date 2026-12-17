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
        Schema::create('tution_class_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('tution_class_id')->index();
            $table->date('prefered_date')->nullable();
            $table->string('prefered_slot')->nullable();
            $table->string('payment_method')->nullable();
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->decimal('wallet_used', 10, 2)->default(0);
            $table->string('currency', 10)->default('INR');
            $table->string('order_id')->nullable();
            $table->string('payment_status', 50)->default('pending');
            $table->string('payment_id')->nullable();
            $table->longText('payment_response')->nullable();
            $table->timestamps();

            // Foreign keys (optional but recommended)
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('tution_class_id')->references('id')->on('tution_classes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('tution_class_subscriptions');
    }
};
