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
        Schema::create('test_assignments', function (Blueprint $table) {
             $table->id();
            $table->integer('test_id');
            $table->integer('user_id')->nullable();
            $table->string('role')->nullable(); // e.g., grade10, jobseeker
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
        Schema::dropIfExists('test_assignments');
    }
};
