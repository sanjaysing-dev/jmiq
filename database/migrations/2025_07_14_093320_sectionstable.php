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
        Schema::create('testsections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_id');
            $table->string('title');
            $table->integer('duration');                  // in minutes
            $table->unsignedInteger('order')->default(1); // Section order
             $table->unsignedInteger('question_count')->default(0);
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
        Schema::dropIfExists('testsections');
    }
};
