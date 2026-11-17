<?php

namespace App\Livewire\Attendance;

use App\Enums\Permission;
use App\Enums\TeacherAttendanceStatus;
use App\Models\Employee;
use App\Models\Semester;
use App\Models\TeacherAttendance;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Input absensi guru & pegawai dalam satu hari (bulk input satu tabel).
 */
#[Title('Absensi Guru & Pegawai')]
class TeacherAttendanceInput extends Component
{
    #[Url]
    public string $date = '';

    /**
     * @var array<int, array{status: string, notes: string}>
     */
    public array $rows = [];

    public function mount(): void
    {
        $this->authorize(Permission::TeacherAttendanceManage->value);

        if ($this->date === '') {
            $this->date = now()->toDateString();
        }

        $this->loadRows();
    }

    public function updatedDate(): void
    {
        $this->loadRows();
    }

    public function loadRows(): void
    {
        $existing = TeacherAttendance::where('date', $this->date)
            ->get()
            ->keyBy('employee_id');

        $employees = Employee::orderBy('full_name')->get();

        $this->rows = [];
        foreach ($employees as $emp) {
            $record = $existing->get($emp->id);
            $this->rows[$emp->id] = [
                'name' => $emp->full_name,
                'position' => $emp->position,
                'status' => $record ? ($record->status instanceof TeacherAttendanceStatus ? $record->status->value : $record->status) : TeacherAttendanceStatus::Present->value,
                'notes' => $record?->notes ?? '',
            ];
        }
    }

    public function save(): void
    {
        $this->authorize(Permission::TeacherAttendanceManage->value);

        $semester = Semester::where('is_active', true)->firstOrFail();

        $statuses = collect($this->rows)->keys()->mapWithKeys(fn ($eid) => [
            "rows.{$eid}.status" => ['required', 'string', 'in:'.implode(',', array_keys(TeacherAttendanceStatus::options()))],
        ])->all();

        $this->validate($statuses);

        foreach ($this->rows as $employeeId => $row) {
            TeacherAttendance::updateOrCreate(
                ['employee_id' => $employeeId, 'date' => $this->date],
                [
                    'semester_id' => $semester->id,
                    'status' => $row['status'],
                    'notes' => $row['notes'] ?: null,
                    'recorded_by' => auth()->id(),
                ]
            );
        }

        $this->dispatch('notify', message: 'Absensi pegawai berhasil disimpan.');
    }

    public function render(): View
    {
        return view('livewire.attendance.teacher-attendance-input', [
            'statusOptions' => TeacherAttendanceStatus::options(),
            'dateFormatted' => $this->date
                ? Carbon::parse($this->date)->locale('id')->translatedFormat('l, d F Y')
                : '-',
        ]);
    }
}
