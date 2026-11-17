<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_teacher_id')->constrained()->cascadeOnDelete();
            $table->string('title', 200);
            $table->text('content')->nullable();
            $table->string('file_path', 255)->nullable();
            $table->string('file_name', 255)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('published_at')->nullable();
            $table->timestamps();

            $table->index(['subject_teacher_id', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_materials');
    }
};
