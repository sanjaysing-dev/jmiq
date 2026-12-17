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
        Schema::table('company_quiz_invitation', function (Blueprint $table) {
            // Drop unwanted columns
            $table->dropColumn([
                'test_attempt',
                'test_start_date',
                'test_expire_date',
                'test_attempt_date',
                'cancel_invitation',
            ]);

            $table->unsignedBigInteger('company_id')->after('user_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('company_quiz_invitation', function (Blueprint $table) {
            $table->dropColumn('company_id');

            $table->integer('test_attempt')->nullable();
            $table->dateTime('test_start_date')->nullable();
            $table->dateTime('test_expire_date')->nullable();
            $table->dateTime('test_attempt_date')->nullable();
            $table->boolean('cancel_invitation')->default(0);
        });
    }
};
