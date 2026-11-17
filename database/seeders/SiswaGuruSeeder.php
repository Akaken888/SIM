<?php

namespace Database\Seeders;

use App\Enums\ClassMemberStatus;
use App\Enums\EmployeePosition;
use App\Enums\EmploymentStatus;
use App\Enums\Gender;
use App\Enums\GuardianRelationship;
use App\Enums\StudentStatus;
use App\Models\AcademicYear;
use App\Models\ClassMember;
use App\Models\Employee;
use App\Models\Guardian;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Student;
use App\Models\Subject;
use App\Models\SubjectTeacher;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Seeder;

/**
 * Seeds employees (teachers + staff), students with guardians, class members,
 * and subject-teacher assignments for the active academic year and semester.
 */
class SiswaGuruSeeder extends Seeder
{
    public function run(): void
    {
        $activeYear = AcademicYear::active()->first();
        $activeSemester = Semester::where('is_active', true)->first();
        $schoolClasses = SchoolClass::where('academic_year_id', $activeYear?->id)->get();
        $subjects = Subject::all();

        if ($activeYear === null || $schoolClasses->isEmpty() || $subjects->isEmpty()) {
            return;
        }

        $employees = $this->seedEmployees();
        $this->assignHomeroomTeachers($schoolClasses, $employees);
        $students = $this->seedStudents();
        $this->seedGuardians($students);
        $this->seedClassMembers($students, $schoolClasses);

        if ($activeSemester !== null) {
            $this->seedSubjectTeachers($employees, $subjects, $schoolClasses, $activeYear, $activeSemester);
        }
    }

    /**
     * @return Collection<int, Employee>
     */
    private function seedEmployees()
    {
        $teachers = [
            ['name' => 'Budi Santoso', 'suffix' => ', S.Pd.', 'gender' => Gender::Male, 'nip' => '198503152009011001', 'position' => EmployeePosition::Teacher, 'status' => EmploymentStatus::PNS],
            ['name' => 'Siti Aminah', 'suffix' => ', S.Pd.', 'gender' => Gender::Female, 'nip' => '198707202010012003', 'position' => EmployeePosition::Teacher, 'status' => EmploymentStatus::PNS],
            ['name' => 'Dewi Lestari', 'suffix' => ', S.Pd., M.Pd.', 'gender' => Gender::Female, 'nip' => '198203102008012004', 'position' => EmployeePosition::Teacher, 'status' => EmploymentStatus::PNS],
            ['name' => 'Rudi Hartono', 'suffix' => ', S.Pd.', 'gender' => Gender::Male, 'nip' => '199001152012011005', 'position' => EmployeePosition::Teacher, 'status' => EmploymentStatus::GTT],
            ['name' => 'Maya Sari', 'suffix' => ', S.Si.', 'gender' => Gender::Female, 'nip' => '199205102014012006', 'position' => EmployeePosition::Teacher, 'status' => EmploymentStatus::GTT],
            ['name' => 'Agus Wijaya', 'suffix' => ', S.Pd.', 'gender' => Gender::Male, 'nip' => '198801052011011007', 'position' => EmployeePosition::Teacher, 'status' => EmploymentStatus::PNS],
            ['name' => 'Rina Marlina', 'suffix' => ', S.Pd.', 'gender' => Gender::Female, 'nip' => '199008152013012008', 'position' => EmployeePosition::Teacher, 'status' => EmploymentStatus::GTT],
            ['name' => 'Hendra Gunawan', 'suffix' => ', S.Pd.', 'gender' => Gender::Male, 'nip' => '198602202009011009', 'position' => EmployeePosition::Teacher, 'status' => EmploymentStatus::PNS],
            ['name' => 'Fitri Handayani', 'suffix' => ', S.Pd., M.Pd.', 'gender' => Gender::Female, 'nip' => '198509152008012010', 'position' => EmployeePosition::Teacher, 'status' => EmploymentStatus::PNS],
            ['name' => 'Joko Susilo', 'suffix' => ', S.Pd.', 'gender' => Gender::Male, 'nip' => '199303102015011011', 'position' => EmployeePosition::Teacher, 'status' => EmploymentStatus::GTT],
            ['name' => 'Nurul Hidayah', 'suffix' => ', S.Pd.', 'gender' => Gender::Female, 'nip' => '199106202014012012', 'position' => EmployeePosition::Teacher, 'status' => EmploymentStatus::GTT],
            ['name' => 'Dian Permata', 'suffix' => ', S.Pd.', 'gender' => Gender::Female, 'nuptk' => '1234567890123456', 'position' => EmployeePosition::Teacher, 'status' => EmploymentStatus::Honorer],
            ['name' => 'Eko Prasetyo', 'suffix' => ', S.Kom.', 'gender' => Gender::Male, 'position' => EmployeePosition::Teacher, 'status' => EmploymentStatus::GTT],
            ['name' => 'Lia Anggraini', 'suffix' => ', S.Pd.', 'gender' => Gender::Female, 'position' => EmployeePosition::Teacher, 'status' => EmploymentStatus::Honorer],
        ];

        $staff = [
            ['name' => 'Rina Marlina', 'suffix' => '', 'gender' => Gender::Female, 'position' => EmployeePosition::Staff, 'status' => EmploymentStatus::Honorer],
            ['name' => 'Tono Subagio', 'suffix' => '', 'gender' => Gender::Male, 'position' => EmployeePosition::Staff, 'status' => EmploymentStatus::PTT],
        ];

        $collection = collect();

        foreach ([...$teachers, ...$staff] as $data) {
            $employee = Employee::firstOrCreate(
                ['full_name' => $data['name'].$data['suffix']],
                [
                    'user_id' => null,
                    'nip' => $data['nip'] ?? null,
                    'nuptk' => $data['nuptk'] ?? null,
                    'gender' => $data['gender']->value,
                    'birth_place' => 'Bandung',
                    'birth_date' => '1990-01-01',
                    'religion' => 'Islam',
                    'address' => 'Jl. Contoh No. 1, Bandung',
                    'phone' => '08'.fake()->numerify('##########'),
                    'email' => null,
                    'position' => $data['position']->value,
                    'employment_status' => $data['status']->value,
                    'join_date' => '2020-07-01',
                    'end_date' => null,
                    'photo_path' => null,
                ]
            );

            $collection->push($employee);
        }

        return $collection;
    }

    private function assignHomeroomTeachers($schoolClasses, $employees): void
    {
        $teachers = $employees->where(fn (Employee $e): bool => $employees->where('position', EmployeePosition::Teacher->value)->contains($e));

        $teacherPool = $teachers->values();
        $index = 0;

        foreach ($schoolClasses as $class) {
            $teacher = $teacherPool->get($index % $teacherPool->count());
            $class->update(['homeroom_employee_id' => $teacher->id]);
            $index++;
        }
    }

    /**
     * @return Collection<int, Student>
     */
    private function seedStudents()
    {
        $firstNamesMale = ['Andi', 'Bima', 'Candra', 'Dimas', 'Eka', 'Fajar', 'Gilang', 'Hafiz', 'Iqbal', 'Joko', 'Krisna', 'Lukman', 'Mahendra', 'Nanda', 'Oscar', 'Pandu', 'Rangga', 'Surya', 'Teguh', 'Umam', 'Vino', 'Yoga', 'Zaki', 'Bagus', 'Cakra'];
        $firstNamesFemale = ['Ayu', 'Bella', 'Citra', 'Dinda', 'Elsa', 'Fani', 'Gita', 'Hana', 'Indah', 'Jihan', 'Kirana', 'Laras', 'Mawar', 'Nadia', 'Olivia', 'Putri', 'Rahma', 'Salsa', 'Tania', 'Ulya', 'Vania', 'Winda', 'Yuni', 'Zahra', 'Bunga'];
        $lastNames = ['Pratama', 'Wijaya', 'Saputra', 'Hidayat', 'Nugroho', 'Kusuma', 'Halim', 'Anggara', 'Santoso', 'Wibowo', 'Permana', 'Maulana', 'Setiawan', 'Hartono', 'Gunadi', 'Pradana', 'Ramadhan', 'Firmansyah', 'Anugerah', 'Hidayatullah'];
        $religions = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha'];

        $students = collect();
        $nisCounter = 2026001;

        for ($i = 0; $i < 30; $i++) {
            $isMale = fake()->boolean();
            $name = ($isMale ? fake()->randomElement($firstNamesMale) : fake()->randomElement($firstNamesFemale)).' '.fake()->randomElement($lastNames);

            $student = Student::firstOrCreate(
                ['nis' => (string) $nisCounter],
                [
                    'user_id' => null,
                    'nisn' => fake()->boolean(80) ? (string) fake()->numerify('##########') : null,
                    'full_name' => $name,
                    'gender' => $isMale ? Gender::Male->value : Gender::Female->value,
                    'birth_place' => fake()->randomElement(['Bandung', 'Jakarta', 'Surabaya', 'Medan', 'Semarang']),
                    'birth_date' => fake()->dateTimeBetween('-18 years', '-15 years')->format('Y-m-d'),
                    'religion' => fake()->randomElement($religions),
                    'address' => fake()->streetAddress().', Bandung',
                    'phone' => fake()->boolean(40) ? '08'.fake()->numerify('##########') : null,
                    'photo_path' => null,
                    'enrollment_date' => '2026-07-15',
                    'status' => StudentStatus::Active->value,
                    'previous_school' => fake()->boolean(30) ? 'SMP Negeri '.fake()->numberBetween(1, 20) : null,
                ]
            );

            $students->push($student);
            $nisCounter++;
        }

        return $students;
    }

    private function seedGuardians($students): void
    {
        $fatherLastNames = ['Pratama', 'Wijaya', 'Saputra', 'Hidayat', 'Nugroho', 'Kusuma', 'Halim', 'Anggara', 'Santoso', 'Wibowo'];
        $motherLastNames = ['Wati', 'Sari', 'Lestari', 'Rahayu', 'Anggraini', 'Permatasari', 'Kusumawardani', 'Wulandari'];
        $occupations = ['Wiraswasta', 'PNS', 'Swasta', 'Petani', 'Pedagang', 'Guru', 'Ibu Rumah Tangga', 'Karyawan'];

        foreach ($students as $student) {
            $fatherName = fake()->firstNameMale().' '.fake()->randomElement($fatherLastNames);
            $motherName = fake()->firstNameFemale().' '.fake()->randomElement($motherLastNames);
            $address = fake()->streetAddress().', Bandung';

            Guardian::firstOrCreate(
                ['student_id' => $student->id, 'relationship' => GuardianRelationship::Father->value],
                [
                    'user_id' => null,
                    'name' => $fatherName,
                    'phone' => '08'.fake()->numerify('##########'),
                    'email' => null,
                    'address' => $address,
                    'occupation' => fake()->randomElement($occupations),
                ]
            );

            Guardian::firstOrCreate(
                ['student_id' => $student->id, 'relationship' => GuardianRelationship::Mother->value],
                [
                    'user_id' => null,
                    'name' => $motherName,
                    'phone' => '08'.fake()->numerify('##########'),
                    'email' => null,
                    'address' => $address,
                    'occupation' => fake()->randomElement($occupations),
                ]
            );
        }
    }

    private function seedClassMembers($students, $schoolClasses): void
    {
        $studentsPerClass = (int) ceil($students->count() / $schoolClasses->count());
        $studentIndex = 0;

        foreach ($schoolClasses as $class) {
            for ($i = 0; $i < $studentsPerClass && $studentIndex < $students->count(); $i++) {
                $student = $students->get($studentIndex);

                ClassMember::firstOrCreate(
                    ['school_class_id' => $class->id, 'student_id' => $student->id],
                    [
                        'joined_at' => '2026-07-15',
                        'left_at' => null,
                        'status' => ClassMemberStatus::Active->value,
                    ]
                );

                $studentIndex++;
            }
        }
    }

    private function seedSubjectTeachers($employees, $subjects, $schoolClasses, $activeYear, $activeSemester): void
    {
        $teachers = $employees->filter(fn (Employee $e): bool => $e->position === EmployeePosition::Teacher->value)->values();
        $subjectPool = $subjects->values();

        foreach ($schoolClasses as $class) {
            foreach ($subjectPool as $subjectIndex => $subject) {
                $teacher = $teachers->get(($subjectIndex + $class->id) % $teachers->count());

                SubjectTeacher::firstOrCreate(
                    [
                        'employee_id' => $teacher->id,
                        'subject_id' => $subject->id,
                        'school_class_id' => $class->id,
                        'academic_year_id' => $activeYear->id,
                        'semester_id' => $activeSemester->id,
                    ],
                    []
                );
            }
        }
    }
}
