<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\Subject;
use App\Models\User;

class SubjectPolicy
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

    public function update(User $actor, Subject $subject): bool
    {
        return $actor->can(Permission::MasterDataManage->value);
    }

    public function delete(User $actor, Subject $subject): bool
    {
        return $actor->can(Permission::MasterDataManage->value);
    }
}
