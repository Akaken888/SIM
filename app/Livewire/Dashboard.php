<?php

namespace App\Livewire;

use App\Enums\BillStatus;
use App\Enums\Permission;
use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\Bill;
use App\Models\Employee;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\Submission;
use App\Support\Navigation;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Dashboard statistik per role.
 *
 * Super Admin / Kepsek / TU: ringkasan sekolah lengkap.
 * Guru: jadwal hari ini, tugas belum dinilai.
 * Siswa: tagihan, jadwal, tugas.
 */
#[Title('Dashboard')]
class Dashboard extends Component
{
    public function render(): View
    {
        $user = auth()->user();
        $stats = [];
        $today = today();

        $canSeeAll = $user->can(Permission::StudentsView->value)
            || $user->can(Permission::FinanceView->value);

        // ── School overview (admin / kepsek / tu) ───────────────────
        if ($canSeeAll) {
            $stats['students'] = Student::where('status', 'aktif')->count();
            $stats['employees'] = Employee::where('position', 'guru')->count();
            $stats['staff'] = Employee::where('position', 'tendik')->count();
            $stats['classes'] = SchoolClass::whereHas('academicYear', fn ($q) => $q->where('is_active', true))
                ->where('is_active', true)->count();

            // Finance: SPP this month
            $activeYear = AcademicYear::active()->first();
            $currentMonth = (int) $today->format('n');

            if ($activeYear) {
                $bills = Bill::where('academic_year_id', $activeYear->id)
                    ->where('month', $currentMonth);
                $stats['bills_total'] = $bills->count();
                $stats['bills_paid'] = (clone $bills)->where('status', BillStatus::Paid->value)->count();
                $stats['bills_unpaid'] = (clone $bills)->where('status', BillStatus::Unpaid->value)->count();
                $stats['bills_revenue'] = (float) DB::table('payments')
                    ->join('bills', 'payments.bill_id', '=', 'bills.id')
                    ->where('bills.academic_year_id', $activeYear->id)
                    ->where('bills.month', $currentMonth)
                    ->sum('payments.amount_paid');
            }

            // Attendance today
            $stats['att_today'] = StudentAttendance::whereDate('date', $today)
                ->selectRaw('status, count(*) as cnt')
                ->groupBy('status')
                ->pluck('cnt', 'status')
                ->all();
        }

        // ── Guru: today's schedule + ungraded submissions ─────────────
        if ($user->can(Permission::GradesInput->value) && ! $canSeeAll) {
            $employee = Employee::where('user_id', $user->id)->first();

            if ($employee) {
                $semester = Semester::where('is_active', true)->first();
                if ($semester) {
                    $stats['today_schedule'] = Schedule::with(['subject', 'schoolClass', 'timeSlot'])
                        ->where('employee_id', $employee->id)
                        ->where('semester_id', $semester->id)
                        ->where('day_of_week', $today->dayOfWeekIso)
                        ->orderBy('time_slot_id')
                        ->get();

                    $stats['ungraded'] = Submission::whereHas('assignment', fn ($q) => $q->whereHas('subjectTeacher', fn ($q) => $q->where('employee_id', $employee->id)))
                        ->whereNull('score')
                        ->with(['student', 'assignment'])
                        ->limit(10)
                        ->get();
                }
            }
        }

        // ── Siswa: bills, schedule, assignments ────────────────────────
        if ($user->can(Permission::StudentPortalAccess->value)) {
            $student = Student::where('user_id', $user->id)->first();

            if ($student) {
                $stats['student_bills'] = Bill::where('student_id', $student->id)
                    ->where('status', '!=', BillStatus::Paid->value)
                    ->with('feeType')
                    ->limit(5)->get();

                $stats['student_bills_total'] = Bill::where('student_id', $student->id)
                    ->where('status', '!=', BillStatus::Paid->value)
                    ->sum('amount');

                $activeMember = $student->activeClassMember();
                $semester = Semester::where('is_active', true)->first();

                if ($activeMember && $semester) {
                    $stats['student_schedule'] = Schedule::with(['subject', 'timeSlot'])
                        ->where('school_class_id', $activeMember->school_class_id)
                        ->where('semester_id', $semester->id)
                        ->where('day_of_week', $today->dayOfWeekIso)
                        ->orderBy('time_slot_id')
                        ->get();
                }

                // Attendance this month
                $stats['student_attendance'] = StudentAttendance::where('student_id', $student->id)
                    ->whereMonth('date', $today->month)
                    ->selectRaw('status, count(*) as cnt')
                    ->groupBy('status')
                    ->pluck('cnt', 'status')
                    ->all();
            }
        }

        // ── Recent announcements (visible to this user) ──────────────
        $stats['announcements'] = Announcement::where('published_at', '<=', now())
            ->where(function ($q) {
                $q->where('target_type', 'semua')
                    ->orWhere(function ($q) {
                        $q->where('target_type', 'role')
                            ->whereIn('target_value', auth()->user()->roles->pluck('name'));
                    });
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->latest()->limit(3)->get();

        $shortcuts = collect(Navigation::for($user))
            ->flatMap(fn (array $section): array => $section['items'])
            ->reject(fn (array $item): bool => $item['route'] === 'dashboard')
            ->values();

        return view('livewire.dashboard', [
            'stats' => $stats,
            'shortcuts' => $shortcuts,
            'canSeeAll' => $canSeeAll,
            'isGuru' => $user->can(Permission::GradesInput->value) && ! $canSeeAll,
            'isSiswa' => $user->can(Permission::StudentPortalAccess->value),
        ]);
    }
}
