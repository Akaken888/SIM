<?php

namespace App\Enums;

/**
 * User roles. The values are stored in the spatie "roles" table.
 */
enum Role: string
{
    case SuperAdmin = 'super-admin';
    case Principal = 'kepala-sekolah';
    case AdministrativeStaff = 'tata-usaha';
    case Teacher = 'guru';
    case HomeroomTeacher = 'wali-kelas';
    case Student = 'siswa';
    case Guardian = 'orang-tua';

    /**
     * Human readable (Indonesian) name shown in the UI.
     */
    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Principal => 'Kepala Sekolah',
            self::AdministrativeStaff => 'Tata Usaha',
            self::Teacher => 'Guru',
            self::HomeroomTeacher => 'Wali Kelas',
            self::Student => 'Siswa',
            self::Guardian => 'Orang Tua',
        };
    }

    /**
     * Whether an administrator may assign this role by hand.
     *
     * The homeroom teacher role is granted automatically when a teacher is
     * set as the homeroom teacher of a class.
     */
    public function isManuallyAssignable(): bool
    {
        return $this !== self::HomeroomTeacher;
    }

    /**
     * The permissions granted to this role (the RBAC matrix).
     *
     * @return list<Permission>
     */
    public function permissions(): array
    {
        return match ($this) {
            self::SuperAdmin => Permission::cases(),
            self::Principal => [
                Permission::DashboardView,
                Permission::AuditLogsView,
                Permission::MasterDataView,
                Permission::StudentsView,
                Permission::MutationsApprove,
                Permission::EmployeesView,
                Permission::SchedulesView,
                Permission::AttendanceRecap,
                Permission::GradesView,
                Permission::ReportCardsApprove,
                Permission::ReportCardsPrint,
                Permission::FinanceView,
                Permission::AnnouncementsCreate,
            ],
            self::AdministrativeStaff => [
                Permission::DashboardView,
                Permission::MasterDataView,
                Permission::MasterDataManage,
                Permission::StudentsView,
                Permission::StudentsManage,
                Permission::EmployeesView,
                Permission::EmployeesManage,
                Permission::SchedulesView,
                Permission::SchedulesManage,
                Permission::AttendanceRecap,
                Permission::TeacherAttendanceManage,
                Permission::ReportCardsPrint,
                Permission::FinanceView,
                Permission::FinanceManage,
                Permission::AnnouncementsCreate,
            ],
            self::Teacher => [
                Permission::DashboardView,
                Permission::StudentsView,
                Permission::SchedulesView,
                Permission::AttendanceRecord,
                Permission::TeachingJournalsManage,
                Permission::GradesInput,
                Permission::LmsManage,
                Permission::AnnouncementsCreate,
            ],
            self::HomeroomTeacher => [
                Permission::AttendanceRecap,
                Permission::GradesView,
                Permission::ReportCardsManage,
                Permission::ReportCardsPrint,
                Permission::FinanceView,
            ],
            self::Student => [
                Permission::DashboardView,
                Permission::StudentPortalAccess,
                Permission::SchedulesView,
                Permission::LmsSubmit,
            ],
            self::Guardian => [
                Permission::DashboardView,
                Permission::GuardianPortalAccess,
            ],
        };
    }

    /**
     * @return array<string, string> role value => label, for select inputs
     */
    public static function options(bool $manuallyAssignableOnly = false): array
    {
        $roles = array_filter(
            self::cases(),
            fn (self $role): bool => ! $manuallyAssignableOnly || $role->isManuallyAssignable(),
        );

        return collect($roles)
            ->mapWithKeys(fn (self $role): array => [$role->value => $role->label()])
            ->all();
    }
}
