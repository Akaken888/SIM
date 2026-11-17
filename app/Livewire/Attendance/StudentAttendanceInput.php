<?php

namespace App\Livewire\Attendance;

use App\Enums\AttendanceStatus;
use App\Enums\Permission;
use App\Models\AcademicYear;
use App\Models\ClassMember;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\StudentAttendance;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Input absensi harian siswa.
 *
 * Guru / TU memilih rombel + tanggal, lalu mengisi status tiap siswa
 * dalam satu form submit (bulk save).
 */
#[Title('Input Absensi Siswa')]
class StudentAttendanceInput extends Component
{
    #[Url]
    public ?int $classId = null;

    #[Url]
    public string $date = '';

    /**
     * Attendance rows: student_id => ['status' => string, 'notes' => string]
     *
     * @var array<int, array{status: string, notes: string}>
     */
    public array $rows = [];

    public function mount(): void
    {
        $this->authorize(Permission::AttendanceRecord->value);

        if ($this->date === '') {
            $this->date = now()->toDateString();
        }
    }

    public function updatedClassId(): void
    {
        $this->loadRows();
    }

    public function updatedDate(): void
    {
        $this->loadRows();
    }

    /**
     * Reload the student list and existing records whenever class/date changes.
     */
    public function loadRows(): void
    {
        if ($this->classId === null) {
            $this->rows = [];

            return;
        }

        $existing = StudentAttendance::where('school_class_id', $this->classId)
            ->where('date', $this->date)
            ->pluck('notes', 'student_id')
            ->all();

        $existingStatus = StudentAttendance::where('school_class_id', $this->classId)
            ->where('date', $this->date)
            ->pluck('status', 'student_id')
            ->all();

        $members = ClassMember::with('student')
            ->where('school_class_id', $this->classId)
            ->where('status', 'aktif')
            ->orderBy('id')
            ->get();

        $this->rows = [];
        foreach ($members as $member) {
            $sid = $member->student_id;
            $this->rows[$sid] = [
                'name' => $member->student->full_name,
                'nis' => $member->student->nis,
                'status' => $existingStatus[$sid] ?? AttendanceStatus::Present->value,
                'notes' => $existing[$sid] ?? '',
            ];
        }
    }

    public function save(): void
    {
        $this->authorize(Permission::AttendanceRecord->value);

        $semester = Semester::where('is_active', true)->firstOrFail();

        $statuses = collect($this->rows)->keys()->mapWithKeys(fn ($sid) => [
            "rows.{$sid}.status" => ['required', 'string', 'in:'.implode(',', array_keys(AttendanceStatus::options()))],
        ])->all();

        $this->validate($statuses);

        foreach ($this->rows as $studentId => $row) {
            StudentAttendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'school_class_id' => $this->classId,
                    'date' => $this->date,
                ],
                [
                    'semester_id' => $semester->id,
                    'status' => $row['status'],
                    'notes' => $row['notes'] ?: null,
                    'recorded_by' => auth()->id(),
                ]
            );
        }

        $this->dispatch('notify', message: 'Absensi berhasil disimpan.');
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

        $selectedClass = $this->classId ? SchoolClass::find($this->classId) : null;

        return view('livewire.attendance.student-attendance-input', [
            'classOptions' => $classOptions,
            'selectedClass' => $selectedClass,
            'statusOptions' => AttendanceStatus::options(),
            'dateFormatted' => $this->date
                ? Carbon::parse($this->date)->locale('id')->translatedFormat('l, d F Y')
                : '-',
        ]);
    }
}
