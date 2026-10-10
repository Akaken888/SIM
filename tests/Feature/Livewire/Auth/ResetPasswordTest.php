<?php

use App\Livewire\Auth\ResetPassword;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;

it('resets the password with a valid token', function () {
    $user = User::factory()->mustChangePassword()->create(['email' => 'budi@sekolah.sch.id']);
    $token = Password::createToken($user);

    Livewire::withQueryParams(['email' => 'budi@sekolah.sch.id'])
        ->test(ResetPassword::class, ['token' => $token])
        ->set('password', 'rahasia-baru-123')
        ->set('password_confirmation', 'rahasia-baru-123')
        ->call('resetPassword')
        ->assertHasNoErrors()
        ->assertRedirect(route('login'));

    $user->refresh();
    expect(Hash::check('rahasia-baru-123', $user->password))->toBeTrue()
        ->and($user->must_change_password)->toBeFalse();
});

it('rejects an invalid token', function () {
    User::factory()->create(['email' => 'budi@sekolah.sch.id']);

    Livewire::test(ResetPassword::class, ['token' => 'token-palsu'])
        ->set('email', 'budi@sekolah.sch.id')
        ->set('password', 'rahasia-baru-123')
        ->set('password_confirmation', 'rahasia-baru-123')
        ->call('resetPassword')
        ->assertHasErrors(['email' => 'Tautan atur ulang password tidak valid atau sudah kedaluwarsa.']);
});
