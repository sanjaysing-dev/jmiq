<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLiveInterviewsTable extends Migration
{
    public function up()
    {
        Schema::create('live_interviews', function (Blueprint $table) {
            $table->id();

            // Metadata
            $table->unsignedBigInteger('job_id');               // Job applied for
            $table->unsignedBigInteger('candidate_id');         // Candidate user ID
            $table->unsignedBigInteger('interviewer_id');       // Interviewer user ID (company HR or similar)

            // Session Info
            $table->timestamp('scheduled_at');                  // Date & time of scheduled interview
            $table->string('join_link_candidate');              // URL for candidate to join
            $table->string('join_link_interviewer');            // URL for interviewer to join

            // Recording Info
            $table->string('recording_url')->nullable();        // Saved video URL (if recording enabled)
            $table->timestamp('recording_expiry')->nullable();  // Auto-delete after 30 days

            // Status
            $table->enum('status', ['scheduled', 'in_progress', 'completed', 'cancelled'])->default('scheduled');

            $table->timestamps();            
            
        });
    }

    public function down()
    {
        Schema::dropIfExists('live_interviews');
    }
}

?>