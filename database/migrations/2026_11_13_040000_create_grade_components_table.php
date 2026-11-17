<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grade_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_teacher_id')->constrained()->cascadeOnDelete();
            $table->string('name', 50);               // "UH 1", "UTS", "UAS", ...
            $table->string('type', 20);               // pengetahuan|keterampilan
            $table->unsignedTinyInteger('weight');     // bobot 0–100 (dalam kelompok type)
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['subject_teacher_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grade_components');
    }
};
