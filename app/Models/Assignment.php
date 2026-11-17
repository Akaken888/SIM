<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\AssignmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['subject_teacher_id', 'title', 'description', 'file_path', 'file_name', 'max_score', 'due_date', 'created_by'])]
class Assignment extends Model
{
    /** @use HasFactory<AssignmentFactory> */
    use Auditable, HasFactory;

    protected function casts(): array
    {
        return [
            'max_score' => 'float',
            'due_date' => 'date',
        ];
    }

    /** @return BelongsTo<SubjectTeacher, $this> */
    public function subjectTeacher(): BelongsTo
    {
        return $this->belongsTo(SubjectTeacher::class);
    }

    /** @return BelongsTo<User, $this> */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return HasMany<Submission, $this> */
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function isOverdue(): bool
    {
        return $this->due_date->isPast();
    }
}
