<?php

namespace App\Livewire\Forms;

use App\Models\Semester;
use Livewire\Attributes\Locked;
use Livewire\Form;

class SemesterForm extends Form
{
    #[Locked]
    public ?int $semesterId = null;

    public ?int $academic_year_id = null;

    public string $name = '';

    public ?int $number = null;

    public string $start_date = '';

    public string $end_date = '';

    public bool $is_active = false;

    public function fillFrom(Semester $semester): void
    {
        $this->semesterId = $semester->id;
        $this->academic_year_id = $semester->academic_year_id;
        $this->name = $semester->name;
        $this->number = $semester->number;
        $this->start_date = $semester->start_date->format('Y-m-d');
        $this->end_date = $semester->end_date->format('Y-m-d');
        $this->is_active = $semester->is_active;
    }

    /** @return array<string, mixed> */
    protected function rules(): array
    {
        return [
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'name' => ['required', 'string', 'max:10', 'in:Ganjil,Genap'],
            'number' => ['required', 'integer', 'in:1,2'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'is_active' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    protected function validationAttributes(): array
    {
        return [
            'academic_year_id' => 'tahun ajaran',
            'name' => 'nama semester',
            'number' => 'nomor semester',
            'start_date' => 'tanggal mulai',
            'end_date' => 'tanggal selesai',
            'is_active' => 'status aktif',
        ];
    }

    /** @return array<string, string> */
    protected function messages(): array
    {
        return [
            'name.in' => 'Nama semester harus Ganjil atau Genap.',
            'number.in' => 'Nomor semester harus 1 (Ganjil) atau 2 (Genap).',
            'end_date.after' => 'Tanggal selesai harus setelah tanggal mulai.',
        ];
    }
}
