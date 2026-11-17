<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\Employee;
use App\Models\User;

class EmployeePolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can(Permission::EmployeesView->value)
            || $actor->can(Permission::EmployeesManage->value);
    }

    public function create(User $actor): bool
    {
        return $actor->can(Permission::EmployeesManage->value);
    }

    public function update(User $actor, Employee $employee): bool
    {
        return $actor->can(Permission::EmployeesManage->value);
    }

    public function delete(User $actor, Employee $employee): bool
    {
        return $actor->can(Permission::EmployeesManage->value);
    }
}
