<?php

namespace App\Livewire\Forms;

use App\Models\AcademicYear;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Form;

class AcademicYearForm extends Form
{
    #[Locked]
    public ?int $academicYearId = null;

    public string $year = '';

    public string $start_date = '';

    public string $end_date = '';

    public bool $is_active = false;

    public function fillFrom(AcademicYear $academicYear): void
    {
        $this->academicYearId = $academicYear->id;
        $this->year = $academicYear->year;
        $this->start_date = $academicYear->start_date->format('Y-m-d');
        $this->end_date = $academicYear->end_date->format('Y-m-d');
        $this->is_active = $academicYear->is_active;
    }

    /** @return array<string, mixed> */
    protected function rules(): array
    {
        return [
            'year' => [
                'required', 'string', 'max:10', 'regex:/^\d{4}\/\d{4}$/',
                Rule::unique('academic_years', 'year')->ignore($this->academicYearId),
            ],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'is_active' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    protected function validationAttributes(): array
    {
        return [
            'year' => 'tahun ajaran',
            'start_date' => 'tanggal mulai',
            'end_date' => 'tanggal selesai',
            'is_active' => 'status aktif',
        ];
    }

    /** @return array<string, string> */
    protected function messages(): array
    {
        return [
            'year.regex' => 'Format tahun ajaran: YYYY/YYYY, contoh 2026/2027.',
            'end_date.after' => 'Tanggal selesai harus setelah tanggal mulai.',
        ];
    }
}
