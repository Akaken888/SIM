<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teaching_journals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_teacher_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_class_id')->constrained();
            $table->foreignId('semester_id')->constrained();
            $table->date('date');
            $table->tinyInteger('lesson_hour_start');
            $table->tinyInteger('lesson_hour_end');
            $table->string('topic');
            $table->text('activity')->nullable();
            $table->timestamps();

            $table->index(['school_class_id', 'semester_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teaching_journals');
    }
};
