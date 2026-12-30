<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('category', 10)->index(); // TWK, TIU, TKP
            $table->unsignedTinyInteger('number'); // 1..10
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedInteger('duration_minutes')->default(30);
            $table->unsignedInteger('passing_grade')->default(65);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['category', 'number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
