<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\Room;
use App\Models\User;

class RoomPolicy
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

    public function update(User $actor, Room $room): bool
    {
        return $actor->can(Permission::MasterDataManage->value);
    }

    public function delete(User $actor, Room $room): bool
    {
        return $actor->can(Permission::MasterDataManage->value)
            && $room->schoolClasses()->doesntExist();
    }
}
