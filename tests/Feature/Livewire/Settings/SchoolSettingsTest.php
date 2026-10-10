<?php

use App\Enums\Role;
use App\Livewire\Settings\SchoolSettings;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

it('forbids users without permission from opening the page', function () {
    $staff = User::factory()->withRole(Role::AdministrativeStaff)->create();

    $this->actingAs($staff)->get(route('settings.school'))->assertForbidden();
});

it('saves the school profile and logo', function () {
    Storage::fake('public');
    $admin = User::factory()->withRole(Role::SuperAdmin)->create();

    Livewire::actingAs($admin)
        ->test(SchoolSettings::class)
        ->set('profile.school_name', 'SMA Negeri 1 Harapan')
        ->set('profile.school_npsn', '20212345')
        ->set('logo', UploadedFile::fake()->image('logo.png'))
        ->call('save')
        ->assertHasNoErrors();

    expect(Setting::schoolName())->toBe('SMA Negeri 1 Harapan')
        ->and(Setting::get('school_npsn'))->toBe('20212345');

    Storage::disk('public')->assertExists(Setting::get('school_logo'));
});

it('rejects an NPSN that is not 8 digits', function () {
    $admin = User::factory()->withRole(Role::SuperAdmin)->create();

    Livewire::actingAs($admin)
        ->test(SchoolSettings::class)
        ->set('profile.school_name', 'SMA Negeri 1 Harapan')
        ->set('profile.school_npsn', '123')
        ->call('save')
        ->assertHasErrors(['profile.school_npsn' => 'NPSN harus terdiri dari 8 angka.']);
});
