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
        Schema::table('test_user_suggestions', function (Blueprint $table) {
            $table->unsignedBigInteger('result_category_id')->nullable()->after('suggestion');
            $table->enum('show_result', ['yes', 'no'])->default('no')->after('result_category_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('test_user_suggestions', function (Blueprint $table) {
            $table->dropColumn(['result_category_id', 'show_result']);
        });
    }
};
