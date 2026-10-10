<div>
    <h1 class="mb-6 text-xl font-semibold text-slate-900">Atur Ulang Password</h1>

    <form wire:submit="resetPassword" class="space-y-4">
        <x-input label="Email" name="email" type="email" wire:model="email" autocomplete="email" required />
        <x-input label="Password Baru" name="password" type="password" wire:model="password" autocomplete="new-password" hint="Minimal 8 karakter." required />
        <x-input label="Ulangi Password Baru" name="password_confirmation" type="password" wire:model="password_confirmation" autocomplete="new-password" required />

        <x-button type="submit" class="w-full">Simpan Password</x-button>
    </form>
</div>
