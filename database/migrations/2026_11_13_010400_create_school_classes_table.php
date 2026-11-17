<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->integer('grade_level');
            $table->string('parallel', 5);
            $table->string('name', 20);
            // FK to employees added later in the Data Guru module migration.
            $table->unsignedBigInteger('homeroom_employee_id')->nullable();
            $table->foreignId('room_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['academic_year_id', 'grade_level', 'parallel']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_classes');
    }
};
