<?php

use App\Http\Controllers\LogoutController;
use App\Http\Controllers\ReceiptPrintController;
use App\Http\Controllers\ReportCardPrintController;
use App\Http\Controllers\SchedulePrintController;
use App\Livewire\AcademicYears\AcademicYearIndex;
use App\Livewire\Announcements\AnnouncementIndex;
use App\Livewire\Attendance\StudentAttendanceInput;
use App\Livewire\Attendance\StudentAttendanceRecap;
use App\Livewire\Attendance\TeacherAttendanceInput;
use App\Livewire\AuditLogs\AuditLogIndex;
use App\Livewire\Auth\ChangePassword;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Dashboard;
use App\Livewire\Employees\EmployeeIndex;
use App\Livewire\Finance\BillIndex;
use App\Livewire\Finance\FeeTypeIndex;
use App\Livewire\Grades\GradeInput;
use App\Livewire\Grades\ReportCardIndex;
use App\Livewire\Imports\ImportIndex;
use App\Livewire\Lms\LmsIndex;
use App\Livewire\Rooms\RoomIndex;
use App\Livewire\Schedules\ScheduleIndex;
use App\Livewire\SchoolClasses\SchoolClassIndex;
use App\Livewire\Semesters\SemesterIndex;
use App\Livewire\Settings\SchoolSettings;
use App\Livewire\Students\StudentIndex;
use App\Livewire\Subjects\SubjectIndex;
use App\Livewire\Users\UserIndex;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::livewire('/login', Login::class)->name('login');
    Route::livewire('/lupa-password', ForgotPassword::class)->name('password.request');
    Route::livewire('/reset-password/{token}', ResetPassword::class)->name('password.reset');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', LogoutController::class)->name('logout');
    Route::livewire('/ganti-password', ChangePassword::class)->name('password.change');

    Route::middleware('password.changed')->group(function () {
        Route::redirect('/', '/dashboard');
        Route::livewire('/dashboard', Dashboard::class)->name('dashboard');

        Route::livewire('/pengguna', UserIndex::class)
            ->middleware('permission:users.manage')
            ->name('users.index');

        Route::livewire('/pengaturan-sekolah', SchoolSettings::class)
            ->middleware('permission:settings.manage')
            ->name('settings.school');

        Route::livewire('/log-audit', AuditLogIndex::class)
            ->middleware('permission:audit-logs.view')
            ->name('audit-logs.index');

        Route::middleware('permission:master-data.view')->group(function () {
            Route::livewire('/tahun-ajaran', AcademicYearIndex::class)->name('academic-years.index');
            Route::livewire('/semester', SemesterIndex::class)->name('semesters.index');
            Route::livewire('/ruangan', RoomIndex::class)->name('rooms.index');
            Route::livewire('/mata-pelajaran', SubjectIndex::class)->name('subjects.index');
            Route::livewire('/rombel', SchoolClassIndex::class)->name('school-classes.index');
        });

        Route::middleware('permission:employees.view')->group(function () {
            Route::livewire('/guru-pegawai', EmployeeIndex::class)->name('employees.index');
        });

        Route::middleware('permission:students.view')->group(function () {
            Route::livewire('/siswa', StudentIndex::class)->name('students.index');
        });

        Route::middleware('permission:attendance.record')->group(function () {
            Route::livewire('/absensi/input-siswa', StudentAttendanceInput::class)->name('attendance.student.input');
        });

        Route::middleware('permission:teacher-attendance.manage')->group(function () {
            Route::livewire('/absensi/input-guru', TeacherAttendanceInput::class)->name('attendance.teacher.input');
        });

        Route::middleware('permission:attendance.recap')->group(function () {
            Route::livewire('/absensi/rekap-siswa', StudentAttendanceRecap::class)->name('attendance.student.recap');
        });

        Route::middleware('permission:grades.input')->group(function () {
            Route::livewire('/nilai/input', GradeInput::class)->name('grades.input');
        });

        Route::middleware('permission:report-cards.manage')->group(function () {
            Route::livewire('/nilai/rapor', ReportCardIndex::class)->name('grades.report-card.index');
        });

        Route::get('/nilai/rapor/{id}/cetak', ReportCardPrintController::class)
            ->middleware('permission:report-cards.print')
            ->name('grades.report-card.print');

        Route::middleware('permission:finance.view')->group(function () {
            Route::livewire('/keuangan/jenis-tagihan', FeeTypeIndex::class)->name('finance.fee-types.index');
            Route::livewire('/keuangan/tagihan', BillIndex::class)->name('finance.bills.index');
        });

        Route::get('/keuangan/kuitansi/{id}/cetak', ReceiptPrintController::class)
            ->middleware('permission:finance.view')
            ->name('finance.receipt.print');

        Route::middleware('permission:schedules.view')->group(function () {
            Route::livewire('/jadwal', ScheduleIndex::class)->name('schedules.index');
        });

        Route::get('/jadwal/cetak', SchedulePrintController::class)
            ->middleware('permission:schedules.view')
            ->name('schedules.print');

        Route::livewire('/materi-tugas', LmsIndex::class)
            ->name('lms.index');

        Route::livewire('/pengumuman', AnnouncementIndex::class)
            ->name('announcements.index');

        Route::livewire('/import-data', ImportIndex::class)
            ->name('imports.index');
    });
});
