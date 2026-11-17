<?php

namespace App\Livewire\Schedules;

use App\Enums\Permission;
use App\Models\AcademicYear;
use App\Models\Employee;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Subject;
use App\Models\TimeSlot;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Penyusunan jadwal pelajaran.
 *
 * Tampilan: grid hari × jam dengan form tambah/ubah per slot.
 * Deteksi bentrok dilakukan sebelum menyimpan.
 */
#[Title('Jadwal Pelajaran')]
class ScheduleIndex extends Component
{
    // ── Filter ──────────────────────────────────────────────────────
    #[Url]
    public ?int $classId = null;

    #[Url(except: 'class')]
    public string $viewMode = 'class'; // class|teacher

    #[Url]
    public ?int $employeeId = null;

    // ── Form ────────────────────────────────────────────────────────
    public bool $showForm = false;

    public ?int $editingId = null;

    public ?int $formDay = null;

    public ?int $formSlotId = null;

    public ?int $formSubjectId = null;

    public ?int $formEmployeeId = null;

    public ?int $formRoomId = null;

    /** @var array<string, string> */
    public array $conflicts = [];

    public function mount(): void
    {
        $this->authorize(Permission::SchedulesView->value);
    }

    // ── Open form ───────────────────────────────────────────────────

    public function openCreate(int $day, int $slotId): void
    {
        $this->authorize(Permission::SchedulesManage->value);

        $this->editingId = null;
        $this->formDay = $day;
        $this->formSlotId = $slotId;
        $this->formSubjectId = null;
        $this->formEmployeeId = null;
        $this->formRoomId = null;
        $this->conflicts = [];
        $this->resetValidation();
        $this->showForm = true;
    }

    public function openEdit(int $scheduleId): void
    {
        $this->authorize(Permission::SchedulesManage->value);

        $schedule = Schedule::findOrFail($scheduleId);
        $this->editingId = $scheduleId;
        $this->formDay = $schedule->day_of_week;
        $this->formSlotId = $schedule->time_slot_id;
        $this->formSubjectId = $schedule->subject_id;
        $this->formEmployeeId = $schedule->employee_id;
        $this->formRoomId = $schedule->room_id;
        $this->conflicts = [];
        $this->resetValidation();
        $this->showForm = true;
    }

    // ── Live conflict check ─────────────────────────────────────────

    public function updatedFormEmployeeId(): void
    {
        $this->checkConflicts();
    }

    public function updatedFormRoomId(): void
    {
        $this->checkConflicts();
    }

    public function updatedFormSlotId(): void
    {
        $this->checkConflicts();
    }

    public function updatedFormDay(): void
    {
        $this->checkConflicts();
    }

    private function checkConflicts(): void
    {
        $this->conflicts = [];
        $semester = Semester::where('is_active', true)->first();

        if (! $semester || ! $this->formDay || ! $this->formSlotId) {
            return;
        }

        $excludeId = $this->editingId;

        // Teacher conflict
        if ($this->formEmployeeId) {
            $clash = Schedule::where('employee_id', $this->formEmployeeId)
                ->where('day_of_week', $this->formDay)
                ->where('time_slot_id', $this->formSlotId)
                ->where('semester_id', $semester->id)
                ->when($excludeId, fn ($q) => $q->whereKeyNot($excludeId))
                ->with(['schoolClass', 'subject'])
                ->first();

            if ($clash) {
                $this->conflicts['employee'] = "Guru sudah mengajar {$clash->subject->name} di {$clash->schoolClass->name} pada jam ini.";
            }
        }

        // Room conflict
        if ($this->formRoomId) {
            $clash = Schedule::where('room_id', $this->formRoomId)
                ->where('day_of_week', $this->formDay)
                ->where('time_slot_id', $this->formSlotId)
                ->where('semester_id', $semester->id)
                ->when($excludeId, fn ($q) => $q->whereKeyNot($excludeId))
                ->with(['schoolClass', 'subject'])
                ->first();

            if ($clash) {
                $this->conflicts['room'] = "Ruangan sudah dipakai {$clash->schoolClass->name} ({$clash->subject->name}) pada jam ini.";
            }
        }

        // Class conflict (only for create mode)
        if (! $this->editingId && $this->classId) {
            $clash = Schedule::where('school_class_id', $this->classId)
                ->where('day_of_week', $this->formDay)
                ->where('time_slot_id', $this->formSlotId)
                ->where('semester_id', $semester->id)
                ->first();

            if ($clash) {
                $this->conflicts['class'] = 'Rombel sudah memiliki jadwal di slot ini.';
            }
        }
    }

    // ── Save ────────────────────────────────────────────────────────

    public function save(): void
    {
        $this->authorize(Permission::SchedulesManage->value);

        $this->validate([
            'formDay' => ['required', 'integer', 'min:1', 'max:6'],
            'formSlotId' => ['required', 'exists:time_slots,id'],
            'formSubjectId' => ['required', 'exists:subjects,id'],
            'formEmployeeId' => ['required', 'exists:employees,id'],
            'formRoomId' => ['nullable', 'exists:rooms,id'],
        ], [], [
            'formDay' => 'hari',
            'formSlotId' => 'jam pelajaran',
            'formSubjectId' => 'mata pelajaran',
            'formEmployeeId' => 'guru',
            'formRoomId' => 'ruangan',
        ]);

        $semester = Semester::where('is_active', true)->firstOrFail();
        $academicYear = AcademicYear::active()->firstOrFail();

        $this->checkConflicts();

        if (! empty($this->conflicts)) {
            throw ValidationException::withMessages(
                collect($this->conflicts)->mapWithKeys(fn ($msg, $key) => ["form_{$key}" => $msg])->all()
            );
        }

        if ($this->editingId) {
            Schedule::findOrFail($this->editingId)->update([
                'subject_id' => $this->formSubjectId,
                'employee_id' => $this->formEmployeeId,
                'room_id' => $this->formRoomId,
                'day_of_week' => $this->formDay,
                'time_slot_id' => $this->formSlotId,
            ]);
            $message = 'Jadwal berhasil diperbarui.';
        } else {
            Schedule::create([
                'academic_year_id' => $academicYear->id,
                'semester_id' => $semester->id,
                'school_class_id' => $this->classId,
                'subject_id' => $this->formSubjectId,
                'employee_id' => $this->formEmployeeId,
                'room_id' => $this->formRoomId,
                'day_of_week' => $this->formDay,
                'time_slot_id' => $this->formSlotId,
            ]);
            $message = 'Jadwal berhasil ditambahkan.';
        }

        $this->showForm = false;
        $this->dispatch('notify', message: $message);
    }

    public function delete(int $scheduleId): void
    {
        $this->authorize(Permission::SchedulesManage->value);
        Schedule::findOrFail($scheduleId)->delete();
        $this->dispatch('notify', message: 'Jadwal berhasil dihapus.');
    }

    // ── Render ──────────────────────────────────────────────────────

    public function render(): View
    {
        $activeSemester = Semester::where('is_active', true)->first();
        $activeYear = AcademicYear::active()->first();

        $classOptions = $activeYear
            ? SchoolClass::where('academic_year_id', $activeYear->id)
                ->where('is_active', true)
                ->orderBy('grade_level')->orderBy('parallel')
                ->pluck('name', 'id')->all()
            : [];

        $employeeOptions = Employee::where('position', 'guru')
            ->orderBy('full_name')
            ->pluck('full_name', 'id')->all();

        $timeSlots = TimeSlot::orderBy('slot_number')->get();

        // Build schedule grid: day → slot_id → schedule
        $grid = [];

        if ($activeSemester) {
            $query = Schedule::with(['subject', 'employee', 'room', 'timeSlot', 'schoolClass']);

            if ($this->viewMode === 'class' && $this->classId) {
                $query->where('school_class_id', $this->classId)
                    ->where('semester_id', $activeSemester->id);
            } elseif ($this->viewMode === 'teacher' && $this->employeeId) {
                $query->where('employee_id', $this->employeeId)
                    ->where('semester_id', $activeSemester->id);
            } else {
                $query->whereRaw('1 = 0'); // empty
            }

            $schedules = $query->get();

            foreach (Schedule::DAY_LABELS as $day => $label) {
                $grid[$day] = [];
                foreach ($timeSlots as $slot) {
                    $grid[$day][$slot->id] = $schedules
                        ->where('day_of_week', $day)
                        ->where('time_slot_id', $slot->id)
                        ->first();
                }
            }
        }

        return view('livewire.schedules.schedule-index', [
            'classOptions' => $classOptions,
            'employeeOptions' => $employeeOptions,
            'timeSlots' => $timeSlots,
            'grid' => $grid,
            'days' => Schedule::DAY_LABELS,
            'activeSemester' => $activeSemester,
            'subjectOptions' => Subject::orderBy('name')->pluck('name', 'id')->all(),
            'allEmployeeOptions' => Employee::where('position', 'guru')->orderBy('full_name')->pluck('full_name', 'id')->all(),
            'roomOptions' => Room::orderBy('code')->pluck('name', 'id')->all(),
        ]);
    }
}
