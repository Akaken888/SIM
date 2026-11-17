<?php

namespace App\Models;

use App\Enums\BillStatus;
use App\Models\Concerns\Auditable;
use Database\Factories\BillFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['student_id', 'fee_type_id', 'academic_year_id', 'month', 'amount', 'status', 'notes'])]
class Bill extends Model
{
    /** @use HasFactory<BillFactory> */
    use Auditable, HasFactory;

    protected function casts(): array
    {
        return [
            'amount' => 'float',
            'month' => 'integer',
            'status' => BillStatus::class,
        ];
    }

    /** @return BelongsTo<Student, $this> */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /** @return BelongsTo<FeeType, $this> */
    public function feeType(): BelongsTo
    {
        return $this->belongsTo(FeeType::class);
    }

    /** @return BelongsTo<AcademicYear, $this> */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /** @return HasMany<Payment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Total paid for this bill.
     */
    public function totalPaid(): float
    {
        return (float) $this->payments()->sum('amount_paid');
    }

    /**
     * Remaining balance.
     */
    public function balance(): float
    {
        return $this->amount - $this->totalPaid();
    }

    public function formattedAmount(): string
    {
        return 'Rp '.number_format($this->amount, 0, ',', '.');
    }

    /**
     * Indonesian month name for monthly bills.
     */
    public function monthLabel(): string
    {
        if ($this->month === null) {
            return '';
        }

        $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        return $months[$this->month] ?? '';
    }

    /** @param Builder<self> $query */
    #[Scope]
    protected function unpaid(Builder $query): void
    {
        $query->where('status', '!=', BillStatus::Paid->value);
    }
}
