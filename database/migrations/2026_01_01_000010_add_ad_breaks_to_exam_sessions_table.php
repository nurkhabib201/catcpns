<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exam_sessions', function (Blueprint $table) {
            $table->unsignedInteger('ad_breaks')->default(0)->after('expires_at');
            $table->timestamp('ad_break_started_at')->nullable()->after('ad_breaks');
        });
    }

    public function down(): void
    {
        Schema::table('exam_sessions', function (Blueprint $table) {
            $table->dropColumn(['ad_breaks', 'ad_break_started_at']);
        });
    }
};
