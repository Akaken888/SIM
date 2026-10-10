<?php

use App\Enums\Role;
use App\Livewire\AuditLogs\AuditLogIndex;
use App\Models\AuditLog;
use App\Models\User;
use Livewire\Livewire;

it('shows audit entries to the principal', function () {
    $principal = User::factory()->withRole(Role::Principal)->create();
    User::factory()->create(['name' => 'Budi']);

    Livewire::actingAs($principal)
        ->test(AuditLogIndex::class)
        ->assertSee('Dibuat')
        ->assertSee('Pengguna');
});

it('forbids teachers from opening the audit log', function () {
    $teacher = User::factory()->withRole(Role::Teacher)->create();

    $this->actingAs($teacher)->get(route('audit-logs.index'))->assertForbidden();
});

it('records changes with old and new values but never passwords', function () {
    $admin = User::factory()->withRole(Role::SuperAdmin)->create();
    $user = User::factory()->create(['name' => 'Nama Lama']);

    $this->actingAs($admin);
    $user->update(['name' => 'Nama Baru', 'password' => 'password-baru']);

    $log = AuditLog::where('event', 'updated')->where('auditable_id', $user->id)->sole();

    expect($log->user_id)->toBe($admin->id)
        ->and($log->old_values)->toBe(['name' => 'Nama Lama'])
        ->and($log->new_values)->toBe(['name' => 'Nama Baru']);
});
