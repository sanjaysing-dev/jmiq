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
        Schema::create('job_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('company_name');
            $table->enum('job_type', ['Full-time', 'Part-time', 'Intern']);
            $table->string('salary_range')->nullable();
            $table->string('location');
            $table->integer('industry');
            $table->string('experience_required')->nullable();
            $table->date('application_deadline');
            $table->string('contact');
            $table->boolean('status')->default(true); // true = Active, false = Inactive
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
        Schema::dropIfExists('job_posts');
    }
};
