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
            $table->text('necessary_jobseeker_profiles_fields')->nullable()->after('status');
            $table->text('necessary_profile_meta_fields')->nullable()->after('necessary_jobseeker_profiles_fields');
            $table->text('additional_fields')->nullable()->after('necessary_profile_meta_fields');
            $table->enum('show_graph', ['yes', 'no'])->default('no')->after('additional_fields');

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
            $table->dropColumn([
                'necessary_jobseeker_profiles_fields',
                'necessary_profile_meta_fields',
                'additional_fields',
                'show_graph'
            ]);
        });
    }
};
