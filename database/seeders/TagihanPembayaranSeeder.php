<?php

namespace Database\Seeders;

use App\Enums\BillStatus;
use App\Enums\FeePeriod;
use App\Enums\PaymentMethod;
use App\Models\AcademicYear;
use App\Models\Bill;
use App\Models\FeeType;
use App\Models\Payment;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Data dummy tagihan & pembayaran Agustus–Desember 2026 untuk semua siswa aktif.
 *
 * Jenis tagihan yang di-generate:
 * - SPP Bulanan   : 1 tagihan per siswa per bulan (Agt–Des)
 * - Praktikum IPA : 1 tagihan per siswa per semester (Ganjil 2026/2027)
 * - Kegiatan Osis : 1 tagihan per siswa per tahun ajaran
 * - Uang Gedung   : 1 tagihan per siswa (hanya siswa kelas X, sekali bayar)
 *
 * Distribusi pembayaran per bulan (makin lama bulannya, makin banyak yang lunas):
 * - Agustus  : 90% lunas, 5% cicilan, 5% belum bayar
 * - September: 85% lunas, 7% cicilan, 8% belum bayar
 * - Oktober  : 80% lunas, 8% cicilan, 12% belum bayar
 * - November : 70% lunas, 10% cicilan, 20% belum bayar
 * - Desember : 50% lunas, 15% cicilan, 35% belum bayar
 */
class TagihanPembayaranSeeder extends Seeder
{
    use WithoutModelEvents;

    /** Peluang lunas/cicilan per nomor bulan. */
    private const MONTH_ODDS = [
        8 => ['paid' => 0.90, 'partial' => 0.05],
        9 => ['paid' => 0.85, 'partial' => 0.07],
        10 => ['paid' => 0.80, 'partial' => 0.08],
        11 => ['paid' => 0.70, 'partial' => 0.10],
        12 => ['paid' => 0.50, 'partial' => 0.15],
    ];

    /** Metode pembayaran beserta bobotnya (semakin besar = semakin sering). */
    private const METHOD_WEIGHTS = [
        'tunai' => 60,
        'transfer' => 25,
        'qris' => 15,
    ];

    private int $receiptSeq = 1;

    public function run(): void
    {
        $activeYear = AcademicYear::active()->firstOrFail();
        $receiver = User::where('username', 'tu')->firstOrFail();

        $students = Student::where('status', 'aktif')
            ->with([
                'classMembers' => fn ($q) => $q->where('status', 'aktif')
                    ->with('schoolClass:id,grade_level'),
            ])
            ->get();

        // Hitung nomor urut awal dari payment yang sudah ada.
        $this->receiptSeq = Payment::count() + 1;

        // Jenis tagihan diambil dari DB supaya seeder tidak tahu nomor id.
        $feeTypes = FeeType::where('is_active', true)->get()->keyBy('name');

        foreach ($students as $student) {
            $gradeLevel = $student->classMembers->first()?->schoolClass?->grade_level;

            $this->generateSppMonthly($student, $feeTypes['SPP Bulanan'], $activeYear, $receiver);
            $this->generateOncePerSemester($student, $feeTypes['Praktikum IPA'], $activeYear, $receiver);
            $this->generateOncePerYear($student, $feeTypes['Kegiatan Osis'], $activeYear, $receiver);

            // Uang gedung hanya untuk siswa kelas X (siswa baru).
            if ($gradeLevel !== null && str_starts_with((string) $gradeLevel, 'X')) {
                $this->generateOnce($student, $feeTypes['Uang Gedung'], $activeYear, $receiver);
            }
        }
    }

    // -------------------------------------------------------------------------
    // Generator per jenis tagihan
    // -------------------------------------------------------------------------

    private function generateSppMonthly(Student $student, FeeType $feeType, AcademicYear $activeYear, User $receiver): void
    {
        foreach (array_keys(self::MONTH_ODDS) as $month) {
            $bill = $this->findOrCreateBill($student, $feeType, $activeYear, $month);
            $this->applyPayment($bill, $student, $receiver, $month);
        }
    }

    private function generateOncePerSemester(Student $student, FeeType $feeType, AcademicYear $activeYear, User $receiver): void
    {
        // Semester Ganjil = bulan 7; waktu tagih = September.
        $bill = $this->findOrCreateBill($student, $feeType, $activeYear, null);
        $this->applyPayment($bill, $student, $receiver, 9);
    }

    private function generateOncePerYear(Student $student, FeeType $feeType, AcademicYear $activeYear, User $receiver): void
    {
        $bill = $this->findOrCreateBill($student, $feeType, $activeYear, null);
        $this->applyPayment($bill, $student, $receiver, 8);
    }

    private function generateOnce(Student $student, FeeType $feeType, AcademicYear $activeYear, User $receiver): void
    {
        $bill = $this->findOrCreateBill($student, $feeType, $activeYear, null);
        $this->applyPayment($bill, $student, $receiver, 8);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    private function findOrCreateBill(Student $student, FeeType $feeType, AcademicYear $activeYear, ?int $month): Bill
    {
        $criteria = [
            'student_id' => $student->id,
            'fee_type_id' => $feeType->id,
            'academic_year_id' => $activeYear->id,
        ];

        if ($feeType->period === FeePeriod::Monthly || $feeType->period === FeePeriod::Monthly->value) {
            $criteria['month'] = $month;
        }

        return Bill::firstOrCreate(
            $criteria,
            [
                'amount' => $feeType->amount,
                'status' => BillStatus::Unpaid->value,
                'notes' => null,
            ]
        );
    }

    /**
     * Tambahkan pembayaran ke tagihan berdasarkan odds bulan.
     * Tagihan yang sudah lunas tidak diubah lagi.
     */
    private function applyPayment(Bill $bill, Student $student, User $receiver, int $referenceMonth): void
    {
        // Jangan timpa tagihan yang sudah lunas dari KeuanganSeeder.
        if ($bill->status === BillStatus::Paid || $bill->status === BillStatus::Paid->value) {
            return;
        }

        $odds = self::MONTH_ODDS[$referenceMonth] ?? ['paid' => 0.75, 'partial' => 0.10];
        $roll = mt_rand() / mt_getrandmax();

        if ($roll < $odds['paid']) {
            // Lunas dalam satu kali bayar.
            $paidAt = Carbon::create(2026, $referenceMonth)->addDays(mt_rand(1, 20));
            Payment::firstOrCreate(
                ['receipt_number' => $this->nextReceiptNumber($paidAt)],
                [
                    'bill_id' => $bill->id,
                    'student_id' => $student->id,
                    'amount_paid' => $bill->amount,
                    'paid_at' => $paidAt->toDateString(),
                    'method' => $this->randomMethod(),
                    'notes' => null,
                    'received_by' => $receiver->id,
                ]
            );
            $bill->update(['status' => BillStatus::Paid->value]);
        } elseif ($roll < $odds['paid'] + $odds['partial']) {
            // Cicilan pertama (50% dari tagihan).
            $paidAt = Carbon::create(2026, $referenceMonth)->addDays(mt_rand(1, 10));
            Payment::firstOrCreate(
                ['receipt_number' => $this->nextReceiptNumber($paidAt)],
                [
                    'bill_id' => $bill->id,
                    'student_id' => $student->id,
                    'amount_paid' => (int) ($bill->amount * 0.5),
                    'paid_at' => $paidAt->toDateString(),
                    'method' => $this->randomMethod(),
                    'notes' => 'Cicilan pertama',
                    'received_by' => $receiver->id,
                ]
            );
            $bill->update(['status' => BillStatus::Partial->value]);
        }
        // Sisanya tetap belum_bayar — tidak perlu update.
    }

    private function nextReceiptNumber(Carbon $date): string
    {
        return sprintf('KWT-%s-%04d', $date->format('Ymd'), $this->receiptSeq++);
    }

    /**
     * Pilih metode pembayaran berdasarkan bobot.
     */
    private function randomMethod(): string
    {
        $total = array_sum(self::METHOD_WEIGHTS);
        $rand = mt_rand(1, $total);
        $cumulative = 0;

        foreach (self::METHOD_WEIGHTS as $method => $weight) {
            $cumulative += $weight;
            if ($rand <= $cumulative) {
                return $method;
            }
        }

        return PaymentMethod::Cash->value;
    }
}
