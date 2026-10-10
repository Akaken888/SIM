<?php

use App\Enums\Role;
use App\Livewire\Users\UserIndex;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

beforeEach(function () {
    $this->admin = User::factory()->withRole(Role::SuperAdmin)->create(['name' => 'Admin Sekolah']);
});

it('forbids users without permission from opening the page', function () {
    $teacher = User::factory()->withRole(Role::Teacher)->create();

    $this->actingAs($teacher)->get(route('users.index'))->assertForbidden();
});

it('lists users and filters them by role', function () {
    User::factory()->withRole(Role::Teacher)->create(['name' => 'Budi Guru']);
    User::factory()->withRole(Role::Student)->create(['name' => 'Andi Siswa']);

    Livewire::actingAs($this->admin)
        ->test(UserIndex::class)
        ->assertSee('Budi Guru')
        ->assertSee('Andi Siswa')
        ->set('role', Role::Teacher->value)
        ->assertSee('Budi Guru')
        ->assertDontSee('Andi Siswa');
});

it('escapes user supplied names', function () {
    User::factory()->create(['name' => '<script>alert("xss")</script>']);

    Livewire::actingAs($this->admin)
        ->test(UserIndex::class)
        ->assertSee('&lt;script&gt;', escape: false)
        ->assertDontSee('<script>alert("xss")</script>', escape: false);
});

it('creates a user with a temporary password that must be changed', function () {
    $component = Livewire::actingAs($this->admin)
        ->test(UserIndex::class)
        ->call('create')
        ->set('form.name', 'Siti Aminah')
        ->set('form.username', '198001012005012001')
        ->set('form.email', '')
        ->set('form.roles', [Role::Teacher->value])
        ->call('save')
        ->assertHasNoErrors()
        ->assertSet('showForm', false);

    $user = User::where('username', '198001012005012001')->firstOrFail();
    $temporaryPassword = $component->get('issuedCredentials')['password'];

    expect($user->email)->toBeNull()
        ->and($user->must_change_password)->toBeTrue()
        ->and($user->hasRole(Role::Teacher->value))->toBeTrue()
        ->and(Hash::check($temporaryPassword, $user->password))->toBeTrue();

    expect(AuditLog::where('auditable_id', $user->id)->pluck('event')->all())
        ->toContain('created', 'roles_updated');
});

it('rejects a duplicate username', function () {
    User::factory()->create(['username' => 'budi']);

    Livewire::actingAs($this->admin)
        ->test(UserIndex::class)
        ->call('create')
        ->set('form.name', 'Budi Lain')
        ->set('form.username', 'budi')
        ->set('form.roles', [Role::Teacher->value])
        ->call('save')
        ->assertHasErrors(['form.username' => 'Username sudah digunakan.']);
});

it('rejects the homeroom teacher role when assigned by hand', function () {
    Livewire::actingAs($this->admin)
        ->test(UserIndex::class)
        ->call('create')
        ->set('form.name', 'Siti')
        ->set('form.username', 'siti')
        ->set('form.roles', [Role::HomeroomTeacher->value])
        ->call('save')
        ->assertHasErrors(['form.roles.0']);
});

it('keeps the automatic homeroom teacher role when editing roles', function () {
    $user = User::factory()->withRole(Role::Teacher, Role::HomeroomTeacher)->create();

    Livewire::actingAs($this->admin)
        ->test(UserIndex::class)
        ->call('edit', $user->id)
        ->assertSet('form.roles', [Role::Teacher->value])
        ->set('form.roles', [Role::Teacher->value, Role::AdministrativeStaff->value])
        ->call('save')
        ->assertHasNoErrors();

    expect($user->fresh()->getRoleNames()->sort()->values()->all())
        ->toBe(collect([Role::Teacher->value, Role::AdministrativeStaff->value, Role::HomeroomTeacher->value])->sort()->values()->all());
});

it('refuses to remove the role of the last active super admin', function () {
    Livewire::actingAs($this->admin)
        ->test(UserIndex::class)
        ->call('edit', $this->admin->id)
        ->set('form.roles', [Role::Teacher->value])
        ->call('save')
        ->assertHasErrors(['form.roles' => 'Harus ada minimal satu Super Admin aktif.']);

    expect($this->admin->fresh()->hasRole(Role::SuperAdmin->value))->toBeTrue();
});

it('resets a password to a new temporary password', function () {
    $user = User::factory()->create();

    $component = Livewire::actingAs($this->admin)
        ->test(UserIndex::class)
        ->call('resetPassword', $user->id);

    $user->refresh();
    expect(Hash::check($component->get('issuedCredentials')['password'], $user->password))->toBeTrue()
        ->and($user->must_change_password)->toBeTrue()
        ->and(AuditLog::where('event', 'password_reset')->where('auditable_id', $user->id)->exists())->toBeTrue();
});

it('deactivates and reactivates an account', function () {
    $user = User::factory()->create();

    $component = Livewire::actingAs($this->admin)->test(UserIndex::class);

    $component->call('toggleActive', $user->id);
    expect($user->fresh()->is_active)->toBeFalse();

    $component->call('toggleActive', $user->id);
    expect($user->fresh()->is_active)->toBeTrue();
});

it('forbids an admin from deactivating their own account', function () {
    Livewire::actingAs($this->admin)
        ->test(UserIndex::class)
        ->call('toggleActive', $this->admin->id)
        ->assertForbidden();

    expect($this->admin->fresh()->is_active)->toBeTrue();
});
