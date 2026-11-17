<?php

namespace Database\Factories;

use App\Enums\RoomType;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement(RoomType::cases());

        return [
            'code' => fake()->unique()->regexify('R-[0-9]{3}'),
            'name' => $type === RoomType::Laboratory
                ? 'Lab '.fake()->randomElement(['Komputer', 'IPA', 'Bahasa'])
                : 'Ruang '.fake()->randomElement(['Kelas', 'Guru', 'Kepala Sekolah']).' '.fake()->numberBetween(1, 20),
            'capacity' => fake()->numberBetween(30, 40),
            'type' => $type->value,
        ];
    }
}
