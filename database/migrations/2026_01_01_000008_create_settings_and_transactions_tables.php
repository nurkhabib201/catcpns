<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('reference')->unique();
            $table->string('external_id')->nullable()->index();
            $table->string('plan_code', 30); // fokus, pejuang, pro
            $table->string('plan_name');
            $table->unsignedInteger('amount');
            $table->string('payment_method', 30)->default('QRIS');
            $table->string('status', 20)->default('pending'); // pending, paid, failed, expired
            $table->text('payment_url')->nullable();
            $table->json('payload')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('plan', 30)->default('gratis')->after('role');
            $table->timestamp('plan_expires_at')->nullable()->after('plan');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['plan', 'plan_expires_at']);
        });
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('settings');
    }
};
