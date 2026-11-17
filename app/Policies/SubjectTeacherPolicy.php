<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\SubjectTeacher;
use App\Models\User;

class SubjectTeacherPolicy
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

    public function update(User $actor, SubjectTeacher $subjectTeacher): bool
    {
        return $actor->can(Permission::MasterDataManage->value);
    }

    public function delete(User $actor, SubjectTeacher $subjectTeacher): bool
    {
        return $actor->can(Permission::MasterDataManage->value);
    }
}
