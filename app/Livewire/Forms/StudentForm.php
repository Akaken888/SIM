<?php

namespace App\Livewire\Forms;

use App\Enums\Gender;
use App\Enums\StudentStatus;
use App\Models\Student;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Form;

class StudentForm extends Form
{
    #[Locked]
    public ?int $studentId = null;

    public string $nis = '';

    public string $nisn = '';

    public string $full_name = '';

    public string $gender = '';

    public string $birth_place = '';

    public string $birth_date = '';

    public string $religion = '';

    public string $address = '';

    public string $phone = '';

    public string $enrollment_date = '';

    public string $status = '';

    public string $previous_school = '';

    public function fillFrom(Student $student): void
    {
        $this->studentId = $student->id;
        $this->nis = $student->nis;
        $this->nisn = (string) $student->nisn;
        $this->full_name = $student->full_name;
        $this->gender = $student->gender;
        $this->birth_place = (string) $student->birth_place;
        $this->birth_date = $student->birth_date?->format('Y-m-d') ?? '';
        $this->religion = (string) $student->religion;
        $this->address = (string) $student->address;
        $this->phone = (string) $student->phone;
        $this->enrollment_date = $student->enrollment_date?->format('Y-m-d') ?? '';
        $this->status = $student->status;
        $this->previous_school = (string) $student->previous_school;
    }

    /** @return array<string, mixed> */
    protected function rules(): array
    {
        return [
            'nis' => ['required', 'string', 'max:20', Rule::unique('students', 'nis')->ignore($this->studentId)],
            'nisn' => ['nullable', 'string', 'max:10', 'regex:/^\d{10}$/'],
            'full_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'string', Rule::in(array_keys(Gender::options()))],
            'birth_place' => ['nullable', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date'],
            'religion' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:20'],
            'enrollment_date' => ['required', 'date'],
            'status' => ['required', 'string', Rule::in(array_keys(StudentStatus::options()))],
            'previous_school' => ['nullable', 'string', 'max:255'],
        ];
    }

    /** @return array<string, string> */
    protected function validationAttributes(): array
    {
        return [
            'nis' => 'NIS',
            'nisn' => 'NISN',
            'full_name' => 'nama lengkap',
            'gender' => 'jenis kelamin',
            'birth_place' => 'tempat lahir',
            'birth_date' => 'tanggal lahir',
            'religion' => 'agama',
            'address' => 'alamat',
            'phone' => 'nomor HP',
            'enrollment_date' => 'tanggal masuk',
            'status' => 'status siswa',
            'previous_school' => 'asal sekolah',
        ];
    }

    /** @return array<string, string> */
    protected function messages(): array
    {
        return [
            'nisn.regex' => 'NISN harus 10 digit angka.',
        ];
    }
}
