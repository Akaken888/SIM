<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\SchoolClassFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['academic_year_id', 'grade_level', 'parallel', 'name', 'homeroom_employee_id', 'room_id', 'is_active'])]
class SchoolClass extends Model
{
    /** @use HasFactory<SchoolClassFactory> */
    use Auditable, HasFactory;

    /** @var array<int, string> Roman numeral mapping for SMA grade levels. */
    private const ROMAN_GRADES = [10 => 'X', 11 => 'XI', 12 => 'XII'];

    protected function casts(): array
    {
        return [
            'grade_level' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<AcademicYear, $this> */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /** @return BelongsTo<Room, $this> */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /** @return BelongsTo<Employee, $this> */
    public function homeroomEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'homeroom_employee_id');
    }

    /** @return HasMany<ClassMember, $this> */
    public function members(): HasMany
    {
        return $this->hasMany(ClassMember::class);
    }

    /**
     * Convert a numeric grade level to Roman numeral (10 → "X").
     */
    public static function romanGrade(int $level): string
    {
        return self::ROMAN_GRADES[$level] ?? (string) $level;
    }

    /**
     * Build the class display name, e.g. "X-A".
     */
    public static function buildName(int $gradeLevel, string $parallel): string
    {
        return self::romanGrade($gradeLevel).'-'.strtoupper($parallel);
    }

    /**
     * Search by name or parallel.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function search(Builder $query, ?string $term): void
    {
        if (blank($term)) {
            return;
        }

        $query->where('name', 'like', "%{$term}%")
            ->orWhere('parallel', 'like', "%{$term}%");
    }
}
