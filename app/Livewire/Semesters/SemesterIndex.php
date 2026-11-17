<?php

namespace App\Livewire\Semesters;

use App\Livewire\Forms\SemesterForm;
use App\Models\AcademicYear;
use App\Models\Semester;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Semester')]
class SemesterIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public ?int $academicYearId = null;

    public SemesterForm $form;

    public bool $showForm = false;

    public function mount(): void
    {
        $this->authorize('viewAny', Semester::class);
    }

    public function updatingAcademicYearId(): void
    {
        $this->resetPage();
    }

    /**
     * Auto-set the semester number when the name changes.
     */
    public function updatedFormName(): void
    {
        $this->form->number = $this->form->name === 'Ganjil' ? 1 : 2;
    }

    public function create(): void
    {
        $this->authorize('create', Semester::class);

        $this->form->reset();
        $this->form->resetValidation();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $semester = Semester::findOrFail($id);
        $this->authorize('update', $semester);

        $this->form->resetValidation();
        $this->form->fillFrom($semester);
        $this->showForm = true;
    }

    public function save(): void
    {
        $data = $this->form->validate();

        if ($this->form->semesterId === null) {
            $this->authorize('create', Semester::class);
            Semester::create($data);
            $message = 'Semester berhasil ditambahkan.';
        } else {
            $semester = Semester::findOrFail($this->form->semesterId);
            $this->authorize('update', $semester);
            $semester->update($data);
            $message = 'Semester berhasil diperbarui.';
        }

        $this->showForm = false;
        $this->form->reset();
        $this->dispatch('notify', message: $message);
    }

    public function delete(int $id): void
    {
        $semester = Semester::findOrFail($id);
        $this->authorize('delete', $semester);

        $semester->delete();
        $this->dispatch('notify', message: 'Semester berhasil dihapus.');
    }

    public function render(): View
    {
        $semesters = Semester::query()
            ->with('academicYear')
            ->forAcademicYear($this->academicYearId)
            ->orderByDesc('academic_year_id')
            ->orderBy('number')
            ->paginate(15);

        return view('livewire.semesters.semester-index', [
            'semesters' => $semesters,
            'academicYearOptions' => AcademicYear::orderByDesc('year')->pluck('year', 'id')->all(),
        ]);
    }
}
