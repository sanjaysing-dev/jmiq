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
        Schema::table('manage_tests', function (Blueprint $table) {
            $table->integer('cutoff')->default(40)->after('duration'); 
            $table->longText('instructions')->nullable()->after('cutoff');
            $table->string('difficulty')->nullable()->after('instructions'); 
            $table->string('tags')->nullable()->after('difficulty'); 
        });
    }

    public function down(): void
    {
        Schema::table('manage_tests', function (Blueprint $table) {
            $table->dropColumn(['cutoff', 'instructions', 'difficulty', 'tags']);
        });
    }
};
