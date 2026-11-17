<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\Semester;
use App\Models\User;

class SemesterPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can(Permission::MasterDataView->value)
            || $actor->can(Permission::MasterDataManage->value);
    }

    public function create(User $actor): bool
    {
        return $actor->can(Permission::MasterDataManage->value);
    }

    public function update(User $actor, Semester $semester): bool
    {
        return $actor->can(Permission::MasterDataManage->value);
    }

    public function delete(User $actor, Semester $semester): bool
    {
        return $actor->can(Permission::MasterDataManage->value);
    }
}
