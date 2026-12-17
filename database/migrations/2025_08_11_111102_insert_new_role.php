<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        $exists = DB::table('roles')->where('slug', 'company')->exists();

        if (! $exists) {
            DB::table('roles')->insert([
                'name'        => 'Company',
                'slug'        => 'company',
                'permissions'  => json_encode([]),
                'status'      => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        DB::table('roles')->where('slug', 'company')->delete();
    }
};
