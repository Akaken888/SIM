<?php

namespace App\Livewire\Forms;

use App\Enums\SubjectCategory;
use App\Models\Subject;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Form;

class SubjectForm extends Form
{
    #[Locked]
    public ?int $subjectId = null;

    public string $code = '';

    public string $name = '';

    public string $short_name = '';

    public string $category = '';

    public function fillFrom(Subject $subject): void
    {
        $this->subjectId = $subject->id;
        $this->code = $subject->code;
        $this->name = $subject->name;
        $this->short_name = (string) $subject->short_name;
        $this->category = $subject->category;
    }

    /** @return array<string, mixed> */
    protected function rules(): array
    {
        return [
            'code' => [
                'required', 'string', 'max:10',
                Rule::unique('subjects', 'code')->ignore($this->subjectId),
            ],
            'name' => ['required', 'string', 'max:100'],
            'short_name' => ['nullable', 'string', 'max:20'],
            'category' => ['required', 'string', Rule::in(array_keys(SubjectCategory::options()))],
        ];
    }

    /** @return array<string, string> */
    protected function validationAttributes(): array
    {
        return [
            'code' => 'kode mata pelajaran',
            'name' => 'nama mata pelajaran',
            'short_name' => 'nama singkat',
            'category' => 'kategori',
        ];
    }
}
