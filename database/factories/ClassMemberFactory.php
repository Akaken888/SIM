<?php

namespace Database\Factories;

use App\Models\ClassMember;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClassMember>
 */
class ClassMemberFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_class_id' => SchoolClass::factory(),
            'student_id' => Student::factory(),
            'joined_at' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'left_at' => null,
            'status' => 'aktif',
        ];
    }
}
