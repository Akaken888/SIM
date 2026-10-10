<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * One demo account per role, all with the password "password".
 * Only seeded in the local environment (see DatabaseSeeder).
 */
class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['username' => 'superadmin', 'name' => 'Super Admin', 'email' => 'admin@sma-contoh.sch.id', 'roles' => [Role::SuperAdmin]],
            ['username' => 'kepsek', 'name' => 'Drs. Ahmad Suryadi, M.Pd.', 'email' => null, 'roles' => [Role::Principal]],
            ['username' => 'tu', 'name' => 'Rina Marlina', 'email' => null, 'roles' => [Role::AdministrativeStaff]],
            ['username' => 'guru', 'name' => 'Budi Santoso, S.Pd.', 'email' => null, 'roles' => [Role::Teacher]],
            ['username' => 'walikelas', 'name' => 'Siti Aminah, S.Pd.', 'email' => null, 'roles' => [Role::Teacher, Role::HomeroomTeacher]],
            ['username' => '2026001', 'name' => 'Andi Pratama', 'email' => null, 'roles' => [Role::Student]],
            ['username' => 'ortu.andi', 'name' => 'Hendra Pratama', 'email' => null, 'roles' => [Role::Guardian]],
        ];

        foreach ($accounts as $account) {
            $user = User::updateOrCreate(
                ['username' => $account['username']],
                [
                    'name' => $account['name'],
                    'email' => $account['email'],
                    'password' => 'password',
                    'is_active' => true,
                    'must_change_password' => false,
                ],
            );

            $user->syncRoles(array_map(fn (Role $role): string => $role->value, $account['roles']));
        }
    }
}
