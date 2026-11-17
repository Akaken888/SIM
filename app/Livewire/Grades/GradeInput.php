<?php

namespace App\Livewire\Grades;

use App\Enums\GradeType;
use App\Enums\Permission;
use App\Models\AcademicYear;
use App\Models\ClassMember;
use App\Models\GradeComponent;
use App\Models\Semester;
use App\Models\StudentGrade;
use App\Models\SubjectTeacher;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Input nilai per komponen per mapel per rombel.
 *
 * Guru memilih subjectTeacher → tampil grid siswa × komponen,
 * isi nilai, simpan bulk.
 */
#[Title('Input Nilai')]
class GradeInput extends Component
{
    #[Url]
    public ?int $subjectTeacherId = null;

    #[Url]
    public string $gradeType = 'pengetahuan';

    /**
     * scores[componentId][studentId] = score (string untuk input)
     *
     * @var array<int, array<int, string>>
     */
    public array $scores = [];

    public function mount(): void
    {
        $this->authorize(Permission::GradesInput->value);
    }

    public function updatedSubjectTeacherId(): void
    {
        $this->loadScores();
    }

    public function updatedGradeType(): void
    {
        $this->loadScores();
    }

    public function loadScores(): void
    {
        if ($this->subjectTeacherId === null) {
            $this->scores = [];

            return;
        }

        $st = SubjectTeacher::with(['gradeComponents.studentGrades'])->find($this->subjectTeacherId);

        if (! $st) {
            $this->scores = [];

            return;
        }

        $members = ClassMember::where('school_class_id', $st->school_class_id)
            ->where('status', 'aktif')
            ->with('student')
            ->orderBy('id')
            ->get();

        $components = $st->gradeComponents
            ->filter(fn ($c) => $c->type instanceof GradeType
                ? $c->type->value === $this->gradeType
                : $c->type === $this->gradeType)
            ->sortBy('sort_order');

        $this->scores = [];

        foreach ($components as $component) {
            $gradesByStudent = $component->studentGrades->keyBy('student_id');

            foreach ($members as $member) {
                $existing = $gradesByStudent->get($member->student_id);
                $this->scores[$component->id][$member->student_id] = $existing
                    ? (string) $existing->score
                    : '';
            }
        }
    }

    public function save(): void
    {
        $this->authorize(Permission::GradesInput->value);

        // Validate: each score, if filled, must be 0–100.
        $rules = [];
        foreach ($this->scores as $componentId => $students) {
            foreach ($students as $studentId => $score) {
                $key = "scores.{$componentId}.{$studentId}";
                $rules[$key] = ['nullable', 'numeric', 'min:0', 'max:100'];
            }
        }

        $this->validate($rules);

        foreach ($this->scores as $componentId => $students) {
            foreach ($students as $studentId => $score) {
                StudentGrade::updateOrCreate(
                    ['grade_component_id' => $componentId, 'student_id' => $studentId],
                    ['score' => $score !== '' ? (float) $score : null],
                );
            }
        }

        $this->dispatch('notify', message: 'Nilai berhasil disimpan.');
    }

    public function addComponent(): void
    {
        $this->authorize(Permission::GradesInput->value);

        $st = SubjectTeacher::find($this->subjectTeacherId);

        if (! $st) {
            return;
        }

        $existing = GradeComponent::where('subject_teacher_id', $this->subjectTeacherId)
            ->where('type', $this->gradeType)
            ->count();

        $names = ['pengetahuan' => ['UH 1', 'UH 2', 'UH 3', 'UTS', 'UAS'], 'keterampilan' => ['Praktik 1', 'Praktik 2', 'Proyek', 'Portofolio']];
        $defaultNames = $names[$this->gradeType] ?? [];
        $newName = $defaultNames[$existing] ?? 'Komponen '.($existing + 1);

        GradeComponent::create([
            'subject_teacher_id' => $this->subjectTeacherId,
            'name' => $newName,
            'type' => $this->gradeType,
            'weight' => 1,
            'sort_order' => $existing,
        ]);

        $this->loadScores();
        $this->dispatch('notify', message: 'Komponen nilai ditambahkan.');
    }

    public function deleteComponent(int $componentId): void
    {
        $this->authorize(Permission::GradesInput->value);
        GradeComponent::findOrFail($componentId)->delete();
        $this->loadScores();
        $this->dispatch('notify', message: 'Komponen nilai dihapus.');
    }

    public function render(): View
    {
        $activeSemester = Semester::where('is_active', true)->first();
        $activeYear = AcademicYear::active()->first();

        // Daftar subject-teacher yang bisa dipilih guru ini.
        $stOptions = collect();

        if ($activeSemester) {
            $query = SubjectTeacher::with(['subject', 'schoolClass'])
                ->where('semester_id', $activeSemester->id);

            // Guru hanya bisa input nilainya sendiri.
            if (! auth()->user()->can(Permission::GradesView->value)) {
                $employee = auth()->user()->employee ?? null;
                if ($employee) {
                    $query->where('employee_id', $employee->id);
                }
            }

            $stOptions = $query->get()->mapWithKeys(fn ($st) => [
                $st->id => $st->subject->name.' — '.$st->schoolClass->name,
            ]);
        }

        $subjectTeacher = $this->subjectTeacherId
            ? SubjectTeacher::with(['gradeComponents' => fn ($q) => $q->orderBy('sort_order'), 'subject', 'schoolClass'])
                ->find($this->subjectTeacherId)
            : null;

        $members = [];
        $components = collect();

        if ($subjectTeacher) {
            $members = ClassMember::where('school_class_id', $subjectTeacher->school_class_id)
                ->where('status', 'aktif')
                ->with('student')
                ->orderBy('id')
                ->get();

            $components = $subjectTeacher->gradeComponents
                ->filter(fn ($c) => $c->type instanceof GradeType
                    ? $c->type->value === $this->gradeType
                    : $c->type === $this->gradeType)
                ->sortBy('sort_order');
        }

        return view('livewire.grades.grade-input', [
            'stOptions' => $stOptions,
            'subjectTeacher' => $subjectTeacher,
            'members' => $members,
            'components' => $components,
            'gradeTypeOptions' => GradeType::options(),
        ]);
    }
}
