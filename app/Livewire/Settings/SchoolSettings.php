<?php

namespace App\Livewire\Settings;

use App\Enums\Permission;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Title('Pengaturan Sekolah')]
class SchoolSettings extends Component
{
    use WithFileUploads;

    /** @var array<string, string> */
    public array $profile = [];

    public ?TemporaryUploadedFile $logo = null;

    public function mount(): void
    {
        $this->authorize(Permission::SettingsManage->value);

        foreach (array_keys(Setting::SCHOOL_PROFILE) as $key) {
            $this->profile[$key] = (string) Setting::get($key);
        }
    }

    public function save(): void
    {
        $this->authorize(Permission::SettingsManage->value);

        $validated = $this->validate();

        foreach ($validated['profile'] as $key => $value) {
            if (Setting::get($key) !== ($value ?: null)) {
                Setting::put($key, $value ?: null);
            }
        }

        if ($this->logo !== null) {
            $previousLogo = Setting::get('school_logo');

            Setting::put('school_logo', $this->logo->store('logos', 'public'));

            if ($previousLogo !== null) {
                Storage::disk('public')->delete($previousLogo);
            }

            $this->logo = null;
        }

        $this->dispatch('notify', message: 'Pengaturan sekolah berhasil disimpan.');
    }

    public function render(): View
    {
        $logo = Setting::get('school_logo');

        return view('livewire.settings.school-settings', [
            'currentLogoUrl' => $logo !== null ? Storage::disk('public')->url($logo) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'profile.school_name' => ['required', 'string', 'max:255'],
            'profile.school_npsn' => ['nullable', 'digits:8'],
            'profile.school_address' => ['nullable', 'string', 'max:500'],
            'profile.school_city' => ['nullable', 'string', 'max:100'],
            'profile.school_phone' => ['nullable', 'string', 'max:30'],
            'profile.school_email' => ['nullable', 'email', 'max:255'],
            'profile.principal_name' => ['nullable', 'string', 'max:255'],
            'profile.principal_nip' => ['nullable', 'digits:18'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:1024'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        $attributes = ['logo' => 'logo'];

        foreach (Setting::SCHOOL_PROFILE as $key => $label) {
            $attributes["profile.{$key}"] = $label;
        }

        return $attributes;
    }
}
