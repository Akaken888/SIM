<?php

namespace App\Actions\Users;

use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UpdateUser
{
    /**
     * Update profile data and the manually assignable roles of a user.
     *
     * Roles that are granted automatically (Wali Kelas) are kept as they are.
     *
     * @param  array{name: string, username: string, email: ?string, roles: list<string>}  $data
     *
     * @throws ValidationException when the last active Super Admin would lose that role
     */
    public function handle(User $user, array $data): User
    {
        $currentRoles = $user->getRoleNames()->all();

        $automaticRoles = array_values(array_filter(
            $currentRoles,
            fn (string $role): bool => Role::tryFrom($role)?->isManuallyAssignable() === false,
        ));

        $newRoles = array_values(array_unique([...$data['roles'], ...$automaticRoles]));

        $this->ensureSuperAdminRemains($user, $newRoles);

        return DB::transaction(function () use ($user, $data, $currentRoles, $newRoles): User {
            $user->update([
                'name' => $data['name'],
                'username' => $data['username'],
                'email' => $data['email'] ?: null,
            ]);

            if (array_diff($currentRoles, $newRoles) !== [] || array_diff($newRoles, $currentRoles) !== []) {
                $user->syncRoles($newRoles);

                AuditLog::record($user, 'roles_updated', ['roles' => $currentRoles], ['roles' => $newRoles]);
            }

            return $user;
        });
    }

    /**
     * @param  list<string>  $newRoles
     */
    private function ensureSuperAdminRemains(User $user, array $newRoles): void
    {
        $superAdmin = Role::SuperAdmin->value;

        if (! $user->hasRole($superAdmin) || in_array($superAdmin, $newRoles, true)) {
            return;
        }

        $otherActiveSuperAdmins = User::role($superAdmin)
            ->where('is_active', true)
            ->whereKeyNot($user->getKey())
            ->exists();

        if (! $otherActiveSuperAdmins) {
            throw ValidationException::withMessages([
                'form.roles' => 'Harus ada minimal satu Super Admin aktif.',
            ]);
        }
    }
}
