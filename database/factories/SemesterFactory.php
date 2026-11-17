<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Semester;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Semester>
 */
class SemesterFactory extends Factory
{
    public function definition(): array
    {
        $isOdd = fake()->boolean();

        return [
            'academic_year_id' => AcademicYear::factory(),
            'name' => $isOdd ? 'Ganjil' : 'Genap',
            'number' => $isOdd ? 1 : 2,
            'is_active' => false,
            'start_date' => $isOdd ? '2025-07-15' : '2026-01-10',
            'end_date' => $isOdd ? '2025-12-20' : '2026-06-15',
        ];
    }

    public function ganjil(): static
    {
        return $this->state(fn (array $attributes): array => [
            'name' => 'Ganjil',
            'number' => 1,
            'start_date' => '2025-07-15',
            'end_date' => '2025-12-20',
        ]);
    }

    public function genap(): static
    {
        return $this->state(fn (array $attributes): array => [
            'name' => 'Genap',
            'number' => 2,
            'start_date' => '2026-01-10',
            'end_date' => '2026-06-15',
        ]);
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => true,
        ]);
    }
}
