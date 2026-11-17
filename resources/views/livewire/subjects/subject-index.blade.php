<div>
    <x-page-header title="Mata Pelajaran" description="Kelola daftar mata pelajaran.">
        <x-slot:actions>
            @can('create', \App\Models\Subject::class)
                <x-button wire:click="create"><x-icon name="plus" /> Tambah Mata Pelajaran</x-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mb-4 grid gap-3 sm:grid-cols-2">
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute top-2.5 left-3 text-slate-400" />
            <input
                type="search"
                wire:model.live.debounce.400ms="search"
                placeholder="Cari kode atau nama mata pelajaran…"
                aria-label="Cari mata pelajaran"
                class="block w-full rounded-lg border border-slate-300 bg-white py-2 pr-3 pl-10 text-base shadow-xs focus:outline-2 focus:outline-teal-600 sm:text-sm"
            >
        </div>
        <x-select name="category" wire:model.live="category" :options="$categoryOptions" placeholder="Semua kategori" aria-label="Filter kategori" />
    </div>

    <x-card class="overflow-hidden">
        {{-- Desktop table --}}
        <div class="hidden overflow-x-auto md:block">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold tracking-wide text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Singkatan</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($subjects as $item)
                        <tr wire:key="subj-row-{{ $item->id }}">
                            <td class="px-4 py-3 font-mono text-xs">{{ $item->code }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $item->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->short_name ?? '-' }}</td>
                            <td class="px-4 py-3">
                                @php($cat = \App\Enums\SubjectCategory::tryFrom($item->category))
                                <x-badge :color="$cat === \App\Enums\SubjectCategory::Mandatory ? 'teal' : 'amber'">{{ $cat?->label() ?? $item->category }}</x-badge>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-end gap-1">
                                    @can('update', $item)
                                        <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="edit({{ $item->id }})"><x-icon name="pencil" class="size-4" /> Ubah</x-button>
                                    @endcan
                                    @can('delete', $item)
                                        <x-button variant="ghost" class="min-h-9 px-2.5 text-red-600" wire:click="delete({{ $item->id }})" wire:confirm="Hapus mata pelajaran {{ $item->name }}?">Hapus</x-button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">Tidak ada mata pelajaran yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile list --}}
        <ul class="divide-y divide-slate-100 md:hidden">
            @forelse ($subjects as $item)
                <li wire:key="subj-card-{{ $item->id }}" class="space-y-2 p-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="font-medium text-slate-900">{{ $item->name }}</p>
                            <p class="font-mono text-xs text-slate-500">{{ $item->code }}</p>
                        </div>
                        @php($cat = \App\Enums\SubjectCategory::tryFrom($item->category))
                        <x-badge :color="$cat === \App\Enums\SubjectCategory::Mandatory ? 'teal' : 'amber'">{{ $cat?->label() ?? $item->category }}</x-badge>
                    </div>
                    <div class="flex gap-1">
                        @can('update', $item)
                            <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="edit({{ $item->id }})"><x-icon name="pencil" class="size-4" /> Ubah</x-button>
                        @endcan
                        @can('delete', $item)
                            <x-button variant="ghost" class="min-h-9 px-2.5 text-red-600" wire:click="delete({{ $item->id }})" wire:confirm="Hapus mata pelajaran {{ $item->name }}?">Hapus</x-button>
                        @endcan
                    </div>
                </li>
            @empty
                <li class="p-8 text-center text-sm text-slate-500">Tidak ada mata pelajaran yang cocok.</li>
            @endforelse
        </ul>
    </x-card>

    <div class="mt-4">{{ $subjects->links() }}</div>

    {{-- Form modal --}}
    <x-modal wire:model="showForm" :title="$form->subjectId ? 'Ubah Mata Pelajaran' : 'Tambah Mata Pelajaran'">
        <form wire:submit="save" class="space-y-4">
            <x-input label="Kode" name="form.code" wire:model="form.code" hint="Contoh: MAT, FIS, BIO" required />
            <x-input label="Nama Mata Pelajaran" name="form.name" wire:model="form.name" required />
            <x-input label="Singkatan" name="form.short_name" wire:model="form.short_name" hint="Nama singkat untuk jadwal (opsional)" />
            <x-select label="Kategori" name="form.category" wire:model="form.category" :options="$categoryOptions" placeholder="Pilih kategori" required />
            <div class="flex justify-end gap-2 pt-2">
                <x-button variant="secondary" x-on:click="show = false">Batal</x-button>
                <x-button type="submit">Simpan</x-button>
            </div>
        </form>
    </x-modal>
</div>
