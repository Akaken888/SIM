<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Employee;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Subject;
use App\Models\TimeSlot;
use Illuminate\Database\Seeder;

/**
 * Seeds 10 jam pelajaran standar SMA (07:00–14:30) lalu membuat
 * jadwal contoh untuk seluruh rombel aktif.
 */
class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedTimeSlots();
        $this->seedSchedules();
    }

    private function seedTimeSlots(): void
    {
        $slots = [
            [1, '07:00', '07:45', false],
            [2, '07:45', '08:30', false],
            [3, '08:30', '09:15', false],
            [4, '09:15', '10:00', false],
            [5, '10:00', '10:15', true],  // Istirahat
            [6, '10:15', '11:00', false],
            [7, '11:00', '11:45', false],
            [8, '11:45', '12:30', false],
            [9, '12:30', '13:00', true],  // Istirahat
            [10, '13:00', '13:45', false],
        ];

        foreach ($slots as [$num, $start, $end, $isBreak]) {
            TimeSlot::firstOrCreate(
                ['slot_number' => $num],
                ['start_time' => $start, 'end_time' => $end, 'is_break' => $isBreak],
            );
        }
    }

    private function seedSchedules(): void
    {
        $activeYear = AcademicYear::active()->first();
        $activeSemester = Semester::where('is_active', true)->first();

        if (! $activeYear || ! $activeSemester) {
            return;
        }

        $classes = SchoolClass::where('academic_year_id', $activeYear->id)->where('is_active', true)->get();
        $subjects = Subject::where('category', 'wajib')->get();
        $teachers = Employee::where('position', 'guru')->get();
        $slots = TimeSlot::where('is_break', false)->orderBy('slot_number')->get();

        if ($teachers->isEmpty() || $slots->isEmpty() || $subjects->isEmpty()) {
            return;
        }

        // Track assigned slots per teacher and room for conflict detection.
        $teacherSlots = [];
        $classSlots = [];

        foreach ($classes as $class) {
            $days = [1, 2, 3, 4, 5]; // Senin–Jumat
            $subjectIndex = 0;
            $teacherIndex = ($class->id - 1) % $teachers->count();

            foreach ($days as $day) {
                // 2 jam pelajaran per hari per kelas
                $slotsForDay = $slots->take(8)->skip(($day - 1) % 2 * 2)->take(2);

                foreach ($slotsForDay as $slot) {
                    if ($subjectIndex >= $subjects->count()) {
                        $subjectIndex = 0;
                    }

                    $subject = $subjects->get($subjectIndex);
                    $teacher = $teachers->get($teacherIndex % $teachers->count());

                    $classSlotKey = "{$class->id}-{$day}-{$slot->id}";
                    $teacherSlotKey = "{$teacher->id}-{$day}-{$slot->id}";

                    // Skip if conflict would occur.
                    if (isset($classSlots[$classSlotKey]) || isset($teacherSlots[$teacherSlotKey])) {
                        $teacherIndex++;
                        $teacher = $teachers->get($teacherIndex % $teachers->count());
                        $teacherSlotKey = "{$teacher->id}-{$day}-{$slot->id}";

                        if (isset($teacherSlots[$teacherSlotKey])) {
                            $subjectIndex++;

                            continue;
                        }
                    }

                    Schedule::firstOrCreate(
                        [
                            'school_class_id' => $class->id,
                            'day_of_week' => $day,
                            'time_slot_id' => $slot->id,
                            'semester_id' => $activeSemester->id,
                        ],
                        [
                            'academic_year_id' => $activeYear->id,
                            'subject_id' => $subject->id,
                            'employee_id' => $teacher->id,
                            'room_id' => $class->room_id,
                        ],
                    );

                    $classSlots[$classSlotKey] = true;
                    $teacherSlots[$teacherSlotKey] = true;

                    $subjectIndex++;
                    $teacherIndex++;
                }
            }
        }
    }
}
