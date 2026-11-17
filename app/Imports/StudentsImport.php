<?php

namespace App\Imports;

use App\Enums\StudentStatus;
use App\Models\Student;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use PhpOffice\PhpSpreadsheet\Shared\Date;

/**
 * Import data siswa dari Excel.
 *
 * Kolom yang dibaca (heading row):
 * nis, nisn, nama, jenis_kelamin, tempat_lahir, tanggal_lahir, agama,
 * alamat, no_hp, tanggal_masuk, asal_sekolah
 *
 * `jenis_kelamin`: L / P  (case-insensitive)
 * `tanggal_lahir` & `tanggal_masuk`: Y-m-d atau d/m/Y
 */
class StudentsImport implements ToCollection, WithHeadingRow, WithValidation
{
    /** @var array<int, string> */
    public array $errors = [];

    public int $imported = 0;

    public int $skipped = 0;

    /**
     * @param  Collection<int, array<string, mixed>>  $rows
     */
    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            $nis = trim((string) ($row['nis'] ?? ''));

            if ($nis === '') {
                $this->skipped++;

                continue;
            }

            // Skip if NIS already exists.
            if (Student::where('nis', $nis)->exists()) {
                $this->skipped++;

                continue;
            }

            $gender = strtoupper(trim((string) ($row['jenis_kelamin'] ?? 'L')));
            $gender = in_array($gender, ['L', 'P'], true) ? $gender : 'L';

            $birthDate = $this->parseDate($row['tanggal_lahir'] ?? null);
            $enrollmentDate = $this->parseDate($row['tanggal_masuk'] ?? null) ?? now()->toDateString();

            Student::create([
                'nis' => $nis,
                'nisn' => $this->cleanOptional($row['nisn'] ?? null),
                'full_name' => trim((string) ($row['nama'] ?? '')),
                'gender' => $gender,
                'birth_place' => $this->cleanOptional($row['tempat_lahir'] ?? null),
                'birth_date' => $birthDate,
                'religion' => $this->cleanOptional($row['agama'] ?? null),
                'address' => $this->cleanOptional($row['alamat'] ?? null),
                'phone' => $this->cleanOptional($row['no_hp'] ?? null),
                'enrollment_date' => $enrollmentDate,
                'status' => StudentStatus::Active->value,
                'previous_school' => $this->cleanOptional($row['asal_sekolah'] ?? null),
            ]);

            $this->imported++;
        }
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'nis' => ['required'],
            'nama' => ['required'],
        ];
    }

    private function parseDate(mixed $value): ?string
    {
        if (! $value) {
            return null;
        }

        $value = trim((string) $value);

        // Try Y-m-d
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return $value;
        }

        // Try d/m/Y
        if (preg_match('#^(\d{1,2})/(\d{1,2})/(\d{4})$#', $value, $m)) {
            return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
        }

        // Excel serial date
        if (is_numeric($value)) {
            try {
                return Date::excelToDateTimeObject((float) $value)->format('Y-m-d');
            } catch (\Throwable) {
                return null;
            }
        }

        return null;
    }

    private function cleanOptional(mixed $value): ?string
    {
        $value = trim((string) ($value ?? ''));

        return $value !== '' ? $value : null;
    }
}
