<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'nis', 'nisn', 'full_name', 'gender', 'birth_place', 'birth_date', 'religion', 'address', 'phone', 'photo_path', 'enrollment_date', 'status', 'previous_school'])]
class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use Auditable, HasFactory;

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'enrollment_date' => 'date',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<Guardian, $this> */
    public function guardians(): HasMany
    {
        return $this->hasMany(Guardian::class);
    }

    /** @return HasMany<ClassMember, $this> */
    public function classMembers(): HasMany
    {
        return $this->hasMany(ClassMember::class);
    }

    /** @return HasMany<StudentMutation, $this> */
    public function mutations(): HasMany
    {
        return $this->hasMany(StudentMutation::class);
    }

    /**
     * Get the student's active class membership.
     */
    public function activeClassMember(): ?ClassMember
    {
        return $this->classMembers()->where('status', 'aktif')->latest('joined_at')->first();
    }

    /**
     * Search by name, NIS, or NISN.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function search(Builder $query, ?string $term): void
    {
        if (blank($term)) {
            return;
        }

        $query->where(function (Builder $query) use ($term): void {
            $query->where('full_name', 'like', "%{$term}%")
                ->orWhere('nis', 'like', "%{$term}%")
                ->orWhere('nisn', 'like', "%{$term}%");
        });
    }
}
