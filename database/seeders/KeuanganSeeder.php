<?php

namespace Database\Seeders;

use App\Enums\BillStatus;
use App\Enums\FeeCategory;
use App\Enums\FeePeriod;
use App\Models\AcademicYear;
use App\Models\Bill;
use App\Models\FeeType;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Database\Seeder;

/**
 * Seed jenis tagihan + contoh tagihan SPP Juli–November 2026
 * dan beberapa pembayaran contoh.
 */
class KeuanganSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedFeeTypes();
        $this->seedBillsAndPayments();
    }

    private function seedFeeTypes(): void
    {
        $types = [
            ['name' => 'SPP Bulanan', 'category' => FeeCategory::SPP, 'amount' => 150000, 'period' => FeePeriod::Monthly, 'description' => 'Sumbangan Pembinaan Pendidikan bulanan'],
            ['name' => 'Uang Gedung', 'category' => FeeCategory::Building, 'amount' => 2500000, 'period' => FeePeriod::Once, 'description' => 'Dibayar sekali saat masuk'],
            ['name' => 'Kegiatan Osis', 'category' => FeeCategory::Activity, 'amount' => 100000, 'period' => FeePeriod::Yearly, 'description' => 'Dana kegiatan kesiswaan per tahun'],
            ['name' => 'Praktikum IPA', 'category' => FeeCategory::Activity, 'amount' => 75000, 'period' => FeePeriod::Semester, 'description' => 'Biaya praktikum per semester'],
        ];

        foreach ($types as $type) {
            FeeType::firstOrCreate(
                ['name' => $type['name']],
                [
                    'category' => $type['category']->value,
                    'amount' => $type['amount'],
                    'period' => $type['period']->value,
                    'is_active' => true,
                    'description' => $type['description'],
                ]
            );
        }
    }

    private function seedBillsAndPayments(): void
    {
        $activeYear = AcademicYear::active()->first();

        if ($activeYear === null) {
            return;
        }

        $spp = FeeType::where('name', 'SPP Bulanan')->first();

        if ($spp === null) {
            return;
        }

        $students = Student::where('status', 'aktif')->take(10)->get();
        $months = [7, 8, 9, 10, 11]; // Juli–November 2026

        foreach ($students as $student) {
            foreach ($months as $month) {
                $bill = Bill::firstOrCreate(
                    [
                        'student_id' => $student->id,
                        'fee_type_id' => $spp->id,
                        'academic_year_id' => $activeYear->id,
                        'month' => $month,
                    ],
                    [
                        'amount' => $spp->amount,
                        'status' => BillStatus::Unpaid->value,
                    ]
                );

                // 60% peluang sudah bayar, 10% cicilan
                $rand = rand(1, 10);

                if ($rand <= 6 && $bill->status !== BillStatus::Paid->value) {
                    Payment::firstOrCreate(
                        ['receipt_number' => 'KWT-SEED-'.str_pad((string) ($bill->id * 10 + $month), 6, '0', STR_PAD_LEFT)],
                        [
                            'bill_id' => $bill->id,
                            'student_id' => $student->id,
                            'amount_paid' => $spp->amount,
                            'paid_at' => now()->setMonth($month)->startOfMonth()->addDays(rand(1, 15)),
                            'method' => 'tunai',
                            'notes' => null,
                            'received_by' => null,
                        ]
                    );

                    $bill->update(['status' => BillStatus::Paid->value]);
                } elseif ($rand === 7 && $bill->status !== BillStatus::Paid->value) {
                    // Cicilan
                    Payment::firstOrCreate(
                        ['receipt_number' => 'KWT-CIC-'.str_pad((string) ($bill->id * 10 + $month), 6, '0', STR_PAD_LEFT)],
                        [
                            'bill_id' => $bill->id,
                            'student_id' => $student->id,
                            'amount_paid' => $spp->amount / 2,
                            'paid_at' => now()->setMonth($month)->startOfMonth()->addDays(rand(1, 10)),
                            'method' => 'tunai',
                            'notes' => 'Cicilan pertama',
                            'received_by' => null,
                        ]
                    );

                    $bill->update(['status' => BillStatus::Partial->value]);
                }
            }
        }
    }
}
