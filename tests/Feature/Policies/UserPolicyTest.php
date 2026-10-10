<?php

use App\Enums\Role;
use App\Models\User;

test('only users with the users.manage permission may manage accounts', function (Role $role, bool $allowed) {
    $actor = User::factory()->withRole($role)->create();
    $target = User::factory()->create();

    expect($actor->can('viewAny', User::class))->toBe($allowed)
        ->and($actor->can('create', User::class))->toBe($allowed)
        ->and($actor->can('update', $target))->toBe($allowed)
        ->and($actor->can('resetPassword', $target))->toBe($allowed)
        ->and($actor->can('toggleActive', $target))->toBe($allowed);
})->with([
    [Role::SuperAdmin, true],
    [Role::Principal, false],
    [Role::AdministrativeStaff, false],
    [Role::Teacher, false],
    [Role::Student, false],
    [Role::Guardian, false],
]);

test('an admin may not reset their own password or deactivate themselves', function () {
    $admin = User::factory()->withRole(Role::SuperAdmin)->create();

    expect($admin->can('resetPassword', $admin))->toBeFalse()
        ->and($admin->can('toggleActive', $admin))->toBeFalse()
        ->and($admin->can('update', $admin))->toBeTrue();
});
