<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\StudentGradeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['grade_component_id', 'student_id', 'score'])]
class StudentGrade extends Model
{
    /** @use HasFactory<StudentGradeFactory> */
    use Auditable, HasFactory;

    protected function casts(): array
    {
        return [
            'score' => 'float',
        ];
    }

    /** @return BelongsTo<GradeComponent, $this> */
    public function gradeComponent(): BelongsTo
    {
        return $this->belongsTo(GradeComponent::class);
    }

    /** @return BelongsTo<Student, $this> */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
