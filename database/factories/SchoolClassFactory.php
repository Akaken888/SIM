<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\SchoolClass;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SchoolClass>
 */
class SchoolClassFactory extends Factory
{
    public function definition(): array
    {
        $level = fake()->randomElement([10, 11, 12]);
        $parallel = fake()->randomElement(['A', 'B', 'C', 'D', 'E', 'F']);

        return [
            'academic_year_id' => AcademicYear::factory(),
            'grade_level' => $level,
            'parallel' => $parallel,
            'name' => SchoolClass::buildName($level, $parallel),
            'homeroom_employee_id' => null,
            'room_id' => null,
            'is_active' => true,
        ];
    }
}
