<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('question_answers', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('question');
        });

        // Generate slugs for existing questions
        $questions = DB::table('question_answers')->get();

        foreach ($questions as $question) {
            $slug = Str::slug($question->question);
            $originalSlug = $slug;
            $count = 1;

            // ensure unique slug
            while (DB::table('question_answers')->where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $count++;
            }

            DB::table('question_answers')->where('id', $question->id)->update([
                'slug' => $slug
            ]);
        }

        // finally make slug unique and not nullable
        Schema::table('question_answers', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('question_answers', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
