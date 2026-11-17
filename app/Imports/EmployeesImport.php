<?php

namespace App\Imports;

use App\Models\Employee;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use PhpOffice\PhpSpreadsheet\Shared\Date;

/**
 * Import data guru & pegawai dari Excel.
 *
 * Kolom: nip, nuptk, nama, jenis_kelamin, tempat_lahir, tanggal_lahir,
 * agama, alamat, no_hp, email, jabatan, status_kepegawaian, tanggal_bergabung
 *
 * `jabatan`: guru / tendik
 * `status_kepegawaian`: pns / honorer / gtt / ptt
 */
class EmployeesImport implements ToCollection, WithHeadingRow, WithValidation
{
    public int $imported = 0;

    public int $skipped = 0;

    /**
     * @param  Collection<int, array<string, mixed>>  $rows
     */
    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            $name = trim((string) ($row['nama'] ?? ''));

            if ($name === '') {
                $this->skipped++;

                continue;
            }

            // Skip if name already exists.
            if (Employee::where('full_name', $name)->exists()) {
                $this->skipped++;

                continue;
            }

            $gender = strtoupper(trim((string) ($row['jenis_kelamin'] ?? 'L')));
            $gender = in_array($gender, ['L', 'P'], true) ? $gender : 'L';

            $position = strtolower(trim((string) ($row['jabatan'] ?? 'guru')));
            $position = in_array($position, ['guru', 'tendik'], true) ? $position : 'guru';

            $empStatus = strtolower(trim((string) ($row['status_kepegawaian'] ?? 'honorer')));
            $empStatus = in_array($empStatus, ['pns', 'honorer', 'gtt', 'ptt'], true) ? $empStatus : 'honorer';

            $joinDate = $this->parseDate($row['tanggal_bergabung'] ?? null) ?? now()->toDateString();

            Employee::create([
                'nip' => $this->cleanOptional($row['nip'] ?? null),
                'nuptk' => $this->cleanOptional($row['nuptk'] ?? null),
                'full_name' => $name,
                'gender' => $gender,
                'birth_place' => $this->cleanOptional($row['tempat_lahir'] ?? null),
                'birth_date' => $this->parseDate($row['tanggal_lahir'] ?? null),
                'religion' => $this->cleanOptional($row['agama'] ?? null),
                'address' => $this->cleanOptional($row['alamat'] ?? null),
                'phone' => $this->cleanOptional($row['no_hp'] ?? null),
                'email' => $this->cleanOptional($row['email'] ?? null),
                'position' => $position,
                'employment_status' => $empStatus,
                'join_date' => $joinDate,
            ]);

            $this->imported++;
        }
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'nama' => ['required'],
        ];
    }

    private function parseDate(mixed $value): ?string
    {
        if (! $value) {
            return null;
        }

        $value = trim((string) $value);

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return $value;
        }

        if (preg_match('#^(\d{1,2})/(\d{1,2})/(\d{4})$#', $value, $m)) {
            return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
        }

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
