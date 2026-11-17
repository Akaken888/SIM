<?php

namespace Database\Factories;

use App\Enums\SubjectCategory;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subject>
 */
class SubjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->regexify('[A-Z]{3}'),
            'name' => fake()->randomElement([
                'Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'Fisika',
                'Kimia', 'Biologi', 'Sejarah', 'Geografi', 'Ekonomi',
                'Sosiologi', 'PPKn', 'Seni Budaya', 'PJOK', 'Informatika',
                'Bahasa Jepang', 'Antropologi',
            ]),
            'short_name' => fake()->regexify('[A-Z]{3}'),
            'category' => fake()->randomElement(SubjectCategory::cases())->value,
        ];
    }
}
