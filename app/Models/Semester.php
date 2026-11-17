<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\SemesterFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['academic_year_id', 'name', 'number', 'is_active', 'start_date', 'end_date'])]
class Semester extends Model
{
    /** @use HasFactory<SemesterFactory> */
    use Auditable, HasFactory;

    protected function casts(): array
    {
        return [
            'number' => 'integer',
            'is_active' => 'boolean',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    /**
     * Ensure only one semester is active at a time.
     */
    protected static function booted(): void
    {
        static::saving(function (self $model): void {
            if ($model->is_active) {
                static::whereKeyNot($model->id)->update(['is_active' => false]);
            }
        });
    }

    /** @return BelongsTo<AcademicYear, $this> */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /**
     * Filter by academic year.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function forAcademicYear(Builder $query, ?int $academicYearId): void
    {
        if ($academicYearId === null) {
            return;
        }

        $query->where('academic_year_id', $academicYearId);
    }
}
