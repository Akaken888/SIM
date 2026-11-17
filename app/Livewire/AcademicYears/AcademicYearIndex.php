<?php

namespace App\Livewire\AcademicYears;

use App\Livewire\Forms\AcademicYearForm;
use App\Models\AcademicYear;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Tahun Ajaran')]
class AcademicYearIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    public AcademicYearForm $form;

    public bool $showForm = false;

    public function mount(): void
    {
        $this->authorize('viewAny', AcademicYear::class);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->authorize('create', AcademicYear::class);

        $this->form->reset();
        $this->form->resetValidation();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $academicYear = AcademicYear::findOrFail($id);
        $this->authorize('update', $academicYear);

        $this->form->resetValidation();
        $this->form->fillFrom($academicYear);
        $this->showForm = true;
    }

    public function save(): void
    {
        $data = $this->form->validate();

        if ($this->form->academicYearId === null) {
            $this->authorize('create', AcademicYear::class);
            AcademicYear::create($data);
            $message = 'Tahun ajaran berhasil ditambahkan.';
        } else {
            $academicYear = AcademicYear::findOrFail($this->form->academicYearId);
            $this->authorize('update', $academicYear);
            $academicYear->update($data);
            $message = 'Tahun ajaran berhasil diperbarui.';
        }

        $this->showForm = false;
        $this->form->reset();
        $this->dispatch('notify', message: $message);
    }

    public function delete(int $id): void
    {
        $academicYear = AcademicYear::findOrFail($id);
        $this->authorize('delete', $academicYear);

        $academicYear->delete();
        $this->dispatch('notify', message: 'Tahun ajaran berhasil dihapus.');
    }

    public function render(): View
    {
        $academicYears = AcademicYear::query()
            ->withCount('semesters')
            ->search($this->search)
            ->orderByDesc('year')
            ->paginate(15);

        return view('livewire.academic-years.academic-year-index', [
            'academicYears' => $academicYears,
        ]);
    }
}
