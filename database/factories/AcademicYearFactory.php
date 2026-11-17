<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AcademicYear>
 */
class AcademicYearFactory extends Factory
{
    public function definition(): array
    {
        $start = fake()->numberBetween(2024, 2028);

        return [
            'year' => "{$start}/".($start + 1),
            'is_active' => false,
            'start_date' => "{$start}-07-01",
            'end_date' => ($start + 1).'-06-30',
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => true,
        ]);
    }
}
