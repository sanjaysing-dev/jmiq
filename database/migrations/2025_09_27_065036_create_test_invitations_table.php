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
    Schema::create('test_invitations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('test_id')->constrained('manage_tests')->cascadeOnDelete();
        $table->string('email');
        $table->string('name')->nullable();
        $table->string('token', 80)->unique();
        $table->enum('status', ['pending','sent','accepted'])->default('pending');
        $table->timestamp('sent_at')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('test_invitations');
    }
};
