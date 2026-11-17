<?php

namespace App\Livewire\SchoolClasses;

use App\Livewire\Forms\SchoolClassForm;
use App\Models\AcademicYear;
use App\Models\Room;
use App\Models\SchoolClass;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Rombongan Belajar')]
class SchoolClassIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public ?int $academicYearId = null;

    #[Url(except: '')]
    public ?int $gradeLevel = null;

    public SchoolClassForm $form;

    public bool $showForm = false;

    public function mount(): void
    {
        $this->authorize('viewAny', SchoolClass::class);
    }

    public function updating(string $property): void
    {
        if (in_array($property, ['search', 'academicYearId', 'gradeLevel'], true)) {
            $this->resetPage();
        }
    }

    public function create(): void
    {
        $this->authorize('create', SchoolClass::class);

        $this->form->reset();
        $this->form->resetValidation();

        // Default to the active academic year.
        $this->form->academic_year_id = AcademicYear::active()->value('id');
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $schoolClass = SchoolClass::findOrFail($id);
        $this->authorize('update', $schoolClass);

        $this->form->resetValidation();
        $this->form->fillFrom($schoolClass);
        $this->showForm = true;
    }

    public function save(): void
    {
        $data = $this->form->validate();

        // Auto-generate the class name from grade level and parallel.
        $data['name'] = SchoolClass::buildName($data['grade_level'], $data['parallel']);

        if ($this->form->schoolClassId === null) {
            $this->authorize('create', SchoolClass::class);
            SchoolClass::create($data);
            $message = 'Rombongan belajar berhasil ditambahkan.';
        } else {
            $schoolClass = SchoolClass::findOrFail($this->form->schoolClassId);
            $this->authorize('update', $schoolClass);
            $schoolClass->update($data);
            $message = 'Rombongan belajar berhasil diperbarui.';
        }

        $this->showForm = false;
        $this->form->reset();
        $this->dispatch('notify', message: $message);
    }

    public function delete(int $id): void
    {
        $schoolClass = SchoolClass::findOrFail($id);
        $this->authorize('delete', $schoolClass);

        $schoolClass->delete();
        $this->dispatch('notify', message: 'Rombongan belajar berhasil dihapus.');
    }

    public function render(): View
    {
        $schoolClasses = SchoolClass::query()
            ->with(['academicYear', 'room'])
            ->search($this->search)
            ->when($this->academicYearId !== null, fn ($query) => $query->where('academic_year_id', $this->academicYearId))
            ->when($this->gradeLevel !== null, fn ($query) => $query->where('grade_level', $this->gradeLevel))
            ->orderByDesc('academic_year_id')
            ->orderBy('grade_level')
            ->orderBy('parallel')
            ->paginate(15);

        return view('livewire.school-classes.school-class-index', [
            'schoolClasses' => $schoolClasses,
            'academicYearOptions' => AcademicYear::orderByDesc('year')->pluck('year', 'id')->all(),
            'gradeLevelOptions' => [10 => 'X (Sepuluh)', 11 => 'XI (Sebelas)', 12 => 'XII (Dua Belas)'],
            'roomOptions' => Room::orderBy('code')->pluck('name', 'id')->all(),
        ]);
    }
}
