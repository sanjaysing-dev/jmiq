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
        // ✅ Step 1: Change the ENUM definition to include "pending"
        DB::statement("ALTER TABLE job_applications MODIFY COLUMN status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending'");
    }

    public function down(): void
    {
        // ✅ Step 2: Revert to old definition if rolled back
        DB::statement("ALTER TABLE job_applications MODIFY COLUMN status ENUM('accepted', 'rejected') DEFAULT 'accepted'");
    }
};
