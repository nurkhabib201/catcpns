<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('security_logs', function (Blueprint $table) {
   $table->string('ip_hash',64)->nullable()->index();
   $table->string('account_hash',64)->nullable()->index();
   $table->string('severity',20)->default('medium')->index();
  });
  Schema::table('blocked_ips', function (Blueprint $table) {
   $table->string('ip_hash',64)->nullable()->unique();
   $table->string('ip_masked',64)->nullable();
  });
  Schema::create('login_lockouts', function (Blueprint $table) {
   $table->id(); $table->string('lock_key',64)->unique();
   $table->string('account_hash',64)->index(); $table->string('account_masked')->nullable();
   $table->string('ip_hash',64)->index(); $table->string('ip_masked',64)->nullable();
   $table->string('method',20)->default('password');
   $table->unsignedSmallInteger('failures')->default(0);
   $table->timestamp('last_failed_at')->nullable(); $table->timestamp('locked_until')->nullable()->index();
   $table->timestamps();
  });
  Schema::create('file_integrity_baselines', function (Blueprint $table) {
   $table->id(); $table->string('path')->unique(); $table->string('sha256',64)->nullable();
   $table->unsignedBigInteger('size')->default(0); $table->string('status',30)->default('ok')->index();
   $table->timestamp('checked_at')->nullable(); $table->timestamps();
  });
 }
 public function down(): void {
  Schema::dropIfExists('file_integrity_baselines'); Schema::dropIfExists('login_lockouts');
  Schema::table('blocked_ips', fn(Blueprint $t)=>$t->dropColumn(['ip_hash','ip_masked']));
  Schema::table('security_logs', fn(Blueprint $t)=>$t->dropColumn(['ip_hash','account_hash','severity']));
 }
};
