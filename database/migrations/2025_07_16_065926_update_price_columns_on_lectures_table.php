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
            $table->dropColumn('price'); 

            $table->decimal('price_inr', 10, 2)->default(0)->after('title');
            $table->decimal('price_usd', 10, 2)->default(0)->after('price_inr');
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
            $table->dropColumn('price_inr');
            $table->dropColumn('price_usd');

            $table->decimal('price', 10, 2)->default(0)->after('title');
        });
    }
};
