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
        if (!Schema::hasTable('skill_development_documents')) {
            Schema::create('skill_development_documents', function (Blueprint $table) {
                $table->id();
                $table->string('title'); 
                $table->text('description')->nullable();
                $table->longText('skill_id')->nullable();
                $table->string('documents'); 
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('skill_developmenmt_documents');
    }
};
