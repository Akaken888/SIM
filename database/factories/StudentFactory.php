<?php

namespace Database\Factories;

use App\Enums\Gender;
use App\Enums\StudentStatus;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    public function definition(): array
    {
        $isMale = fake()->boolean();

        return [
            'user_id' => null,
            'nis' => (string) fake()->unique()->numberBetween(2026001, 2026999),
            'nisn' => fake()->boolean(80) ? (string) fake()->unique()->numerify('##########') : null,
            'full_name' => ($isMale ? fake()->firstNameMale() : fake()->firstNameFemale()).' '.fake()->lastName(),
            'gender' => $isMale ? Gender::Male->value : Gender::Female->value,
            'birth_place' => fake()->city(),
            'birth_date' => fake()->dateTimeBetween('-18 years', '-14 years')->format('Y-m-d'),
            'religion' => fake()->randomElement(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha']),
            'address' => fake()->address(),
            'phone' => fake()->boolean(40) ? fake()->numerify('08##########') : null,
            'photo_path' => null,
            'enrollment_date' => fake()->dateTimeBetween('-3 years', '-1 month')->format('Y-m-d'),
            'status' => StudentStatus::Active->value,
            'previous_school' => fake()->boolean(30) ? fake()->company().' School' : null,
        ];
    }
}
