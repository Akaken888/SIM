<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

/**
 * Sends a reset link to users that have an email address. Users without
 * email are told to ask the school administration for a temporary password.
 */
#[Layout('layouts::guest')]
#[Title('Lupa Password')]
class ForgotPassword extends Component
{
    #[Validate('required|string|max:255', as: 'username atau email')]
    public string $username = '';

    public bool $submitted = false;

    public function sendResetLink(): void
    {
        $this->validate();

        $user = User::query()
            ->where('username', $this->username)
            ->orWhere('email', $this->username)
            ->first();

        if ($user?->email !== null && $user->is_active) {
            Password::sendResetLink(['email' => $user->email]);
        }

        // Always show the same message so account existence is not revealed.
        $this->submitted = true;
    }
}
