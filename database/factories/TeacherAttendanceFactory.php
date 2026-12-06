<?php

namespace Database\Factories;

use App\Enums\TeacherAttendanceStatus;
use App\Models\Employee;
use App\Models\Semester;
use App\Models\TeacherAttendance;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeacherAttendance>
 */
class TeacherAttendanceFactory extends Factory
{
    protected $model = TeacherAttendance::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $employee = Employee::query()->inRandomOrder()->first() ?? Employee::factory()->create();
        $semester = Semester::where('is_active', true)->first() ?? Semester::factory()->create();

        return [
            'employee_id' => $employee->id,
            'semester_id' => $semester->id,
            'date' => $this->faker->dateTimeBetween('first day of this month', 'now')->format('Y-m-d'),
            'status' => TeacherAttendanceStatus::Present,
            'notes' => null,
            'recorded_by' => User::query()->where('username', 'superadmin')->value('id') ?? User::factory()->create()->id,
        ];
    }

    /** Absen guru dengan status spesifik. */
    public function status(TeacherAttendanceStatus $status): static
    {
        return $this->state(fn (): array => ['status' => $status]);
    }
}
