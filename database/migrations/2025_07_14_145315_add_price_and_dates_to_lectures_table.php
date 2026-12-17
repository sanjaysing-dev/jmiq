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
        Schema::table('lectures', function (Blueprint $table) {
            $table->decimal('price', 8, 2)->default(0.00)->after('meeting_password');
            $table->timestamp('start_date')->nullable()->after('price');
            $table->timestamp('end_date')->nullable()->after('start_date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
       Schema::table('lectures', function (Blueprint $table) {
            $table->dropColumn(['price', 'start_date', 'end_date']);
        });
    }
};
