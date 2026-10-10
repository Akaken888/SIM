<div class="mx-auto max-w-3xl">
    <x-page-header title="Pengaturan Sekolah" description="Profil sekolah ini dipakai pada tampilan aplikasi, rapor, dan kuitansi." />

    <x-card class="p-5 sm:p-6">
        <form wire:submit="save" class="space-y-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <x-input label="Nama Sekolah" name="profile.school_name" wire:model="profile.school_name" required />
                </div>
                <x-input label="NPSN" name="profile.school_npsn" wire:model="profile.school_npsn" inputmode="numeric" />
                <x-input label="Kota/Kabupaten" name="profile.school_city" wire:model="profile.school_city" />
                <div class="sm:col-span-2">
                    <x-input label="Alamat" name="profile.school_address" wire:model="profile.school_address" />
                </div>
                <x-input label="Telepon" name="profile.school_phone" wire:model="profile.school_phone" type="tel" />
                <x-input label="Email Sekolah" name="profile.school_email" wire:model="profile.school_email" type="email" />
                <x-input label="Nama Kepala Sekolah" name="profile.principal_name" wire:model="profile.principal_name" />
                <x-input label="NIP Kepala Sekolah" name="profile.principal_nip" wire:model="profile.principal_nip" inputmode="numeric" hint="18 digit, kosongkan jika tidak ada." />
            </div>

            <div>
                <p class="mb-2 text-sm font-medium text-slate-700">Logo Sekolah</p>
                <div class="flex items-center gap-4">
                    @if ($logo)
                        <img src="{{ $logo->temporaryUrl() }}" alt="Pratinjau logo" class="size-16 rounded-lg border border-slate-200 object-contain">
                    @elseif ($currentLogoUrl)
                        <img src="{{ $currentLogoUrl }}" alt="Logo sekolah" class="size-16 rounded-lg border border-slate-200 object-contain">
                    @endif
                    <input type="file" wire:model="logo" accept="image/png,image/jpeg" class="text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-teal-50 file:px-3 file:py-2 file:font-medium file:text-teal-800">
                </div>
                <p class="mt-1 text-sm text-slate-500">PNG/JPG, maksimal 1 MB.</p>
                @error('logo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end">
                <x-button type="submit" wire:loading.attr="disabled" wire:target="logo">Simpan Pengaturan</x-button>
            </div>
        </form>
    </x-card>
</div>
