<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\ReportCardDetailFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['report_card_id', 'subject_id', 'knowledge_score', 'skill_score', 'attitude_score', 'knowledge_desc', 'skill_desc'])]
class ReportCardDetail extends Model
{
    /** @use HasFactory<ReportCardDetailFactory> */
    use Auditable, HasFactory;

    protected function casts(): array
    {
        return [
            'knowledge_score' => 'float',
            'skill_score' => 'float',
        ];
    }

    /** @return BelongsTo<ReportCard, $this> */
    public function reportCard(): BelongsTo
    {
        return $this->belongsTo(ReportCard::class);
    }

    /** @return BelongsTo<Subject, $this> */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Convert numeric score to K13 letter grade.
     * 86–100: A, 71–85: B, 56–70: C, ≤55: D
     */
    public static function toLetterGrade(float $score): string
    {
        return match (true) {
            $score >= 86 => 'A',
            $score >= 71 => 'B',
            $score >= 56 => 'C',
            default => 'D',
        };
    }

    /**
     * K13 letter-to-predicate mapping.
     */
    public static function toPredicate(string $letter): string
    {
        return match ($letter) {
            'A' => 'Sangat Baik',
            'B' => 'Baik',
            'C' => 'Cukup',
            default => 'Kurang',
        };
    }
}
