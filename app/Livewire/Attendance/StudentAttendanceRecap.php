<?php

namespace App\Livewire\Attendance;

use App\Enums\AttendanceStatus;
use App\Enums\Permission;
use App\Models\AcademicYear;
use App\Models\ClassMember;
use App\Models\SchoolClass;
use App\Models\StudentAttendance;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Rekap absensi siswa: tampilkan grid siswa × hari dalam satu bulan,
 * dengan total hadir/sakit/izin/alpa per siswa.
 */
#[Title('Rekap Absensi Siswa')]
class StudentAttendanceRecap extends Component
{
    #[Url]
    public ?int $classId = null;

    #[Url]
    public int $month;

    #[Url]
    public int $year;

    public function mount(): void
    {
        $this->authorize(Permission::AttendanceRecap->value);

        if (! isset($this->month)) {
            $this->month = (int) now()->format('m');
        }
        if (! isset($this->year)) {
            $this->year = (int) now()->format('Y');
        }
    }

    public function render(): View
    {
        $activeYear = AcademicYear::active()->first();

        $classOptions = $activeYear
            ? SchoolClass::where('academic_year_id', $activeYear->id)
                ->where('is_active', true)
                ->orderBy('grade_level')->orderBy('parallel')
                ->pluck('name', 'id')->all()
            : [];

        $selectedClass = $this->classId ? SchoolClass::with('academicYear')->find($this->classId) : null;

        // Build the day array for the selected month.
        $daysInMonth = Carbon::create($this->year, $this->month)->daysInMonth;
        $days = range(1, $daysInMonth);

        $recap = [];
        $totals = [];

        if ($selectedClass) {
            $members = ClassMember::with('student')
                ->where('school_class_id', $this->classId)
                ->where('status', 'aktif')
                ->orderBy('id')
                ->get();

            $startDate = Carbon::create($this->year, $this->month, 1)->toDateString();
            $endDate = Carbon::create($this->year, $this->month, $daysInMonth)->toDateString();

            // Index attendances by student_id → day => status.
            $attendances = StudentAttendance::where('school_class_id', $this->classId)
                ->whereBetween('date', [$startDate, $endDate])
                ->get()
                ->groupBy('student_id')
                ->map(fn ($rows) => $rows->mapWithKeys(fn ($r) => [
                    (int) Carbon::parse($r->date)->format('j') => $r->status instanceof AttendanceStatus ? $r->status->value : $r->status,
                ]));

            foreach ($members as $member) {
                $sid = $member->student_id;
                $studentDays = $attendances->get($sid, collect());

                $counts = [
                    AttendanceStatus::Present->value => 0,
                    AttendanceStatus::Sick->value => 0,
                    AttendanceStatus::Permission->value => 0,
                    AttendanceStatus::Absent->value => 0,
                ];

                foreach ($days as $day) {
                    $st = $studentDays->get($day);
                    if ($st && isset($counts[$st])) {
                        $counts[$st]++;
                    }
                }

                $recap[$sid] = [
                    'name' => $member->student->full_name,
                    'nis' => $member->student->nis,
                    'days' => $studentDays->all(),
                    'counts' => $counts,
                ];

                // Accumulate class totals.
                foreach ($counts as $status => $count) {
                    $totals[$status] = ($totals[$status] ?? 0) + $count;
                }
            }
        }

        // Build month options.
        $monthOptions = collect(range(1, 12))
            ->mapWithKeys(fn ($m) => [
                $m => Carbon::create(2000, $m)->locale('id')->translatedFormat('F'),
            ])->all();

        $yearOptions = collect(range(now()->year - 2, now()->year + 1))
            ->mapWithKeys(fn ($y) => [$y => (string) $y])
            ->all();

        return view('livewire.attendance.student-attendance-recap', [
            'classOptions' => $classOptions,
            'selectedClass' => $selectedClass,
            'days' => $days,
            'daysInMonth' => $daysInMonth,
            'recap' => $recap,
            'totals' => $totals,
            'statusOptions' => AttendanceStatus::options(),
            'monthOptions' => $monthOptions,
            'yearOptions' => $yearOptions,
            'monthLabel' => Carbon::create($this->year, $this->month)->locale('id')->translatedFormat('F Y'),
        ]);
    }
}
