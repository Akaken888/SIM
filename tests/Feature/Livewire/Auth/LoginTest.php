<?php

use App\Livewire\Auth\Login;
use App\Models\User;
use Livewire\Livewire;

it('renders the login page for guests', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSeeLivewire(Login::class);
});

it('redirects guests away from protected pages', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});

it('logs in with a username', function () {
    $user = User::factory()->create(['username' => '2026001']);

    Livewire::test(Login::class)
        ->set('username', '2026001')
        ->set('password', 'password')
        ->call('login')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
    expect($user->fresh()->last_login_at)->not->toBeNull();
});

it('logs in with an email address', function () {
    $user = User::factory()->create(['email' => 'guru@sekolah.sch.id']);

    Livewire::test(Login::class)
        ->set('username', 'guru@sekolah.sch.id')
        ->set('password', 'password')
        ->call('login')
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

it('rejects a wrong password with an Indonesian message', function () {
    User::factory()->create(['username' => 'budi']);

    Livewire::test(Login::class)
        ->set('username', 'budi')
        ->set('password', 'salah')
        ->call('login')
        ->assertHasErrors(['username' => 'Username/email atau password salah.']);

    $this->assertGuest();
});

it('rejects a deactivated account', function () {
    User::factory()->inactive()->create(['username' => 'budi']);

    Livewire::test(Login::class)
        ->set('username', 'budi')
        ->set('password', 'password')
        ->call('login')
        ->assertHasErrors(['username' => 'Akun Anda dinonaktifkan. Silakan hubungi admin sekolah.']);

    $this->assertGuest();
});

it('locks the login after five failed attempts', function () {
    User::factory()->create(['username' => 'budi']);

    $component = Livewire::test(Login::class)
        ->set('username', 'budi')
        ->set('password', 'salah');

    foreach (range(1, 5) as $attempt) {
        $component->call('login');
    }

    $component->set('password', 'password')->call('login');

    expect($component->errors()->first('username'))->toStartWith('Terlalu banyak percobaan masuk.');
    $this->assertGuest();
});

it('logs the user out', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});
