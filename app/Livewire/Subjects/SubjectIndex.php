<?php

namespace App\Livewire\Subjects;

use App\Enums\SubjectCategory;
use App\Livewire\Forms\SubjectForm;
use App\Models\Subject;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Mata Pelajaran')]
class SubjectIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $category = '';

    public SubjectForm $form;

    public bool $showForm = false;

    public function mount(): void
    {
        $this->authorize('viewAny', Subject::class);
    }

    public function updating(string $property): void
    {
        if (in_array($property, ['search', 'category'], true)) {
            $this->resetPage();
        }
    }

    public function create(): void
    {
        $this->authorize('create', Subject::class);

        $this->form->reset();
        $this->form->resetValidation();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $subject = Subject::findOrFail($id);
        $this->authorize('update', $subject);

        $this->form->resetValidation();
        $this->form->fillFrom($subject);
        $this->showForm = true;
    }

    public function save(): void
    {
        $data = $this->form->validate();

        if ($this->form->subjectId === null) {
            $this->authorize('create', Subject::class);
            Subject::create($data);
            $message = 'Mata pelajaran berhasil ditambahkan.';
        } else {
            $subject = Subject::findOrFail($this->form->subjectId);
            $this->authorize('update', $subject);
            $subject->update($data);
            $message = 'Mata pelajaran berhasil diperbarui.';
        }

        $this->showForm = false;
        $this->form->reset();
        $this->dispatch('notify', message: $message);
    }

    public function delete(int $id): void
    {
        $subject = Subject::findOrFail($id);
        $this->authorize('delete', $subject);

        $subject->delete();
        $this->dispatch('notify', message: 'Mata pelajaran berhasil dihapus.');
    }

    public function render(): View
    {
        $subjects = Subject::query()
            ->search($this->search)
            ->when($this->category !== '', fn ($query) => $query->where('category', $this->category))
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.subjects.subject-index', [
            'subjects' => $subjects,
            'categoryOptions' => SubjectCategory::options(),
        ]);
    }
}
