<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\SchoolClass;
use App\Models\User;

class SchoolClassPolicy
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

    public function update(User $actor, SchoolClass $schoolClass): bool
    {
        return $actor->can(Permission::MasterDataManage->value);
    }

    public function delete(User $actor, SchoolClass $schoolClass): bool
    {
        return $actor->can(Permission::MasterDataManage->value);
    }
}
