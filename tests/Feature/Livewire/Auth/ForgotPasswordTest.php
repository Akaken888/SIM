<?php

use App\Livewire\Auth\ForgotPassword;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

it('emails a reset link to a user with an email address', function () {
    Notification::fake();
    $user = User::factory()->create(['username' => 'budi', 'email' => 'budi@sekolah.sch.id']);

    Livewire::test(ForgotPassword::class)
        ->set('username', 'budi')
        ->call('sendResetLink')
        ->assertSet('submitted', true);

    Notification::assertSentTo($user, ResetPassword::class);
});

it('sends nothing for a user without email but shows the same confirmation', function () {
    Notification::fake();
    User::factory()->withoutEmail()->create(['username' => '2026001']);

    Livewire::test(ForgotPassword::class)
        ->set('username', '2026001')
        ->call('sendResetLink')
        ->assertSet('submitted', true)
        ->assertSee('hubungi');

    Notification::assertNothingSent();
});

it('does not reveal whether an account exists', function () {
    Notification::fake();

    Livewire::test(ForgotPassword::class)
        ->set('username', 'tidak-ada')
        ->call('sendResetLink')
        ->assertSet('submitted', true);

    Notification::assertNothingSent();
});
