<?php

use App\Enums\Permission;
use App\Enums\Role;
use App\Models\User;

test('the seeded roles grant the permissions of the RBAC matrix', function (Role $role, Permission $permission, bool $granted) {
    $user = User::factory()->withRole($role)->create();

    expect($user->can($permission->value))->toBe($granted);
})->with([
    'super admin manages users' => [Role::SuperAdmin, Permission::UsersManage, true],
    'principal approves report cards' => [Role::Principal, Permission::ReportCardsApprove, true],
    'principal cannot manage finance' => [Role::Principal, Permission::FinanceManage, false],
    'principal cannot manage users' => [Role::Principal, Permission::UsersManage, false],
    'administrative staff manages finance' => [Role::AdministrativeStaff, Permission::FinanceManage, true],
    'administrative staff cannot input grades' => [Role::AdministrativeStaff, Permission::GradesInput, false],
    'teacher inputs grades' => [Role::Teacher, Permission::GradesInput, true],
    'teacher cannot manage report cards' => [Role::Teacher, Permission::ReportCardsManage, false],
    'homeroom teacher manages report cards' => [Role::HomeroomTeacher, Permission::ReportCardsManage, true],
    'student submits assignments' => [Role::Student, Permission::LmsSubmit, true],
    'student cannot view student data' => [Role::Student, Permission::StudentsView, false],
    'guardian accesses the guardian portal' => [Role::Guardian, Permission::GuardianPortalAccess, true],
    'guardian cannot view finance reports' => [Role::Guardian, Permission::FinanceView, false],
]);

test('the homeroom teacher role cannot be assigned manually', function () {
    expect(Role::options(manuallyAssignableOnly: true))
        ->not->toHaveKey(Role::HomeroomTeacher->value)
        ->toHaveKey(Role::Teacher->value);
});
