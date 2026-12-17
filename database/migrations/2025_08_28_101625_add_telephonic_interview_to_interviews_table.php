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
        Schema::table('interviews', function (Blueprint $table) {
            $table->dateTime('scheduled_time')->nullable()->default(null)->change();
            $table->string('room_id')->nullable()->default(null)->change();
            $table->timestamp('telephonic_interview')->nullable()->after('scheduled_time');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('interviews', function (Blueprint $table) {
            $table->string('room_id')->nullable(false)->change();
            $table->dateTime('scheduled_time')->nullable(false)->change();
            $table->dropColumn('telephonic_interview');
        });
    } 
};
