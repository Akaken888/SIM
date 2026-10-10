<div class="flex flex-wrap justify-end gap-1">
    <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="edit({{ $user->id }})">
        <x-icon name="pencil" class="size-4" /> Ubah
    </x-button>

    @can('resetPassword', $user)
        <x-button
            variant="ghost"
            class="min-h-9 px-2.5"
            wire:click="resetPassword({{ $user->id }})"
            wire:confirm="Reset password {{ $user->name }}? Password lama tidak bisa dipakai lagi."
        >
            <x-icon name="key" class="size-4" /> Reset Password
        </x-button>
    @endcan

    @can('toggleActive', $user)
        <x-button
            variant="ghost"
            @class(['min-h-9 px-2.5', 'text-red-600' => $user->is_active])
            wire:click="toggleActive({{ $user->id }})"
            wire:confirm="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun {{ $user->name }}?"
        >
            {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
        </x-button>
    @endcan
</div>
