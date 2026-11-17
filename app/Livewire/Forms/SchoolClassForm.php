<?php

namespace App\Livewire\Forms;

use App\Models\SchoolClass;
use Livewire\Attributes\Locked;
use Livewire\Form;

class SchoolClassForm extends Form
{
    #[Locked]
    public ?int $schoolClassId = null;

    public ?int $academic_year_id = null;

    public ?int $grade_level = null;

    public string $parallel = '';

    public ?int $room_id = null;

    public bool $is_active = true;

    public function fillFrom(SchoolClass $schoolClass): void
    {
        $this->schoolClassId = $schoolClass->id;
        $this->academic_year_id = $schoolClass->academic_year_id;
        $this->grade_level = $schoolClass->grade_level;
        $this->parallel = $schoolClass->parallel;
        $this->room_id = $schoolClass->room_id;
        $this->is_active = $schoolClass->is_active;
    }

    /** @return array<string, mixed> */
    protected function rules(): array
    {
        return [
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'grade_level' => ['required', 'integer', 'in:10,11,12'],
            'parallel' => ['required', 'string', 'max:5', 'regex:/^[A-Z]$/'],
            'room_id' => ['nullable', 'exists:rooms,id'],
            'is_active' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    protected function validationAttributes(): array
    {
        return [
            'academic_year_id' => 'tahun ajaran',
            'grade_level' => 'tingkat kelas',
            'parallel' => 'paralel',
            'room_id' => 'ruangan',
            'is_active' => 'status aktif',
        ];
    }

    /** @return array<string, string> */
    protected function messages(): array
    {
        return [
            'parallel.regex' => 'Paralel harus satu huruf kapital (A-Z).',
        ];
    }
}
