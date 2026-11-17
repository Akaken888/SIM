<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\AcademicYear;
use App\Models\User;

class AcademicYearPolicy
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

    public function update(User $actor, AcademicYear $academicYear): bool
    {
        return $actor->can(Permission::MasterDataManage->value);
    }

    public function delete(User $actor, AcademicYear $academicYear): bool
    {
        return $actor->can(Permission::MasterDataManage->value)
            && $academicYear->schoolClasses()->doesntExist();
    }
}
