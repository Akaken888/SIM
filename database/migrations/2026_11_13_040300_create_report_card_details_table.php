<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_card_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_card_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained();
            // K13: nilai pengetahuan (0–100), keterampilan (0–100), sikap (A/B/C/D)
            $table->decimal('knowledge_score', 5, 2)->nullable();
            $table->decimal('skill_score', 5, 2)->nullable();
            $table->string('attitude_score', 1)->nullable();     // A|B|C|D
            $table->text('knowledge_desc')->nullable();
            $table->text('skill_desc')->nullable();
            $table->timestamps();

            $table->unique(['report_card_id', 'subject_id'], 'rcd_rc_subject_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_card_details');
    }
};
