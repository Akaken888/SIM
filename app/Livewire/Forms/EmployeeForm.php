<?php

namespace App\Livewire\Forms;

use App\Enums\EmployeePosition;
use App\Enums\EmploymentStatus;
use App\Enums\Gender;
use App\Models\Employee;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Form;

class EmployeeForm extends Form
{
    #[Locked]
    public ?int $employeeId = null;

    public string $nip = '';

    public string $nuptk = '';

    public string $full_name = '';

    public string $gender = '';

    public string $birth_place = '';

    public string $birth_date = '';

    public string $religion = '';

    public string $address = '';

    public string $phone = '';

    public string $email = '';

    public string $position = '';

    public string $employment_status = '';

    public string $join_date = '';

    public string $end_date = '';

    public function fillFrom(Employee $employee): void
    {
        $this->employeeId = $employee->id;
        $this->nip = (string) $employee->nip;
        $this->nuptk = (string) $employee->nuptk;
        $this->full_name = $employee->full_name;
        $this->gender = $employee->gender;
        $this->birth_place = (string) $employee->birth_place;
        $this->birth_date = $employee->birth_date?->format('Y-m-d') ?? '';
        $this->religion = (string) $employee->religion;
        $this->address = (string) $employee->address;
        $this->phone = (string) $employee->phone;
        $this->email = (string) $employee->email;
        $this->position = $employee->position;
        $this->employment_status = $employee->employment_status;
        $this->join_date = $employee->join_date?->format('Y-m-d') ?? '';
        $this->end_date = $employee->end_date?->format('Y-m-d') ?? '';
    }

    /** @return array<string, mixed> */
    protected function rules(): array
    {
        return [
            'nip' => ['nullable', 'string', 'max:18', 'regex:/^\d{18}$/', Rule::unique('employees', 'nip')->ignore($this->employeeId)],
            'nuptk' => ['nullable', 'string', 'max:16', 'regex:/^\d{16}$/', Rule::unique('employees', 'nuptk')->ignore($this->employeeId)],
            'full_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'string', Rule::in(array_keys(Gender::options()))],
            'birth_place' => ['nullable', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date'],
            'religion' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'position' => ['required', 'string', Rule::in(array_keys(EmployeePosition::options()))],
            'employment_status' => ['required', 'string', Rule::in(array_keys(EmploymentStatus::options()))],
            'join_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after:join_date'],
        ];
    }

    /** @return array<string, string> */
    protected function validationAttributes(): array
    {
        return [
            'nip' => 'NIP',
            'nuptk' => 'NUPTK',
            'full_name' => 'nama lengkap',
            'gender' => 'jenis kelamin',
            'birth_place' => 'tempat lahir',
            'birth_date' => 'tanggal lahir',
            'religion' => 'agama',
            'address' => 'alamat',
            'phone' => 'nomor HP',
            'email' => 'email',
            'position' => 'jabatan',
            'employment_status' => 'status kepegawaian',
            'join_date' => 'tanggal bergabung',
            'end_date' => 'tanggal berhenti',
        ];
    }

    /** @return array<string, string> */
    protected function messages(): array
    {
        return [
            'nip.regex' => 'NIP harus 18 digit angka.',
            'nuptk.regex' => 'NUPTK harus 16 digit angka.',
            'end_date.after' => 'Tanggal berhenti harus setelah tanggal bergabung.',
        ];
    }
}
