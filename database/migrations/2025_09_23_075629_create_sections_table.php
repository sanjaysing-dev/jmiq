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
        Schema::create('manage_test_sections', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('test_id'); // kis test me section hai
        $table->string('name'); // e.g. "Maths Section", "Reasoning Section"
        $table->timestamps();

        $table->foreign('test_id')->references('id')->on('manage_tests')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sections');
    }
};
