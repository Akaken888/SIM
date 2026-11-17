<?php

namespace App\Support;

use App\Enums\Permission;
use App\Models\User;

/**
 * Sidebar menu. Each item is only shown when the user holds its permission.
 * New modules register their menu items here.
 */
final class Navigation
{
    /**
     * @return list<array{title: string, items: list<array{label: string, route: string, icon: string, active: string}>}>
     */
    public static function for(User $user): array
    {
        $sections = [
            [
                'title' => 'Utama',
                'items' => [
                    ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'home', 'active' => 'dashboard', 'permission' => Permission::DashboardView],
                ],
            ],
            [
                'title' => 'Data Master',
                'items' => [
                    ['label' => 'Tahun Ajaran', 'route' => 'academic-years.index', 'icon' => 'calendar', 'active' => 'academic-years.*', 'permission' => Permission::MasterDataView],
                    ['label' => 'Semester', 'route' => 'semesters.index', 'icon' => 'clock', 'active' => 'semesters.*', 'permission' => Permission::MasterDataView],
                    ['label' => 'Ruangan', 'route' => 'rooms.index', 'icon' => 'building', 'active' => 'rooms.*', 'permission' => Permission::MasterDataView],
                    ['label' => 'Mata Pelajaran', 'route' => 'subjects.index', 'icon' => 'book-open', 'active' => 'subjects.*', 'permission' => Permission::MasterDataView],
                    ['label' => 'Rombongan Belajar', 'route' => 'school-classes.index', 'icon' => 'academic-cap', 'active' => 'school-classes.*', 'permission' => Permission::MasterDataView],
                ],
            ],
            [
                'title' => 'Kepegawaian & Siswa',
                'items' => [
                    ['label' => 'Guru & Pegawai', 'route' => 'employees.index', 'icon' => 'identification', 'active' => 'employees.*', 'permission' => Permission::EmployeesView],
                    ['label' => 'Data Siswa', 'route' => 'students.index', 'icon' => 'student', 'active' => 'students.*', 'permission' => Permission::StudentsView],
                ],
            ],
            [
                'title' => 'Absensi',
                'items' => [
                    ['label' => 'Input Absensi Siswa', 'route' => 'attendance.student.input', 'icon' => 'check-circle', 'active' => 'attendance.student.input', 'permission' => Permission::AttendanceRecord],
                    ['label' => 'Input Absensi Guru', 'route' => 'attendance.teacher.input', 'icon' => 'users', 'active' => 'attendance.teacher.input', 'permission' => Permission::TeacherAttendanceManage],
                    ['label' => 'Rekap Absensi Siswa', 'route' => 'attendance.student.recap', 'icon' => 'clipboard', 'active' => 'attendance.student.recap', 'permission' => Permission::AttendanceRecap],
                ],
            ],
            [
                'title' => 'Penilaian',
                'items' => [
                    ['label' => 'Input Nilai', 'route' => 'grades.input', 'icon' => 'pencil', 'active' => 'grades.input', 'permission' => Permission::GradesInput],
                    ['label' => 'Rapor Siswa', 'route' => 'grades.report-card.index', 'icon' => 'printer', 'active' => 'grades.report-card.*', 'permission' => Permission::ReportCardsManage],
                ],
            ],
            [
                'title' => 'Keuangan',
                'items' => [
                    ['label' => 'Jenis Tagihan', 'route' => 'finance.fee-types.index', 'icon' => 'building', 'active' => 'finance.fee-types.*', 'permission' => Permission::FinanceView],
                    ['label' => 'Tagihan & Pembayaran', 'route' => 'finance.bills.index', 'icon' => 'money', 'active' => 'finance.bills.*', 'permission' => Permission::FinanceView],
                ],
            ],
            [
                'title' => 'Jadwal',
                'items' => [
                    ['label' => 'Jadwal Pelajaran', 'route' => 'schedules.index', 'icon' => 'calendar', 'active' => 'schedules.*', 'permission' => Permission::SchedulesView],
                ],
            ],
            [
                'title' => 'Kegiatan',
                'items' => [
                    ['label' => 'Materi & Tugas', 'route' => 'lms.index', 'icon' => 'book-open', 'active' => 'lms.*', 'permission' => Permission::DashboardView],
                    ['label' => 'Pengumuman', 'route' => 'announcements.index', 'icon' => 'clipboard', 'active' => 'announcements.*', 'permission' => Permission::DashboardView],
                ],
            ],
            [
                'title' => 'Sistem',
                'items' => [
                    ['label' => 'Pengguna', 'route' => 'users.index', 'icon' => 'users', 'active' => 'users.*', 'permission' => Permission::UsersManage],
                    ['label' => 'Import Data', 'route' => 'imports.index', 'icon' => 'building', 'active' => 'imports.*', 'permission' => Permission::StudentsManage],
                    ['label' => 'Pengaturan Sekolah', 'route' => 'settings.school', 'icon' => 'building', 'active' => 'settings.*', 'permission' => Permission::SettingsManage],
                    ['label' => 'Log Audit', 'route' => 'audit-logs.index', 'icon' => 'clipboard', 'active' => 'audit-logs.*', 'permission' => Permission::AuditLogsView],
                ],
            ],
        ];

        $visibleSections = [];

        foreach ($sections as $section) {
            $items = array_values(array_filter(
                $section['items'],
                fn (array $item): bool => $user->can($item['permission']->value),
            ));

            if ($items !== []) {
                $visibleSections[] = [
                    'title' => $section['title'],
                    'items' => array_map(fn (array $item): array => array_diff_key($item, ['permission' => true]), $items),
                ];
            }
        }

        return $visibleSections;
    }
}
