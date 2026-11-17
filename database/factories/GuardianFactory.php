<?php

namespace Database\Factories;

use App\Enums\GuardianRelationship;
use App\Models\Guardian;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Guardian>
 */
class GuardianFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'user_id' => null,
            'name' => fake()->name(),
            'relationship' => fake()->randomElement(GuardianRelationship::cases())->value,
            'phone' => fake()->numerify('08##########'),
            'email' => fake()->boolean(20) ? fake()->safeEmail() : null,
            'address' => fake()->address(),
            'occupation' => fake()->randomElement(['Wiraswasta', 'PNS', 'Swasta', 'Petani', 'Nelayan', 'Guru', 'Ibu Rumah Tangga']),
        ];
    }

    public function father(): static
    {
        return $this->state(fn (array $attributes): array => [
            'relationship' => GuardianRelationship::Father->value,
            'name' => fake()->firstNameMale().' '.fake()->lastName(),
        ]);
    }

    public function mother(): static
    {
        return $this->state(fn (array $attributes): array => [
            'relationship' => GuardianRelationship::Mother->value,
            'name' => fake()->firstNameFemale().' '.fake()->lastName(),
        ]);
    }
}
