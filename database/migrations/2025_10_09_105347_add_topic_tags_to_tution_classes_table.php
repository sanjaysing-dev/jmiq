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
        Schema::table('tution_classes', function (Blueprint $table) {
            $table->json('topic_tags')->nullable()->after('topic_description');
            $table->string('topic_image')->nullable()->after('topic_tags');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tution_classes', function (Blueprint $table) {
             $table->dropColumn(['topic_tags', 'topic_image']);
        });
    }
};
