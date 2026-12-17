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
        Schema::create('tution_classes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('class_id')->comment('Class number, e.g., 1 to 12');
            $table->unsignedBigInteger('subject_id')->comment('Linked subject ID');
            $table->string('topic_title');
            $table->text('topic_description')->nullable();
            $table->string('topic_duration')->nullable(); 
            $table->decimal('price_inr', 10, 2)->default(0);
            $table->decimal('price_usd', 10, 2)->default(0);
            $table->dateTime('scheduled_at')->nullable();
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->enum('meeting_method', ['zoom', 'google_meet', 'jitsi', 'team', 'microsoft_team'])->default('zoom');
            $table->string('meeting_link')->nullable();
            $table->string('meeting_id')->nullable();
            $table->string('meeting_password')->nullable();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('tution_classes');
    }
};
