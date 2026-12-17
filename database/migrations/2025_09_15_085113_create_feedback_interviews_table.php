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
        Schema::create('feedback_interviews', function (Blueprint $table) {

            $table->id();
            $table->unsignedBigInteger('sender_id');
            $table->enum('receiver_role', ['employer', 'jobseeker']);
            $table->text('feedback');
            $table->string('room_id');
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
        Schema::dropIfExists('feedback_interviews');
    }
};
