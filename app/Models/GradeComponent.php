<?php

namespace App\Models;

use App\Enums\GradeType;
use App\Models\Concerns\Auditable;
use Database\Factories\GradeComponentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['subject_teacher_id', 'name', 'type', 'weight', 'sort_order'])]
class GradeComponent extends Model
{
    /** @use HasFactory<GradeComponentFactory> */
    use Auditable, HasFactory;

    protected function casts(): array
    {
        return [
            'type' => GradeType::class,
            'weight' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    /** @return BelongsTo<SubjectTeacher, $this> */
    public function subjectTeacher(): BelongsTo
    {
        return $this->belongsTo(SubjectTeacher::class);
    }

    /** @return HasMany<StudentGrade, $this> */
    public function studentGrades(): HasMany
    {
        return $this->hasMany(StudentGrade::class);
    }
}
