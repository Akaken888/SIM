<div>
    <x-page-header title="Ruangan" description="Kelola data ruangan sekolah.">
        <x-slot:actions>
            @can('create', \App\Models\Room::class)
                <x-button wire:click="create"><x-icon name="plus" /> Tambah Ruangan</x-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mb-4 grid gap-3 sm:grid-cols-2">
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute top-2.5 left-3 text-slate-400" />
            <input
                type="search"
                wire:model.live.debounce.400ms="search"
                placeholder="Cari kode atau nama ruangan…"
                aria-label="Cari ruangan"
                class="block w-full rounded-lg border border-slate-300 bg-white py-2 pr-3 pl-10 text-base shadow-xs focus:outline-2 focus:outline-teal-600 sm:text-sm"
            >
        </div>
        <x-select name="type" wire:model.live="type" :options="$typeOptions" placeholder="Semua jenis" aria-label="Filter jenis ruangan" />
    </div>

    <x-card class="overflow-hidden">
        {{-- Desktop table --}}
        <div class="hidden overflow-x-auto md:block">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold tracking-wide text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Kapasitas</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($rooms as $item)
                        <tr wire:key="room-row-{{ $item->id }}">
                            <td class="px-4 py-3 font-mono text-xs">{{ $item->code }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $item->name }}</td>
                            <td class="px-4 py-3">
                                @php($roomType = \App\Enums\RoomType::tryFrom($item->type))
                                <x-badge color="teal">{{ $roomType?->label() ?? $item->type }}</x-badge>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->capacity ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-end gap-1">
                                    @can('update', $item)
                                        <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="edit({{ $item->id }})"><x-icon name="pencil" class="size-4" /> Ubah</x-button>
                                    @endcan
                                    @can('delete', $item)
                                        <x-button variant="ghost" class="min-h-9 px-2.5 text-red-600" wire:click="delete({{ $item->id }})" wire:confirm="Hapus ruangan {{ $item->code }}?">Hapus</x-button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">Tidak ada ruangan yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile list --}}
        <ul class="divide-y divide-slate-100 md:hidden">
            @forelse ($rooms as $item)
                <li wire:key="room-card-{{ $item->id }}" class="space-y-2 p-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="font-medium text-slate-900">{{ $item->name }}</p>
                            <p class="font-mono text-xs text-slate-500">{{ $item->code }}</p>
                        </div>
                        @php($roomType = \App\Enums\RoomType::tryFrom($item->type))
                        <x-badge color="teal">{{ $roomType?->label() ?? $item->type }}</x-badge>
                    </div>
                    <p class="text-sm text-slate-600">Kapasitas: {{ $item->capacity ?? '-' }}</p>
                    <div class="flex gap-1">
                        @can('update', $item)
                            <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="edit({{ $item->id }})"><x-icon name="pencil" class="size-4" /> Ubah</x-button>
                        @endcan
                        @can('delete', $item)
                            <x-button variant="ghost" class="min-h-9 px-2.5 text-red-600" wire:click="delete({{ $item->id }})" wire:confirm="Hapus ruangan {{ $item->code }}?">Hapus</x-button>
                        @endcan
                    </div>
                </li>
            @empty
                <li class="p-8 text-center text-sm text-slate-500">Tidak ada ruangan yang cocok.</li>
            @endforelse
        </ul>
    </x-card>

    <div class="mt-4">{{ $rooms->links() }}</div>

    {{-- Form modal --}}
    <x-modal wire:model="showForm" :title="$form->roomId ? 'Ubah Ruangan' : 'Tambah Ruangan'">
        <form wire:submit="save" class="space-y-4">
            <x-input label="Kode Ruangan" name="form.code" wire:model="form.code" hint="Contoh: R-101, LAB-01" required />
            <x-input label="Nama Ruangan" name="form.name" wire:model="form.name" required />
            <x-input label="Kapasitas" name="form.capacity" type="number" wire:model="form.capacity" hint="Jumlah tempat duduk (opsional)" />
            <x-select label="Jenis Ruangan" name="form.type" wire:model="form.type" :options="$typeOptions" placeholder="Pilih jenis" required />
            <div class="flex justify-end gap-2 pt-2">
                <x-button variant="secondary" x-on:click="show = false">Batal</x-button>
                <x-button type="submit">Simpan</x-button>
            </div>
        </form>
    </x-modal>
</div>
