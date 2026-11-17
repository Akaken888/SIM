<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained();
            $table->foreignId('semester_id')->constrained();
            $table->foreignId('school_class_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained();
            $table->foreignId('employee_id')->constrained(); // guru pengajar
            $table->foreignId('room_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('time_slot_id')->constrained();
            $table->tinyInteger('day_of_week');   // 1=Senin … 6=Sabtu
            $table->timestamps();

            // Satu slot hanya bisa dipakai satu kelas di hari yang sama
            $table->unique(['school_class_id', 'day_of_week', 'time_slot_id', 'semester_id'], 'sch_class_slot_unique');
            // Satu guru tidak boleh mengajar dua kelas di slot yang sama
            $table->unique(['employee_id', 'day_of_week', 'time_slot_id', 'semester_id'], 'sch_teacher_slot_unique');
            // Satu ruangan tidak bisa dipakai dua kelas sekaligus
            $table->unique(['room_id', 'day_of_week', 'time_slot_id', 'semester_id'], 'sch_room_slot_unique');

            $table->index(['school_class_id', 'semester_id', 'day_of_week']);
            $table->index(['employee_id', 'semester_id', 'day_of_week']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
