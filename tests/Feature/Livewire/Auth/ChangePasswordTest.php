<?php

use App\Enums\Role;
use App\Livewire\Auth\ChangePassword;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

it('forces a user with a temporary password to the change password page', function () {
    $user = User::factory()->mustChangePassword()->withRole(Role::Teacher)->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertRedirect(route('password.change'));
});

it('changes the password and lifts the forced change', function () {
    $user = User::factory()->mustChangePassword()->create();

    Livewire::actingAs($user)
        ->test(ChangePassword::class)
        ->set('current_password', 'password')
        ->set('password', 'rahasia-baru-123')
        ->set('password_confirmation', 'rahasia-baru-123')
        ->call('updatePassword')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard'));

    $user->refresh();
    expect(Hash::check('rahasia-baru-123', $user->password))->toBeTrue()
        ->and($user->must_change_password)->toBeFalse();
});

it('rejects a wrong current password', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(ChangePassword::class)
        ->set('current_password', 'bukan-ini')
        ->set('password', 'rahasia-baru-123')
        ->set('password_confirmation', 'rahasia-baru-123')
        ->call('updatePassword')
        ->assertHasErrors(['current_password' => 'Password saat ini salah.']);
});

it('rejects a new password equal to the current one', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(ChangePassword::class)
        ->set('current_password', 'password')
        ->set('password', 'password')
        ->set('password_confirmation', 'password')
        ->call('updatePassword')
        ->assertHasErrors(['password' => 'different']);
});
