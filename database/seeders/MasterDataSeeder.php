<?php

namespace Database\Seeders;

use App\Enums\RoomType;
use App\Enums\SubjectCategory;
use App\Models\AcademicYear;
use App\Models\Room;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Subject;
use Illuminate\Database\Seeder;

/**
 * Seeds realistic master data for a fictional SMA: one active academic year
 * with two semesters, several rooms, the standard K13 subjects, and a
 * full set of rombongan belajar (one per parallel × grade level).
 */
class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAcademicYears();
        $this->seedRooms();
        $this->seedSubjects();
        $this->seedSchoolClasses();
    }

    private function seedAcademicYears(): void
    {
        // Current active year.
        $active = AcademicYear::firstOrCreate(
            ['year' => '2026/2027'],
            [
                'is_active' => true,
                'start_date' => '2026-07-15',
                'end_date' => '2027-06-15',
            ],
        );

        Semester::firstOrCreate(
            ['academic_year_id' => $active->id, 'number' => 1],
            [
                'name' => 'Ganjil',
                'is_active' => true,
                'start_date' => '2026-07-15',
                'end_date' => '2026-12-20',
            ],
        );

        Semester::firstOrCreate(
            ['academic_year_id' => $active->id, 'number' => 2],
            [
                'name' => 'Genap',
                'is_active' => false,
                'start_date' => '2027-01-10',
                'end_date' => '2027-06-15',
            ],
        );

        // Previous year (inactive) for history.
        $previous = AcademicYear::firstOrCreate(
            ['year' => '2025/2026'],
            [
                'is_active' => false,
                'start_date' => '2025-07-15',
                'end_date' => '2026-06-15',
            ],
        );

        Semester::firstOrCreate(
            ['academic_year_id' => $previous->id, 'number' => 1],
            [
                'name' => 'Ganjil',
                'is_active' => false,
                'start_date' => '2025-07-15',
                'end_date' => '2025-12-20',
            ],
        );

        Semester::firstOrCreate(
            ['academic_year_id' => $previous->id, 'number' => 2],
            [
                'name' => 'Genap',
                'is_active' => false,
                'start_date' => '2026-01-10',
                'end_date' => '2026-06-15',
            ],
        );
    }

    private function seedRooms(): void
    {
        $rooms = [
            ['code' => 'R-101', 'name' => 'Ruang Kelas X', 'capacity' => 36, 'type' => RoomType::Classroom->value],
            ['code' => 'R-102', 'name' => 'Ruang Kelas XI', 'capacity' => 36, 'type' => RoomType::Classroom->value],
            ['code' => 'R-103', 'name' => 'Ruang Kelas XII', 'capacity' => 36, 'type' => RoomType::Classroom->value],
            ['code' => 'R-104', 'name' => 'Ruang Kelas X-II', 'capacity' => 36, 'type' => RoomType::Classroom->value],
            ['code' => 'R-105', 'name' => 'Ruang Kelas XI-II', 'capacity' => 36, 'type' => RoomType::Classroom->value],
            ['code' => 'R-106', 'name' => 'Ruang Kelas XII-II', 'capacity' => 36, 'type' => RoomType::Classroom->value],
            ['code' => 'LAB-01', 'name' => 'Lab Komputer', 'capacity' => 36, 'type' => RoomType::Laboratory->value],
            ['code' => 'LAB-02', 'name' => 'Lab IPA', 'capacity' => 36, 'type' => RoomType::Laboratory->value],
            ['code' => 'LAB-03', 'name' => 'Lab Bahasa', 'capacity' => 30, 'type' => RoomType::Laboratory->value],
            ['code' => 'AULA-01', 'name' => 'Aula Serbaguna', 'capacity' => 200, 'type' => RoomType::Hall->value],
        ];

        foreach ($rooms as $room) {
            Room::firstOrCreate(['code' => $room['code']], $room);
        }
    }

    private function seedSubjects(): void
    {
        $subjects = [
            ['code' => 'MAT', 'name' => 'Matematika', 'short_name' => 'MTK', 'category' => SubjectCategory::Mandatory->value],
            ['code' => 'BIN', 'name' => 'Bahasa Indonesia', 'short_name' => 'BID', 'category' => SubjectCategory::Mandatory->value],
            ['code' => 'BIG', 'name' => 'Bahasa Inggris', 'short_name' => 'BING', 'category' => SubjectCategory::Mandatory->value],
            ['code' => 'FIS', 'name' => 'Fisika', 'short_name' => 'FIS', 'category' => SubjectCategory::Mandatory->value],
            ['code' => 'KIM', 'name' => 'Kimia', 'short_name' => 'KIM', 'category' => SubjectCategory::Mandatory->value],
            ['code' => 'BIO', 'name' => 'Biologi', 'short_name' => 'BIO', 'category' => SubjectCategory::Mandatory->value],
            ['code' => 'SEJ', 'name' => 'Sejarah', 'short_name' => 'SEJ', 'category' => SubjectCategory::Mandatory->value],
            ['code' => 'GEO', 'name' => 'Geografi', 'short_name' => 'GEO', 'category' => SubjectCategory::Mandatory->value],
            ['code' => 'EKO', 'name' => 'Ekonomi', 'short_name' => 'EKO', 'category' => SubjectCategory::Mandatory->value],
            ['code' => 'SOS', 'name' => 'Sosiologi', 'short_name' => 'SOS', 'category' => SubjectCategory::Mandatory->value],
            ['code' => 'PKN', 'name' => 'PPKn', 'short_name' => 'PKN', 'category' => SubjectCategory::Mandatory->value],
            ['code' => 'PJO', 'name' => 'PJOK', 'short_name' => 'PJO', 'category' => SubjectCategory::Mandatory->value],
            ['code' => 'SEB', 'name' => 'Seni Budaya', 'short_name' => 'SNB', 'category' => SubjectCategory::Mandatory->value],
            ['code' => 'TIK', 'name' => 'Informatika', 'short_name' => 'TIK', 'category' => SubjectCategory::Mandatory->value],
            ['code' => 'BJP', 'name' => 'Bahasa Jepang', 'short_name' => 'BJP', 'category' => SubjectCategory::Optional->value],
            ['code' => 'ANT', 'name' => 'Antropologi', 'short_name' => 'ANT', 'category' => SubjectCategory::Optional->value],
        ];

        foreach ($subjects as $subject) {
            Subject::firstOrCreate(['code' => $subject['code']], $subject);
        }
    }

    private function seedSchoolClasses(): void
    {
        $activeYear = AcademicYear::active()->first();

        if ($activeYear === null) {
            return;
        }

        $rooms = Room::where('type', RoomType::Classroom->value)->get();

        $classMap = [
            10 => ['A', 'B', 'C', 'D'],
            11 => ['A', 'B', 'C'],
            12 => ['A', 'B', 'C'],
        ];

        $roomIndex = 0;

        foreach ($classMap as $level => $parallels) {
            foreach ($parallels as $parallel) {
                SchoolClass::firstOrCreate(
                    [
                        'academic_year_id' => $activeYear->id,
                        'grade_level' => $level,
                        'parallel' => $parallel,
                    ],
                    [
                        'name' => SchoolClass::buildName($level, $parallel),
                        'room_id' => $rooms->count() > $roomIndex ? $rooms[$roomIndex]->id : null,
                        'homeroom_employee_id' => null,
                        'is_active' => true,
                    ],
                );

                $roomIndex++;
            }
        }
    }
}
