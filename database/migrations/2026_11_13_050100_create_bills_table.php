<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fee_type_id')->constrained()->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained();
            $table->unsignedTinyInteger('month')->nullable(); // 1–12, null for non-monthly
            $table->decimal('amount', 12, 2);
            $table->string('status', 15)->default('belum_bayar'); // belum_bayar|lunas|cicilan
            $table->string('notes')->nullable();
            $table->timestamps();

            $table->index(['student_id', 'status']);
            $table->index(['student_id', 'fee_type_id', 'academic_year_id', 'month'], 'bills_lookup');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
