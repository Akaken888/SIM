<?php

namespace App\Livewire\Lms;

use App\Enums\Permission;
use App\Models\Assignment;
use App\Models\CourseMaterial;
use App\Models\Employee;
use App\Models\Semester;
use App\Models\Student;
use App\Models\SubjectTeacher;
use App\Models\Submission;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

/**
 * LMS sederhana: materi + tugas per mapel/rombel.
 *
 * Guru: upload materi & tugas, nilai pengumpulan siswa.
 * Siswa: lihat materi, kumpulkan tugas.
 */
#[Title('Materi & Tugas')]
class LmsIndex extends Component
{
    use WithFileUploads, WithPagination;

    #[Url]
    public ?int $subjectTeacherId = null;

    public bool $showMaterialForm = false;

    public bool $showAssignmentForm = false;

    // Material form
    public string $matTitle = '';

    public string $matContent = '';

    public $matFile = null;

    public string $matPublishedAt = '';

    // Assignment form
    public string $asgTitle = '';

    public string $asgDescription = '';

    public $asgFile = null;

    public string $asgDueDate = '';

    public string $asgMaxScore = '100';

    // Grading modal
    public ?int $gradingSubmissionId = null;

    public string $gradeScore = '';

    public string $gradeFeedback = '';

    // Submit modal (student)
    public ?int $submitAssignmentId = null;

    public string $submitNotes = '';

    public $submitFile = null;

    public function mount(): void
    {
        // Guru: lms.manage; Siswa: lms.submit — keduanya bisa lihat
        $user = auth()->user();

        if (! $user->can(Permission::LmsManage->value) && ! $user->can(Permission::LmsSubmit->value)) {
            abort(403);
        }
    }

    // ── Material CRUD ───────────────────────────────────────────────

    public function createMaterial(): void
    {
        $this->authorize(Permission::LmsManage->value);
        $this->reset(['matTitle', 'matContent', 'matFile', 'matPublishedAt']);
        $this->matPublishedAt = now()->toDateString();
        $this->showMaterialForm = true;
    }

    public function saveMaterial(): void
    {
        $this->authorize(Permission::LmsManage->value);

        $this->validate([
            'matTitle' => ['required', 'string', 'max:200'],
            'matContent' => ['nullable', 'string'],
            'matFile' => ['nullable', 'file', 'max:10240'],
            'matPublishedAt' => ['nullable', 'date'],
        ]);

        $data = [
            'subject_teacher_id' => $this->subjectTeacherId,
            'title' => $this->matTitle,
            'content' => $this->matContent ?: null,
            'published_at' => $this->matPublishedAt ?: null,
            'created_by' => auth()->id(),
        ];

        if ($this->matFile) {
            $data['file_path'] = $this->matFile->store('materials', 'public');
            $data['file_name'] = $this->matFile->getClientOriginalName();
        }

        CourseMaterial::create($data);

        $this->showMaterialForm = false;
        $this->dispatch('notify', message: 'Materi berhasil diunggah.');
    }

    public function deleteMaterial(int $id): void
    {
        $this->authorize(Permission::LmsManage->value);
        $material = CourseMaterial::findOrFail($id);

        if ($material->file_path) {
            Storage::disk('public')->delete($material->file_path);
        }

        $material->delete();
        $this->dispatch('notify', message: 'Materi dihapus.');
    }

    // ── Assignment CRUD ──────────────────────────────────────────────

    public function createAssignment(): void
    {
        $this->authorize(Permission::LmsManage->value);
        $this->reset(['asgTitle', 'asgDescription', 'asgFile', 'asgDueDate', 'asgMaxScore']);
        $this->asgDueDate = now()->addDays(7)->toDateString();
        $this->asgMaxScore = '100';
        $this->showAssignmentForm = true;
    }

    public function saveAssignment(): void
    {
        $this->authorize(Permission::LmsManage->value);

        $this->validate([
            'asgTitle' => ['required', 'string', 'max:200'],
            'asgDescription' => ['nullable', 'string'],
            'asgFile' => ['nullable', 'file', 'max:10240'],
            'asgDueDate' => ['required', 'date'],
            'asgMaxScore' => ['required', 'numeric', 'min:1', 'max:100'],
        ]);

        $data = [
            'subject_teacher_id' => $this->subjectTeacherId,
            'title' => $this->asgTitle,
            'description' => $this->asgDescription ?: null,
            'max_score' => (float) $this->asgMaxScore,
            'due_date' => $this->asgDueDate,
            'created_by' => auth()->id(),
        ];

        if ($this->asgFile) {
            $data['file_path'] = $this->asgFile->store('assignments', 'public');
            $data['file_name'] = $this->asgFile->getClientOriginalName();
        }

        Assignment::create($data);

        $this->showAssignmentForm = false;
        $this->dispatch('notify', message: 'Tugas berhasil dibuat.');
    }

    public function deleteAssignment(int $id): void
    {
        $this->authorize(Permission::LmsManage->value);
        $assignment = Assignment::findOrFail($id);

        if ($assignment->file_path) {
            Storage::disk('public')->delete($assignment->file_path);
        }

        $assignment->delete();
        $this->dispatch('notify', message: 'Tugas dihapus.');
    }

    // ── Student submit ───────────────────────────────────────────────

    public function openSubmit(int $assignmentId): void
    {
        $this->submitAssignmentId = $assignmentId;
        $this->submitNotes = '';
        $this->submitFile = null;
        $this->resetValidation();
    }

    public function saveSubmit(): void
    {
        $this->authorize(Permission::LmsSubmit->value);

        $assignment = Assignment::findOrFail($this->submitAssignmentId);

        // Find student by user.
        $student = Student::where('user_id', auth()->id())->first();

        if (! $student) {
            $this->addError('submitFile', 'Akun ini tidak terhubung ke data siswa.');

            return;
        }

        $this->validate([
            'submitFile' => ['nullable', 'file', 'max:10240'],
            'submitNotes' => ['nullable', 'string', 'max:500'],
        ]);

        $data = [
            'student_id' => $student->id,
            'notes' => $this->submitNotes ?: null,
            'submitted_at' => now(),
        ];

        if ($this->submitFile) {
            $data['file_path'] = $this->submitFile->store('submissions', 'public');
            $data['file_name'] = $this->submitFile->getClientOriginalName();
        }

        Submission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'student_id' => $student->id],
            $data,
        );

        $this->submitAssignmentId = null;
        $this->dispatch('notify', message: 'Tugas berhasil dikumpulkan.');
    }

    // ── Grading ──────────────────────────────────────────────────────

    public function openGrade(int $submissionId): void
    {
        $this->authorize(Permission::LmsManage->value);
        $sub = Submission::findOrFail($this->gradingSubmissionId = $submissionId);
        $this->gradeScore = (string) $sub->score;
        $this->gradeFeedback = (string) $sub->feedback;
    }

    public function saveGrade(): void
    {
        $this->authorize(Permission::LmsManage->value);

        $assignment = Submission::findOrFail($this->gradingSubmissionId)->assignment;

        $this->validate([
            'gradeScore' => ['nullable', 'numeric', 'min:0', 'max:'.$assignment->max_score],
            'gradeFeedback' => ['nullable', 'string', 'max:500'],
        ]);

        Submission::findOrFail($this->gradingSubmissionId)->update([
            'score' => $this->gradeScore !== '' ? (float) $this->gradeScore : null,
            'feedback' => $this->gradeFeedback ?: null,
            'graded_by' => auth()->id(),
            'graded_at' => now(),
        ]);

        $this->gradingSubmissionId = null;
        $this->dispatch('notify', message: 'Nilai tugas disimpan.');
    }

    // ── Render ───────────────────────────────────────────────────────

    public function render(): View
    {
        $user = auth()->user();
        $activeSemester = Semester::where('is_active', true)->first();

        $stOptions = collect();

        if ($activeSemester) {
            $query = SubjectTeacher::with(['subject', 'schoolClass'])
                ->where('semester_id', $activeSemester->id);

            if ($user->can(Permission::LmsManage->value) && ! $user->can(Permission::StudentsView->value)) {
                // Guru only sees their own classes.
                $employee = Employee::where('user_id', $user->id)->first();

                if ($employee) {
                    $query->where('employee_id', $employee->id);
                }
            }

            $stOptions = $query->get()->mapWithKeys(fn ($st) => [
                $st->id => $st->subject->name.' — '.$st->schoolClass->name,
            ]);
        }

        $materials = collect();
        $assignments = collect();
        $mySubmissions = collect();

        if ($this->subjectTeacherId) {
            $materials = CourseMaterial::where('subject_teacher_id', $this->subjectTeacherId)
                ->latest()
                ->get();

            $assignments = Assignment::where('subject_teacher_id', $this->subjectTeacherId)
                ->latest()
                ->get();

            // For students: load their submissions.
            if ($user->can(Permission::LmsSubmit->value)) {
                $student = Student::where('user_id', $user->id)->first();

                if ($student) {
                    $mySubmissions = Submission::whereIn('assignment_id', $assignments->pluck('id'))
                        ->where('student_id', $student->id)
                        ->get()
                        ->keyBy('assignment_id');
                }
            }
        }

        // For grading modal: load submissions of the selected assignment.
        $gradingSub = $this->gradingSubmissionId
            ? Submission::with('student')->find($this->gradingSubmissionId)
            : null;

        return view('livewire.lms.lms-index', [
            'stOptions' => $stOptions->all(),
            'materials' => $materials,
            'assignments' => $assignments,
            'mySubmissions' => $mySubmissions,
            'canManage' => $user->can(Permission::LmsManage->value),
            'gradingSub' => $gradingSub,
        ]);
    }
}
