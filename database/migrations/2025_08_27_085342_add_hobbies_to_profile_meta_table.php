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
        Schema::table('profile_meta', function (Blueprint $table) {
            $table->text('hobbies')->nullable()->after('education_detail');
             $table->text('activities')->nullable()->after('hobbies');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('profile_meta', function (Blueprint $table) {
            $table->dropColumn('hobbies');
            $table->dropColumn('activities');
        });
    }
};
