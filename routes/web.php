<?php

use App\Http\Controllers\LogoutController;
use App\Livewire\AuditLogs\AuditLogIndex;
use App\Livewire\Auth\ChangePassword;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Dashboard;
use App\Livewire\Settings\SchoolSettings;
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
    });
});
