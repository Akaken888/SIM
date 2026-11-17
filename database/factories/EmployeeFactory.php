<?php

namespace Database\Factories;

use App\Enums\EmployeePosition;
use App\Enums\EmploymentStatus;
use App\Enums\Gender;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        $isMale = fake()->boolean();
        $isTeacher = fake()->boolean(80);

        return [
            'user_id' => null,
            'nip' => $isTeacher && fake()->boolean(70) ? fake()->numerify('##################') : null,
            'nuptk' => $isTeacher && fake()->boolean(50) ? fake()->numerify('################') : null,
            'full_name' => ($isMale ? fake()->firstNameMale() : fake()->firstNameFemale()).' '.fake()->lastName().fake()->randomElement([', S.Pd.', ', M.Pd.', ', S.Pd., M.Pd.']),
            'gender' => $isMale ? Gender::Male->value : Gender::Female->value,
            'birth_place' => fake()->city(),
            'birth_date' => fake()->dateTimeBetween('-55 years', '-25 years')->format('Y-m-d'),
            'religion' => fake()->randomElement(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha']),
            'address' => fake()->address(),
            'phone' => fake()->numerify('08##########'),
            'email' => fake()->boolean(30) ? fake()->safeEmail() : null,
            'position' => $isTeacher ? EmployeePosition::Teacher->value : EmployeePosition::Staff->value,
            'employment_status' => fake()->randomElement(EmploymentStatus::cases())->value,
            'join_date' => fake()->dateTimeBetween('-20 years', '-1 year')->format('Y-m-d'),
            'end_date' => null,
            'photo_path' => null,
        ];
    }

    public function teacher(): static
    {
        return $this->state(fn (array $attributes): array => [
            'position' => EmployeePosition::Teacher->value,
        ]);
    }

    public function staff(): static
    {
        return $this->state(fn (array $attributes): array => [
            'position' => EmployeePosition::Staff->value,
            'nip' => null,
            'nuptk' => null,
        ]);
    }
}
