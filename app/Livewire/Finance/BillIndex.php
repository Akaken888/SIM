<?php

namespace App\Livewire\Finance;

use App\Actions\Finance\GenerateBills;
use App\Enums\BillStatus;
use App\Enums\FeePeriod;
use App\Enums\PaymentMethod;
use App\Enums\Permission;
use App\Models\AcademicYear;
use App\Models\Bill;
use App\Models\FeeType;
use App\Models\Payment;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Tagihan & Pembayaran')]
class BillIndex extends Component
{
    use WithPagination;

    // Filters
    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $status = '';

    #[Url(except: '')]
    public ?int $feeTypeId = null;

    // Generate bills panel
    public bool $showGenerate = false;

    public ?int $generateFeeTypeId = null;

    public ?int $generateMonth = null;

    public int $generateYear;

    // Payment modal
    public ?int $payingBillId = null;

    public string $payAmount = '';

    public string $payMethod = 'tunai';

    public string $payDate = '';

    public string $payNotes = '';

    public function mount(): void
    {
        $this->authorize(Permission::FinanceView->value);
        $this->generateYear = (int) now()->format('Y');
        $this->payDate = now()->toDateString();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function updatingFeeTypeId(): void
    {
        $this->resetPage();
    }

    // ---------------------------------------------------------------
    // Generate Tagihan
    // ---------------------------------------------------------------

    public function openGenerate(): void
    {
        $this->authorize(Permission::FinanceManage->value);
        $this->showGenerate = true;
    }

    public function generate(GenerateBills $generator): void
    {
        $this->authorize(Permission::FinanceManage->value);

        $this->validate([
            'generateFeeTypeId' => ['required', 'exists:fee_types,id'],
            'generateMonth' => ['nullable', 'integer', 'min:1', 'max:12'],
            'generateYear' => ['required', 'integer', 'min:2020', 'max:2040'],
        ], [], [
            'generateFeeTypeId' => 'jenis tagihan',
            'generateMonth' => 'bulan',
            'generateYear' => 'tahun',
        ]);

        $feeType = FeeType::findOrFail($this->generateFeeTypeId);
        $isMonthly = $feeType->period instanceof FeePeriod
            ? $feeType->period === FeePeriod::Monthly
            : $feeType->period === FeePeriod::Monthly->value;

        // Re-validate with correct month requirement now that we know the fee type.
        $this->validate([
            'generateFeeTypeId' => ['required', 'exists:fee_types,id'],
            'generateMonth' => $isMonthly ? ['required', 'integer', 'min:1', 'max:12'] : ['nullable'],
            'generateYear' => ['required', 'integer', 'min:2020', 'max:2040'],
        ], [], [
            'generateFeeTypeId' => 'jenis tagihan',
            'generateMonth' => 'bulan',
            'generateYear' => 'tahun',
        ]);

        $academicYear = AcademicYear::active()->firstOrFail();

        $count = $isMonthly
            ? $generator->forMonth($feeType, $academicYear, (int) $this->generateMonth)
            : $generator->forAll($feeType, $academicYear);

        $this->showGenerate = false;
        $this->dispatch('notify', message: "{$count} tagihan baru berhasil dibuat.");
    }

    // ---------------------------------------------------------------
    // Record Payment
    // ---------------------------------------------------------------

    public function openPayment(int $billId): void
    {
        $this->authorize(Permission::FinanceManage->value);
        $bill = Bill::findOrFail($billId);
        $this->payingBillId = $billId;
        $this->payAmount = (string) $bill->balance();
        $this->payMethod = 'tunai';
        $this->payDate = now()->toDateString();
        $this->payNotes = '';
        $this->resetValidation(['payAmount', 'payMethod', 'payDate']);
    }

    public function savePayment(): void
    {
        $this->authorize(Permission::FinanceManage->value);

        $this->validate([
            'payAmount' => ['required', 'numeric', 'min:1'],
            'payMethod' => ['required', 'string', 'in:'.implode(',', array_keys(PaymentMethod::options()))],
            'payDate' => ['required', 'date'],
        ], [], [
            'payAmount' => 'jumlah bayar',
            'payMethod' => 'metode pembayaran',
            'payDate' => 'tanggal bayar',
        ]);

        $bill = Bill::with('payments')->findOrFail($this->payingBillId);
        $paidSoFar = $bill->totalPaid();
        $remaining = $bill->amount - $paidSoFar;

        if ((float) $this->payAmount > $remaining) {
            $this->addError('payAmount', 'Jumlah melebihi sisa tagihan (Rp '.number_format($remaining, 0, ',', '.').').');

            return;
        }

        $payment = Payment::create([
            'bill_id' => $bill->id,
            'student_id' => $bill->student_id,
            'receipt_number' => Payment::generateReceiptNumber(),
            'amount_paid' => (float) $this->payAmount,
            'paid_at' => $this->payDate,
            'method' => $this->payMethod,
            'notes' => $this->payNotes ?: null,
            'received_by' => auth()->id(),
        ]);

        // Update bill status.
        $newTotal = $paidSoFar + (float) $this->payAmount;
        $bill->update([
            'status' => $newTotal >= $bill->amount ? 'lunas' : 'cicilan',
        ]);

        $this->payingBillId = null;
        $this->dispatch('notify', message: 'Pembayaran berhasil. No. Kuitansi: '.$payment->receipt_number);
    }

    public function render(): View
    {
        $bills = Bill::with(['student', 'feeType', 'academicYear', 'payments'])
            ->when($this->search !== '', fn ($q) => $q->whereHas(
                'student',
                fn ($q) => $q->where('full_name', 'like', "%{$this->search}%")
                    ->orWhere('nis', 'like', "%{$this->search}%")
            ))
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status))
            ->when($this->feeTypeId !== null, fn ($q) => $q->where('fee_type_id', $this->feeTypeId))
            ->orderByRaw("FIELD(status, 'belum_bayar', 'cicilan', 'lunas')")
            ->orderBy('id')
            ->paginate(20);

        $payingBill = $this->payingBillId
            ? Bill::with(['student', 'feeType', 'payments'])->find($this->payingBillId)
            : null;

        $monthOptions = collect(range(1, 12))->mapWithKeys(fn ($m) => [
            $m => Carbon::create(2000, $m)->locale('id')->translatedFormat('F'),
        ])->all();

        return view('livewire.finance.bill-index', [
            'bills' => $bills,
            'statusOptions' => BillStatus::options(),
            'feeTypeOptions' => FeeType::active()->pluck('name', 'id')->all(),
            'allFeeTypes' => FeeType::active()->get(),
            'paymentMethodOptions' => PaymentMethod::options(),
            'monthOptions' => $monthOptions,
            'payingBill' => $payingBill,
        ]);
    }
}
