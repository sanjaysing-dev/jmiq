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
        Schema::table('resume_templates', function (Blueprint $table) {
            $table->boolean('latest_structure')
                  ->default(0)
                  ->after('show_graph'); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
       Schema::table('resume_templates', function (Blueprint $table) {
            $table->dropColumn('latest_structure');
        });
    }
};
