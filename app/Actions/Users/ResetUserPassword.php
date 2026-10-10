<?php

namespace App\Actions\Users;

use App\Models\AuditLog;
use App\Models\User;

/**
 * Gives a user a temporary password that must be changed at the next login.
 *
 * This is the main password recovery path, because most students and
 * parents do not have an email address registered.
 */
class ResetUserPassword
{
    /**
     * Characters that are easy to read aloud and type (no 0/O, 1/l/I).
     */
    private const ALPHABET = 'abcdefghjkmnpqrstuvwxyz23456789';

    /**
     * @return string the temporary password, to be shown to the admin once
     */
    public function handle(User $user): string
    {
        $temporaryPassword = self::generateTemporaryPassword();

        $user->forceFill([
            'password' => $temporaryPassword,
            'must_change_password' => true,
        ])->setRememberToken(null);

        $user->save();

        AuditLog::record($user, 'password_reset', null, null);

        return $temporaryPassword;
    }

    public static function generateTemporaryPassword(int $length = 8): string
    {
        $maxIndex = strlen(self::ALPHABET) - 1;
        $password = '';

        for ($i = 0; $i < $length; $i++) {
            $password .= self::ALPHABET[random_int(0, $maxIndex)];
        }

        return $password;
    }
}
