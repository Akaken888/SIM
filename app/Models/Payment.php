<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\PaymentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['bill_id', 'student_id', 'receipt_number', 'amount_paid', 'paid_at', 'method', 'notes', 'received_by'])]
class Payment extends Model
{
    /** @use HasFactory<PaymentFactory> */
    use Auditable, HasFactory;

    protected function casts(): array
    {
        return [
            'amount_paid' => 'float',
            'paid_at' => 'date',
        ];
    }

    /** @return BelongsTo<Bill, $this> */
    public function bill(): BelongsTo
    {
        return $this->belongsTo(Bill::class);
    }

    /** @return BelongsTo<Student, $this> */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /** @return BelongsTo<User, $this> */
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function formattedAmount(): string
    {
        return 'Rp '.number_format($this->amount_paid, 0, ',', '.');
    }

    /**
     * Generate a unique receipt number: KWT-YYYYMMDD-XXXX.
     */
    public static function generateReceiptNumber(): string
    {
        $date = now()->format('Ymd');
        $count = static::whereDate('created_at', today())->count() + 1;

        return sprintf('KWT-%s-%04d', $date, $count);
    }
}
