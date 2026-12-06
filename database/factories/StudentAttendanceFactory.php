<?php

namespace Database\Factories;

use App\Enums\AttendanceStatus;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentAttendance>
 */
class StudentAttendanceFactory extends Factory
{
    protected $model = StudentAttendance::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $student = Student::query()->inRandomOrder()->first() ?? Student::factory()->create();
        $class = SchoolClass::query()->inRandomOrder()->first() ?? SchoolClass::factory()->create();
        $semester = Semester::where('is_active', true)->first() ?? Semester::factory()->create();

        return [
            'student_id' => $student->id,
            'school_class_id' => $class->id,
            'semester_id' => $semester->id,
            'date' => $this->faker->dateTimeBetween('first day of this month', 'now')->format('Y-m-d'),
            'status' => $this->faker->randomElement([
                AttendanceStatus::Present,
                AttendanceStatus::Present,
                AttendanceStatus::Present,
                AttendanceStatus::Present,
                AttendanceStatus::Sick,
                AttendanceStatus::Permission,
                AttendanceStatus::Absent,
            ]),
            'notes' => null,
            'recorded_by' => User::query()->where('username', 'superadmin')->value('id') ?? User::factory()->create()->id,
        ];
    }

    /** Absen dengan status spesifik. */
    public function status(AttendanceStatus $status): static
    {
        return $this->state(fn (): array => ['status' => $status]);
    }
}
