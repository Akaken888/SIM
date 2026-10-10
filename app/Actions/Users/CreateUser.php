<?php

namespace App\Actions\Users;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CreateUser
{
    /**
     * Create an account with a temporary password that must be changed on first login.
     *
     * @param  array{name: string, username: string, email: ?string, roles: list<string>}  $data
     * @return array{user: User, password: string}
     */
    public function handle(array $data): array
    {
        $temporaryPassword = ResetUserPassword::generateTemporaryPassword();

        $user = DB::transaction(function () use ($data, $temporaryPassword): User {
            $user = User::create([
                'name' => $data['name'],
                'username' => $data['username'],
                'email' => $data['email'] ?: null,
                'password' => $temporaryPassword,
                'is_active' => true,
                'must_change_password' => true,
            ]);

            $user->syncRoles($data['roles']);

            AuditLog::record($user, 'roles_updated', ['roles' => []], ['roles' => $data['roles']]);

            return $user;
        });

        return ['user' => $user, 'password' => $temporaryPassword];
    }
}
