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
        Schema::create('subscription_module', function (Blueprint $table) {
            $table->id();
            $table->string('module_name');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->decimal('price_inr', 8, 2)->default(0.00);
            $table->decimal('price_usd', 8, 2)->default(0.00);
             $table->unsignedBigInteger('course_id')->nullable();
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
        Schema::dropIfExists('subscription_module');
    }
};
