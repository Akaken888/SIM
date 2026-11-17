<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\TeachingJournalFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['subject_teacher_id', 'school_class_id', 'semester_id', 'date', 'lesson_hour_start', 'lesson_hour_end', 'topic', 'activity'])]
class TeachingJournal extends Model
{
    /** @use HasFactory<TeachingJournalFactory> */
    use Auditable, HasFactory;

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'lesson_hour_start' => 'integer',
            'lesson_hour_end' => 'integer',
        ];
    }

    /** @return BelongsTo<SubjectTeacher, $this> */
    public function subjectTeacher(): BelongsTo
    {
        return $this->belongsTo(SubjectTeacher::class);
    }

    /** @return BelongsTo<SchoolClass, $this> */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    /** @return BelongsTo<Semester, $this> */
    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }
}
