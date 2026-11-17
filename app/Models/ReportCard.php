<?php

namespace App\Models;

use App\Enums\ReportCardStatus;
use App\Models\Concerns\Auditable;
use Database\Factories\ReportCardFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['student_id', 'school_class_id', 'semester_id', 'status', 'homeroom_notes', 'approved_by', 'approved_at'])]
class ReportCard extends Model
{
    /** @use HasFactory<ReportCardFactory> */
    use Auditable, HasFactory;

    protected function casts(): array
    {
        return [
            'status' => ReportCardStatus::class,
            'approved_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Student, $this> */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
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

    /** @return BelongsTo<User, $this> */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /** @return HasMany<ReportCardDetail, $this> */
    public function details(): HasMany
    {
        return $this->hasMany(ReportCardDetail::class);
    }
}
