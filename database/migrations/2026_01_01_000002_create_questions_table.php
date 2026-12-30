<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained('packages')->cascadeOnDelete();
            $table->unsignedTinyInteger('number');
            $table->string('sub_topic')->nullable();
            $table->text('question_text');
            $table->text('option_a');
            $table->text('option_b');
            $table->text('option_c');
            $table->text('option_d');
            $table->text('option_e');
            $table->string('correct_option', 1)->nullable(); // A-E for TWK/TIU, null for TKP
            $table->unsignedTinyInteger('score_a')->default(0);
            $table->unsignedTinyInteger('score_b')->default(0);
            $table->unsignedTinyInteger('score_c')->default(0);
            $table->unsignedTinyInteger('score_d')->default(0);
            $table->unsignedTinyInteger('score_e')->default(0);
            $table->text('explanation')->nullable();
            $table->timestamps();

            $table->index(['package_id', 'number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
