<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subject_teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_class_id')->constrained()->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained();
            $table->foreignId('semester_id')->constrained();
            $table->timestamps();

            // Explicit short name to stay within MySQL's 64-char identifier limit.
            $table->unique(
                ['employee_id', 'subject_id', 'school_class_id', 'academic_year_id', 'semester_id'],
                'subj_teachers_unique',
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subject_teachers');
    }
};
