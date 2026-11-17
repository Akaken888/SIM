<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\CourseMaterialFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['subject_teacher_id', 'title', 'content', 'file_path', 'file_name', 'created_by', 'published_at'])]
class CourseMaterial extends Model
{
    /** @use HasFactory<CourseMaterialFactory> */
    use Auditable, HasFactory;

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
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

    public function isPublished(): bool
    {
        return $this->published_at !== null && $this->published_at->isPast();
    }
}
