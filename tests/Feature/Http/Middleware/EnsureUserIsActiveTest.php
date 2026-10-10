<?php

use App\Enums\Role;
use App\Models\User;

it('logs out a user whose account was deactivated during the session', function () {
    $user = User::factory()->withRole(Role::Teacher)->create();
    $this->actingAs($user)->get(route('dashboard'))->assertOk();

    $user->update(['is_active' => false]);

    $this->get(route('dashboard'))
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('username');

    $this->assertGuest();
});
