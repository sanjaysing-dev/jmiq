<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('manage_questions', function (Blueprint $table) {
            // ✅ Add JSON column to store multiple technology IDs
            $table->json('technology_ids')->nullable()->after('time_limit');
        });
    }

    public function down(): void
    {
        Schema::table('manage_questions', function (Blueprint $table) {
            $table->dropColumn('technology_ids');
        });
    }
};
