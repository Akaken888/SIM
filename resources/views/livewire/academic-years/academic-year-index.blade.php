<div>
    <x-page-header title="Tahun Ajaran" description="Kelola tahun ajaran dan periode sekolah.">
        <x-slot:actions>
            @can('create', \App\Models\AcademicYear::class)
                <x-button wire:click="create"><x-icon name="plus" /> Tambah Tahun Ajaran</x-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mb-4">
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute top-2.5 left-3 text-slate-400" />
            <input
                type="search"
                wire:model.live.debounce.400ms="search"
                placeholder="Cari tahun ajaran…"
                aria-label="Cari tahun ajaran"
                class="block w-full rounded-lg border border-slate-300 bg-white py-2 pr-3 pl-10 text-base shadow-xs focus:outline-2 focus:outline-teal-600 sm:text-sm"
            >
        </div>
    </div>

    <x-card class="overflow-hidden">
        {{-- Desktop table --}}
        <div class="hidden overflow-x-auto md:block">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold tracking-wide text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">Tahun Ajaran</th>
                        <th class="px-4 py-3">Periode</th>
                        <th class="px-4 py-3">Semester</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($academicYears as $item)
                        <tr wire:key="ay-row-{{ $item->id }}">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $item->year }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ \App\Support\Format::date($item->start_date) }} — {{ \App\Support\Format::date($item->end_date) }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->semesters_count }}</td>
                            <td class="px-4 py-3">
                                <x-badge :color="$item->is_active ? 'green' : 'slate'">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-end gap-1">
                                    @can('update', $item)
                                        <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="edit({{ $item->id }})"><x-icon name="pencil" class="size-4" /> Ubah</x-button>
                                    @endcan
                                    @can('delete', $item)
                                        <x-button variant="ghost" class="min-h-9 px-2.5 text-red-600" wire:click="delete({{ $item->id }})" wire:confirm="Hapus tahun ajaran {{ $item->year }}?">Hapus</x-button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">Tidak ada tahun ajaran yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile list --}}
        <ul class="divide-y divide-slate-100 md:hidden">
            @forelse ($academicYears as $item)
                <li wire:key="ay-card-{{ $item->id }}" class="space-y-2 p-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="font-medium text-slate-900">{{ $item->year }}</p>
                            <p class="text-xs text-slate-500">{{ \App\Support\Format::date($item->start_date) }} — {{ \App\Support\Format::date($item->end_date) }}</p>
                        </div>
                        <x-badge :color="$item->is_active ? 'green' : 'slate'">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                    </div>
                    <p class="text-sm text-slate-600">{{ $item->semesters_count }} semester</p>
                    <div class="flex gap-1">
                        @can('update', $item)
                            <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="edit({{ $item->id }})"><x-icon name="pencil" class="size-4" /> Ubah</x-button>
                        @endcan
                        @can('delete', $item)
                            <x-button variant="ghost" class="min-h-9 px-2.5 text-red-600" wire:click="delete({{ $item->id }})" wire:confirm="Hapus tahun ajaran {{ $item->year }}?">Hapus</x-button>
                        @endcan
                    </div>
                </li>
            @empty
                <li class="p-8 text-center text-sm text-slate-500">Tidak ada tahun ajaran yang cocok.</li>
            @endforelse
        </ul>
    </x-card>

    <div class="mt-4">{{ $academicYears->links() }}</div>

    {{-- Form modal --}}
    <x-modal wire:model="showForm" :title="$form->academicYearId ? 'Ubah Tahun Ajaran' : 'Tambah Tahun Ajaran'">
        <form wire:submit="save" class="space-y-4">
            <x-input label="Tahun Ajaran" name="form.year" wire:model="form.year" hint="Format: YYYY/YYYY, contoh 2026/2027" required />
            <x-input label="Tanggal Mulai" name="form.start_date" type="date" wire:model="form.start_date" required />
            <x-input label="Tanggal Selesai" name="form.end_date" type="date" wire:model="form.end_date" required />
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" wire:model="form.is_active" class="size-4 rounded border-slate-300 text-teal-700">
                Tandai sebagai tahun ajaran aktif
            </label>
            <div class="flex justify-end gap-2 pt-2">
                <x-button variant="secondary" x-on:click="show = false">Batal</x-button>
                <x-button type="submit">Simpan</x-button>
            </div>
        </form>
    </x-modal>
</div>
