<?php

namespace App\Livewire\Forms;

use App\Models\SubjectTeacher;
use Livewire\Attributes\Locked;
use Livewire\Form;

class SubjectTeacherForm extends Form
{
    #[Locked]
    public ?int $subjectTeacherId = null;

    public ?int $employee_id = null;

    public ?int $subject_id = null;

    public ?int $school_class_id = null;

    public ?int $academic_year_id = null;

    public ?int $semester_id = null;

    public function fillFrom(SubjectTeacher $subjectTeacher): void
    {
        $this->subjectTeacherId = $subjectTeacher->id;
        $this->employee_id = $subjectTeacher->employee_id;
        $this->subject_id = $subjectTeacher->subject_id;
        $this->school_class_id = $subjectTeacher->school_class_id;
        $this->academic_year_id = $subjectTeacher->academic_year_id;
        $this->semester_id = $subjectTeacher->semester_id;
    }

    /** @return array<string, mixed> */
    protected function rules(): array
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
        ];
    }

    /** @return array<string, string> */
    protected function validationAttributes(): array
    {
        return [
            'employee_id' => 'guru/pegawai',
            'subject_id' => 'mata pelajaran',
            'school_class_id' => 'rombel',
            'academic_year_id' => 'tahun ajaran',
            'semester_id' => 'semester',
        ];
    }
}
