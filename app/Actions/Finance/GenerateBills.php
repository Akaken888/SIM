<?php

namespace App\Actions\Finance;

use App\Enums\FeePeriod;
use App\Models\AcademicYear;
use App\Models\Bill;
use App\Models\FeeType;
use App\Models\Student;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

/**
 * Buat tagihan untuk semua / satu siswa aktif.
 *
 * - Bulanan: satu tagihan per bulan yang dipilih
 * - Semester / Tahunan / Sekali: satu tagihan per tahun ajaran
 */
class GenerateBills
{
    /**
     * Generate tagihan bulanan untuk seluruh siswa aktif.
     *
     * @throws ValidationException
     */
    public function forMonth(FeeType $feeType, AcademicYear $academicYear, int $month): int
    {
        if ($feeType->period !== FeePeriod::Monthly) {
            throw ValidationException::withMessages([
                'fee_type_id' => 'Jenis tagihan ini bukan tagihan bulanan.',
            ]);
        }

        $students = Student::where('status', 'aktif')->get();

        return $this->createBills($students, $feeType, $academicYear, $month);
    }

    /**
     * Generate tagihan non-bulanan (semester / tahunan / sekali) untuk seluruh siswa aktif.
     */
    public function forAll(FeeType $feeType, AcademicYear $academicYear): int
    {
        $students = Student::where('status', 'aktif')->get();

        return $this->createBills($students, $feeType, $academicYear, null);
    }

    /**
     * @param  Collection<int, Student>  $students
     */
    private function createBills(Collection $students, FeeType $feeType, AcademicYear $academicYear, ?int $month): int
    {
        $created = 0;

        foreach ($students as $student) {
            $exists = Bill::where('student_id', $student->id)
                ->where('fee_type_id', $feeType->id)
                ->where('academic_year_id', $academicYear->id)
                ->when($month !== null, fn ($q) => $q->where('month', $month))
                ->exists();

            if ($exists) {
                continue;
            }

            Bill::create([
                'student_id' => $student->id,
                'fee_type_id' => $feeType->id,
                'academic_year_id' => $academicYear->id,
                'month' => $month,
                'amount' => $feeType->amount,
                'status' => 'belum_bayar',
            ]);

            $created++;
        }

        return $created;
    }
}
