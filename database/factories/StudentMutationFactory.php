<?php

namespace Database\Factories;

use App\Enums\MutationType;
use App\Models\AcademicYear;
use App\Models\Student;
use App\Models\StudentMutation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentMutation>
 */
class StudentMutationFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement(MutationType::cases());

        return [
            'student_id' => Student::factory(),
            'type' => $type->value,
            'date' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'reason' => fake()->boolean(70) ? fake()->sentence() : null,
            'from_school' => $type === MutationType::In ? fake()->company().' School' : null,
            'to_school' => $type === MutationType::Out ? fake()->company().' School' : null,
            'academic_year_id' => AcademicYear::factory(),
            'approved_by' => null,
            'approved_at' => null,
        ];
    }
}
