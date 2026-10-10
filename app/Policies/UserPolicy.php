<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can(Permission::UsersManage->value);
    }

    public function create(User $actor): bool
    {
        return $actor->can(Permission::UsersManage->value);
    }

    public function update(User $actor, User $user): bool
    {
        return $actor->can(Permission::UsersManage->value);
    }

    public function resetPassword(User $actor, User $user): bool
    {
        return $actor->can(Permission::UsersManage->value) && ! $actor->is($user);
    }

    /**
     * Activating/deactivating; nobody may lock themselves out.
     */
    public function toggleActive(User $actor, User $user): bool
    {
        return $actor->can(Permission::UsersManage->value) && ! $actor->is($user);
    }
}
