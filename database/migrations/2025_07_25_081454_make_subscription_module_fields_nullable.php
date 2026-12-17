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
        Schema::table('subscription_module', function (Blueprint $table) {
            $table->text('description')->nullable()->change();
            $table->string('image')->nullable()->change();
            $table->decimal('price_inr', 8, 2)->nullable()->change();
            $table->decimal('price_usd', 8, 2)->nullable()->change();
            $table->unsignedBigInteger('course_id')->nullable()->change();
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
