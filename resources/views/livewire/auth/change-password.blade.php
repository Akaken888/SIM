<div class="mx-auto max-w-lg">
    <x-page-header title="Ganti Password" />

    @if (auth()->user()->must_change_password)
        <div class="mb-4 flex gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
            <x-icon name="warning" class="text-amber-600" />
            <p>Anda sedang memakai password sementara. Silakan buat password baru sebelum melanjutkan.</p>
        </div>
    @endif

    <x-card class="p-5 sm:p-6">
        <form wire:submit="updatePassword" class="space-y-4">
            <x-input label="Password Saat Ini" name="current_password" type="password" wire:model="current_password" autocomplete="current-password" required />
            <x-input label="Password Baru" name="password" type="password" wire:model="password" autocomplete="new-password" hint="Minimal 8 karakter." required />
            <x-input label="Ulangi Password Baru" name="password_confirmation" type="password" wire:model="password_confirmation" autocomplete="new-password" required />

            <div class="flex justify-end">
                <x-button type="submit">Simpan Password</x-button>
            </div>
        </form>
    </x-card>
</div>
