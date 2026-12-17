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
        Schema::create('user_course_plans', function (Blueprint $table) {
            $table->id();
            $table->string('interval');
            $table->unsignedBigInteger('course_id');
            $table->string('plan_id')->unique(); // Razorpay Plan ID
            $table->decimal('price', 10, 2);     // Plan price at creation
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
        // 
    }
};
