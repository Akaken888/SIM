<?php

namespace App\Livewire\Employees;

use App\Enums\EmployeePosition;
use App\Enums\EmploymentStatus;
use App\Enums\Gender;
use App\Livewire\Forms\EmployeeForm;
use App\Models\Employee;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Data Guru & Pegawai')]
class EmployeeIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $position = '';

    #[Url(except: '')]
    public string $employmentStatus = '';

    public EmployeeForm $form;

    public bool $showForm = false;

    public function mount(): void
    {
        $this->authorize('viewAny', Employee::class);
    }

    public function updating(string $property): void
    {
        if (in_array($property, ['search', 'position', 'employmentStatus'], true)) {
            $this->resetPage();
        }
    }

    public function create(): void
    {
        $this->authorize('create', Employee::class);

        $this->form->reset();
        $this->form->resetValidation();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $employee = Employee::findOrFail($id);
        $this->authorize('update', $employee);

        $this->form->resetValidation();
        $this->form->fillFrom($employee);
        $this->showForm = true;
    }

    public function save(): void
    {
        $data = $this->form->validate();

        // Normalize empty strings to null for nullable fields.
        foreach (['nip', 'nuptk', 'birth_place', 'birth_date', 'religion', 'address', 'phone', 'email', 'end_date'] as $field) {
            if (isset($data[$field]) && $data[$field] === '') {
                $data[$field] = null;
            }
        }

        if ($this->form->employeeId === null) {
            $this->authorize('create', Employee::class);
            Employee::create($data);
            $message = 'Data pegawai berhasil ditambahkan.';
        } else {
            $employee = Employee::findOrFail($this->form->employeeId);
            $this->authorize('update', $employee);
            $employee->update($data);
            $message = 'Data pegawai berhasil diperbarui.';
        }

        $this->showForm = false;
        $this->form->reset();
        $this->dispatch('notify', message: $message);
    }

    public function delete(int $id): void
    {
        $employee = Employee::findOrFail($id);
        $this->authorize('delete', $employee);

        $employee->delete();
        $this->dispatch('notify', message: 'Data pegawai berhasil dihapus.');
    }

    public function render(): View
    {
        $employees = Employee::query()
            ->search($this->search)
            ->when($this->position !== '', fn ($q) => $q->where('position', $this->position))
            ->when($this->employmentStatus !== '', fn ($q) => $q->where('employment_status', $this->employmentStatus))
            ->orderBy('full_name')
            ->paginate(15);

        return view('livewire.employees.employee-index', [
            'employees' => $employees,
            'positionOptions' => EmployeePosition::options(),
            'employmentStatusOptions' => EmploymentStatus::options(),
            'genderOptions' => Gender::options(),
        ]);
    }
}
