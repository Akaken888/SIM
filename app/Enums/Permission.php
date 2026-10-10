<?php

namespace App\Enums;

/**
 * Every permission in the system. Naming: "<module>.<action>".
 *
 * Row-level restrictions (a teacher only sees their own classes, a parent
 * only sees their own children) are enforced separately by policies.
 */
enum Permission: string
{
    case DashboardView = 'dashboard.view';

    case UsersManage = 'users.manage';
    case SettingsManage = 'settings.manage';
    case AuditLogsView = 'audit-logs.view';

    case MasterDataView = 'master-data.view';
    case MasterDataManage = 'master-data.manage';

    case StudentsView = 'students.view';
    case StudentsManage = 'students.manage';
    case MutationsApprove = 'mutations.approve';

    case EmployeesView = 'employees.view';
    case EmployeesManage = 'employees.manage';

    case SchedulesView = 'schedules.view';
    case SchedulesManage = 'schedules.manage';

    case AttendanceRecord = 'attendance.record';
    case AttendanceRecap = 'attendance.recap';
    case TeacherAttendanceManage = 'teacher-attendance.manage';
    case TeachingJournalsManage = 'teaching-journals.manage';

    case GradesInput = 'grades.input';
    case GradesView = 'grades.view';
    case ReportCardsManage = 'report-cards.manage';
    case ReportCardsApprove = 'report-cards.approve';
    case ReportCardsPrint = 'report-cards.print';

    case LmsManage = 'lms.manage';
    case LmsSubmit = 'lms.submit';

    case FinanceView = 'finance.view';
    case FinanceManage = 'finance.manage';

    case AnnouncementsCreate = 'announcements.create';

    case StudentPortalAccess = 'student-portal.access';
    case GuardianPortalAccess = 'guardian-portal.access';
}
