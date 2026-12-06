<?php

namespace Database\Seeders;

use App\Enums\AttendanceStatus;
use App\Enums\ClassMemberStatus;
use App\Enums\TeacherAttendanceStatus;
use App\Models\ClassMember;
use App\Models\Employee;
use App\Models\Semester;
use App\Models\StudentAttendance;
use App\Models\TeacherAttendance;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Data absensi dummy: Agustus s/d Desember 2026 (hari sekolah Senin-Jumat)
 * untuk semester aktif, mengikuti tahun ajaran 2026/2027.
 */
class AbsensiSeeder extends Seeder
{
    use WithoutModelEvents;

    /** Catatan keterangan per status. */
    private const SICK_NOTES = ['Demam', 'Sakit perut', 'Flu', 'Rawat jalan di klinik', 'Sakit gigi'];

    private const PERMISSION_NOTES = ['Acara keluarga', 'Menghadiri undangan', 'Keperluan keluarga', 'Mengurus dokumen'];

    public function run(): void
    {
        $semester = Semester::where('is_active', true)->firstOrFail();
        $recorder = User::where('username', 'superadmin')->firstOrFail();

        $startDate = Carbon::parse($semester->start_date)->max(Carbon::create(2026, 8, 1));
        $endDate = Carbon::parse($semester->end_date)->min(Carbon::create(2026, 12, 31));

        $schoolDays = $this->schoolDays($startDate, $endDate);

        $this->seedStudents($semester, $recorder, $schoolDays);
        $this->seedTeachers($semester, $recorder, $schoolDays);
    }

    /**
     * Daftar hari sekolah (Senin-Jumat) dalam rentang tanggal.
     *
     * @return list<CarbonInterface>
     */
    private function schoolDays(CarbonInterface $from, CarbonInterface $to): array
    {
        $days = [];
        for ($d = $from->copy(); $d->lte($to); $d->addDay()) {
            if (in_array($d->dayOfWeekIso, [1, 2, 3, 4, 5], true)) {
                $days[] = $d->copy();
            }
        }

        return $days;
    }

    private function seedStudents(Semester $semester, User $recorder, array $schoolDays): void
    {
        $existing = StudentAttendance::query()
            ->whereBetween('date', [$schoolDays[0]->toDateString(), $schoolDays[count($schoolDays) - 1]->toDateString()])
            ->get()
            ->keyBy(fn ($r) => $r->student_id.'|'.$r->school_class_id.'|'.$r->date->toDateString());

        $members = ClassMember::query()
            ->where('status', ClassMemberStatus::Active->value)
            ->with(['student:id,nis,full_name', 'schoolClass:id,name'])
            ->whereHas('schoolClass', fn (Builder $q) => $q->where('is_active', true)->where('academic_year_id', $semester->academic_year_id))
            ->get();

        $rows = [];
        foreach ($members as $member) {
            // Tiap siswa punya "kecenderungan" absen sendiri supaya rekap tidak seragam.
            $absentProne = (mt_rand(0, 10) / 10) * 0.06; // 0% - 6% kemungkinan bolos.

            foreach ($schoolDays as $day) {
                $key = $member->student_id.'|'.$member->school_class_id.'|'.$day->toDateString();
                if ($existing->has($key)) {
                    continue;
                }

                $roll = mt_rand() / mt_getrandmax();
                $status = AttendanceStatus::Present;
                $notes = null;

                if ($roll < $absentProne) {
                    $status = AttendanceStatus::Absent;
                    $notes = 'Tanpa keterangan';
                } elseif ($roll < $absentProne + 0.03) {
                    $status = AttendanceStatus::Sick;
                    $notes = self::SICK_NOTES[array_rand(self::SICK_NOTES)];
                } elseif ($roll < $absentProne + 0.05) {
                    $status = AttendanceStatus::Permission;
                    $notes = self::PERMISSION_NOTES[array_rand(self::PERMISSION_NOTES)];
                }

                $rows[] = [
                    'student_id' => $member->student_id,
                    'school_class_id' => $member->school_class_id,
                    'semester_id' => $semester->id,
                    'date' => $day->toDateString(),
                    'status' => $status->value,
                    'notes' => $notes,
                    'recorded_by' => $recorder->id,
                ];
            }
        }

        foreach (array_chunk($rows, 250) as $chunk) {
            StudentAttendance::query()->insert($chunk);
        }

        $this->command?->info('Absensi siswa: '.count($rows).' baris (per kelas: '.($schoolDays[0]->format('d M Y').' - '.$schoolDays[count($schoolDays) - 1]->format('d M Y')).').');
    }

    private function seedTeachers(Semester $semester, User $recorder, array $schoolDays): void
    {
        $existing = TeacherAttendance::query()
            ->whereBetween('date', [$schoolDays[0]->toDateString(), $schoolDays[count($schoolDays) - 1]->toDateString()])
            ->get()
            ->keyBy(fn ($r) => $r->employee_id.'|'.Carbon::parse($r->date)->toDateString());

        $employees = Employee::query()->get(['id']);

        $rows = [];
        foreach ($employees as $employee) {
            $sickProne = (mt_rand(0, 10) / 10) * 0.02;

            foreach ($schoolDays as $day) {
                $dateStr = $day->toDateString();

                $roll = mt_rand() / mt_getrandmax();
                $status = TeacherAttendanceStatus::Present;
                $notes = null;

                if ($roll < 0.01) {
                    $status = TeacherAttendanceStatus::Official;
                    $notes = 'Rapat dinas / pelatihan';
                } elseif ($roll < 0.01 + $sickProne) {
                    $status = TeacherAttendanceStatus::Sick;
                    $notes = self::SICK_NOTES[array_rand(self::SICK_NOTES)];
                } elseif ($roll < 0.01 + $sickProne + 0.01) {
                    $status = TeacherAttendanceStatus::Permission;
                    $notes = self::PERMISSION_NOTES[array_rand(self::PERMISSION_NOTES)];
                }

                $rows[] = [
                    'employee_id' => $employee->id,
                    'semester_id' => $semester->id,
                    'date' => $dateStr,
                    'status' => $status->value,
                    'notes' => $notes,
                    'recorded_by' => $recorder->id,
                ];
            }
        }

        $rows = array_values(array_filter($rows, fn ($r) => ! $existing->has($r['employee_id'].'|'.$r['date'])));

        foreach (array_chunk($rows, 250) as $chunk) {
            TeacherAttendance::query()->insert($chunk);
        }

        $this->command?->info('Absensi guru & pegawai: '.count($rows).' baris.');
    }
}
