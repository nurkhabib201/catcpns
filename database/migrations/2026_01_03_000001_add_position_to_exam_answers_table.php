<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('exam_answers', 'position')) {
            Schema::table('exam_answers', function (Blueprint $table) {
                // Urutan tampil soal dalam sesi (1..N). Null untuk sesi lama.
                $table->unsignedSmallInteger('position')->nullable()->after('question_id')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('exam_answers', 'position')) {
            Schema::table('exam_answers', function (Blueprint $table) {
                $table->dropColumn('position');
            });
        }
    }
};
