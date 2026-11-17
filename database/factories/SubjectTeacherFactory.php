<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Employee;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Subject;
use App\Models\SubjectTeacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SubjectTeacher>
 */
class SubjectTeacherFactory extends Factory
{
    public function definition(): array
    {
        return [
            'employee_id' => Employee::factory(),
            'subject_id' => Subject::factory(),
            'school_class_id' => SchoolClass::factory(),
            'academic_year_id' => AcademicYear::factory(),
            'semester_id' => Semester::factory(),
        ];
    }
}
