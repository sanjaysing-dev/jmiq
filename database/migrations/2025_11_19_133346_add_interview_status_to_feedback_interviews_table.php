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
        Schema::table('feedback_interviews', function (Blueprint $table) {
            $table->string('interview_status')->nullable()->after('room_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('feedback_interviews', function (Blueprint $table) {
            $table->dropColumn('interview_status');
        });
    }
};
