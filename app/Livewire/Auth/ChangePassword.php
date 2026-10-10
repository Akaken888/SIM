<?php

namespace App\Livewire\Auth;

use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Ganti Password')]
class ChangePassword extends Component
{
    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function updatePassword(): void
    {
        $validated = $this->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'different:current_password', Password::defaults()],
        ]);

        auth()->user()->forceFill([
            'password' => $validated['password'],
            'must_change_password' => false,
        ])->save();

        session()->regenerate();
        session()->flash('success', 'Password berhasil diganti.');

        $this->redirectRoute('dashboard');
    }
}
