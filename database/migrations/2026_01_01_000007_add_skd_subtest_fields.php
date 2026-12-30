<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->string('category', 10)->nullable()->after('package_id')->index();
        });

        Schema::table('exam_sessions', function (Blueprint $table) {
            $table->unsignedInteger('twk_score')->nullable()->after('total_score');
            $table->unsignedInteger('tiu_score')->nullable()->after('twk_score');
            $table->unsignedInteger('tkp_score')->nullable()->after('tiu_score');
            $table->boolean('twk_passed')->nullable()->after('is_passed');
            $table->boolean('tiu_passed')->nullable()->after('twk_passed');
            $table->boolean('tkp_passed')->nullable()->after('tiu_passed');
        });
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn('category');
        });

        Schema::table('exam_sessions', function (Blueprint $table) {
            $table->dropColumn(['twk_score', 'tiu_score', 'tkp_score', 'twk_passed', 'tiu_passed', 'tkp_passed']);
        });
    }
};
