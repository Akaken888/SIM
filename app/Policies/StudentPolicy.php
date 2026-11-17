<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\Student;
use App\Models\User;

class StudentPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can(Permission::StudentsView->value)
            || $actor->can(Permission::StudentsManage->value);
    }

    public function create(User $actor): bool
    {
        return $actor->can(Permission::StudentsManage->value);
    }

    public function update(User $actor, Student $student): bool
    {
        return $actor->can(Permission::StudentsManage->value);
    }

    public function delete(User $actor, Student $student): bool
    {
        return $actor->can(Permission::StudentsManage->value);
    }

    /**
     * Manage guardians for a student.
     */
    public function manageGuardians(User $actor, Student $student): bool
    {
        return $actor->can(Permission::StudentsManage->value);
    }
}
