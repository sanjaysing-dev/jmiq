<?php 

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('test_answers', function (Blueprint $table) {
            if (!Schema::hasColumn('test_answers', 'marks')) {
                $table->decimal('marks', 8, 2)->nullable()->after('selected_option')->comment('Marks given for the answer');
            }
        });
    }

    public function down(): void
    {
        Schema::table('test_answers', function (Blueprint $table) {
            if (Schema::hasColumn('test_answers', 'marks')) {
                $table->dropColumn('marks');
            }
        });
    }
};
