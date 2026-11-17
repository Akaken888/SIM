<?php

namespace App\Livewire\Students;

use App\Enums\Gender;
use App\Enums\GuardianRelationship;
use App\Enums\StudentStatus;
use App\Livewire\Forms\StudentForm;
use App\Models\AcademicYear;
use App\Models\ClassMember;
use App\Models\Guardian;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Data Siswa')]
class StudentIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $status = '';

    #[Url(except: '')]
    public ?int $classId = null;

    public StudentForm $form;

    public bool $showForm = false;

    // --- Wali / Guardian sub-panel ---
    public ?int $viewingStudentId = null;

    public bool $showGuardianForm = false;

    public ?int $editingGuardianId = null;

    public string $guardianName = '';

    public string $guardianRelationship = '';

    public string $guardianPhone = '';

    public string $guardianEmail = '';

    public string $guardianAddress = '';

    public string $guardianOccupation = '';

    // --- Assign to class sub-panel ---
    public bool $showAssignClass = false;

    public ?int $assignStudentId = null;

    public ?int $assignClassId = null;

    public string $assignJoinedAt = '';

    public function mount(): void
    {
        $this->authorize('viewAny', Student::class);
    }

    public function updating(string $property): void
    {
        if (in_array($property, ['search', 'status', 'classId'], true)) {
            $this->resetPage();
        }
    }

    // ---------------------------------------------------------------
    // Student CRUD
    // ---------------------------------------------------------------

    public function create(): void
    {
        $this->authorize('create', Student::class);

        $this->form->reset();
        $this->form->resetValidation();
        $this->form->enrollment_date = now()->format('Y-m-d');
        $this->form->status = StudentStatus::Active->value;
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $student = Student::findOrFail($id);
        $this->authorize('update', $student);

        $this->form->resetValidation();
        $this->form->fillFrom($student);
        $this->showForm = true;
    }

    public function save(): void
    {
        $data = $this->form->validate();

        foreach (['nisn', 'birth_place', 'birth_date', 'religion', 'address', 'phone', 'previous_school'] as $field) {
            if (isset($data[$field]) && $data[$field] === '') {
                $data[$field] = null;
            }
        }

        if ($this->form->studentId === null) {
            $this->authorize('create', Student::class);
            Student::create($data);
            $message = 'Data siswa berhasil ditambahkan.';
        } else {
            $student = Student::findOrFail($this->form->studentId);
            $this->authorize('update', $student);
            $student->update($data);
            $message = 'Data siswa berhasil diperbarui.';
        }

        $this->showForm = false;
        $this->form->reset();
        $this->dispatch('notify', message: $message);
    }

    public function delete(int $id): void
    {
        $student = Student::findOrFail($id);
        $this->authorize('delete', $student);

        $student->delete();
        $this->dispatch('notify', message: 'Data siswa berhasil dihapus.');
    }

    // ---------------------------------------------------------------
    // Guardian management
    // ---------------------------------------------------------------

    public function viewGuardians(int $studentId): void
    {
        $this->viewingStudentId = $studentId;
        $this->showGuardianForm = false;
        $this->resetGuardianForm();
    }

    public function closeGuardians(): void
    {
        $this->viewingStudentId = null;
        $this->showGuardianForm = false;
        $this->resetGuardianForm();
    }

    public function createGuardian(): void
    {
        $this->resetGuardianForm();
        $this->showGuardianForm = true;
    }

    public function editGuardian(int $guardianId): void
    {
        $guardian = Guardian::findOrFail($guardianId);

        $this->editingGuardianId = $guardian->id;
        $this->guardianName = $guardian->name;
        $this->guardianRelationship = $guardian->relationship;
        $this->guardianPhone = $guardian->phone;
        $this->guardianEmail = (string) $guardian->email;
        $this->guardianAddress = (string) $guardian->address;
        $this->guardianOccupation = (string) $guardian->occupation;
        $this->showGuardianForm = true;
    }

    public function saveGuardian(): void
    {
        $student = Student::findOrFail($this->viewingStudentId);
        $this->authorize('manageGuardians', $student);

        $validated = $this->validate([
            'guardianName' => ['required', 'string', 'max:255'],
            'guardianRelationship' => ['required', 'string', 'in:'.implode(',', array_keys(GuardianRelationship::options()))],
            'guardianPhone' => ['required', 'string', 'max:20'],
            'guardianEmail' => ['nullable', 'email', 'max:255'],
            'guardianAddress' => ['nullable', 'string', 'max:500'],
            'guardianOccupation' => ['nullable', 'string', 'max:100'],
        ]);

        $guardianData = [
            'name' => $validated['guardianName'],
            'relationship' => $validated['guardianRelationship'],
            'phone' => $validated['guardianPhone'],
            'email' => $validated['guardianEmail'] ?: null,
            'address' => $validated['guardianAddress'] ?: null,
            'occupation' => $validated['guardianOccupation'] ?: null,
        ];

        if ($this->editingGuardianId === null) {
            $student->guardians()->create($guardianData);
            $message = 'Data wali berhasil ditambahkan.';
        } else {
            Guardian::findOrFail($this->editingGuardianId)->update($guardianData);
            $message = 'Data wali berhasil diperbarui.';
        }

        $this->showGuardianForm = false;
        $this->resetGuardianForm();
        $this->dispatch('notify', message: $message);
    }

    public function deleteGuardian(int $guardianId): void
    {
        Guardian::findOrFail($guardianId)->delete();
        $this->dispatch('notify', message: 'Data wali berhasil dihapus.');
    }

    private function resetGuardianForm(): void
    {
        $this->editingGuardianId = null;
        $this->guardianName = '';
        $this->guardianRelationship = '';
        $this->guardianPhone = '';
        $this->guardianEmail = '';
        $this->guardianAddress = '';
        $this->guardianOccupation = '';
        $this->resetValidation(['guardianName', 'guardianRelationship', 'guardianPhone', 'guardianEmail', 'guardianAddress', 'guardianOccupation']);
    }

    // ---------------------------------------------------------------
    // Assign to class
    // ---------------------------------------------------------------

    public function openAssignClass(int $studentId): void
    {
        $this->authorize('update', Student::findOrFail($studentId));
        $this->assignStudentId = $studentId;
        $this->assignClassId = null;
        $this->assignJoinedAt = now()->format('Y-m-d');
        $this->showAssignClass = true;
    }

    public function saveAssignClass(): void
    {
        $this->authorize('update', Student::findOrFail($this->assignStudentId));

        $this->validate([
            'assignClassId' => ['required', 'exists:school_classes,id'],
            'assignJoinedAt' => ['required', 'date'],
        ], [], [
            'assignClassId' => 'rombongan belajar',
            'assignJoinedAt' => 'tanggal masuk',
        ]);

        // Deactivate previous membership in same academic year.
        $newClass = SchoolClass::findOrFail($this->assignClassId);
        ClassMember::where('student_id', $this->assignStudentId)
            ->whereHas('schoolClass', fn ($q) => $q->where('academic_year_id', $newClass->academic_year_id))
            ->where('status', 'aktif')
            ->update(['status' => 'pindah', 'left_at' => $this->assignJoinedAt]);

        ClassMember::create([
            'school_class_id' => $this->assignClassId,
            'student_id' => $this->assignStudentId,
            'joined_at' => $this->assignJoinedAt,
            'left_at' => null,
            'status' => 'aktif',
        ]);

        $this->showAssignClass = false;
        $this->assignStudentId = null;
        $this->assignClassId = null;
        $this->dispatch('notify', message: 'Siswa berhasil ditempatkan ke rombel.');
    }

    // ---------------------------------------------------------------
    // Render
    // ---------------------------------------------------------------

    public function render(): View
    {
        $students = Student::query()
            ->with(['classMembers.schoolClass'])
            ->search($this->search)
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status))
            ->when($this->classId !== null, fn ($q) => $q->whereHas(
                'classMembers',
                fn ($q) => $q->where('school_class_id', $this->classId)->where('status', 'aktif')
            ))
            ->orderBy('full_name')
            ->paginate(15);

        $activeYear = AcademicYear::active()->first();
        $classOptions = $activeYear
            ? SchoolClass::where('academic_year_id', $activeYear->id)
                ->orderBy('grade_level')->orderBy('parallel')
                ->pluck('name', 'id')->all()
            : [];

        $viewingStudent = $this->viewingStudentId
            ? Student::with('guardians')->find($this->viewingStudentId)
            : null;

        return view('livewire.students.student-index', [
            'students' => $students,
            'statusOptions' => StudentStatus::options(),
            'classOptions' => $classOptions,
            'allClassOptions' => SchoolClass::orderByDesc('academic_year_id')->orderBy('grade_level')->orderBy('parallel')
                ->with('academicYear')->get()
                ->mapWithKeys(fn ($c) => [$c->id => $c->name.' ('.$c->academicYear->year.')'])
                ->all(),
            'genderOptions' => Gender::options(),
            'guardianRelationshipOptions' => GuardianRelationship::options(),
            'viewingStudent' => $viewingStudent,
        ]);
    }
}
