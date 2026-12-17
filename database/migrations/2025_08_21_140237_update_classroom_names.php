<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            DB::table('classrooms')
                ->where('name', 'Grade ' . $i)
                ->update(['name' => 'Class ' . $i]);
        }
    }

    public function down(): void
    {
        // Rollback (optional): switch back to Grade
        for ($i = 1; $i <= 12; $i++) {
            DB::table('classrooms')
                ->where('name', 'Class ' . $i)
                ->update(['name' => 'Grade ' . $i]);
        }
    }
};
