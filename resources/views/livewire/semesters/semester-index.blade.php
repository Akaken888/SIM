<div>
    <x-page-header title="Semester" description="Kelola semester untuk setiap tahun ajaran.">
        <x-slot:actions>
            @can('create', \App\Models\Semester::class)
                <x-button wire:click="create"><x-icon name="plus" /> Tambah Semester</x-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mb-4">
        <x-select name="academicYearId" wire:model.live="academicYearId" :options="$academicYearOptions" placeholder="Semua tahun ajaran" aria-label="Filter tahun ajaran" />
    </div>

    <x-card class="overflow-hidden">
        {{-- Desktop table --}}
        <div class="hidden overflow-x-auto md:block">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold tracking-wide text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">Semester</th>
                        <th class="px-4 py-3">Tahun Ajaran</th>
                        <th class="px-4 py-3">Periode</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($semesters as $item)
                        <tr wire:key="sem-row-{{ $item->id }}">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $item->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->academicYear->year }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ \App\Support\Format::date($item->start_date) }} — {{ \App\Support\Format::date($item->end_date) }}</td>
                            <td class="px-4 py-3">
                                <x-badge :color="$item->is_active ? 'green' : 'slate'">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-end gap-1">
                                    @can('update', $item)
                                        <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="edit({{ $item->id }})"><x-icon name="pencil" class="size-4" /> Ubah</x-button>
                                    @endcan
                                    @can('delete', $item)
                                        <x-button variant="ghost" class="min-h-9 px-2.5 text-red-600" wire:click="delete({{ $item->id }})" wire:confirm="Hapus semester {{ $item->name }}?">Hapus</x-button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">Tidak ada semester yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile list --}}
        <ul class="divide-y divide-slate-100 md:hidden">
            @forelse ($semesters as $item)
                <li wire:key="sem-card-{{ $item->id }}" class="space-y-2 p-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="font-medium text-slate-900">{{ $item->name }}</p>
                            <p class="text-xs text-slate-500">{{ $item->academicYear->year }}</p>
                        </div>
                        <x-badge :color="$item->is_active ? 'green' : 'slate'">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                    </div>
                    <p class="text-xs text-slate-500">{{ \App\Support\Format::date($item->start_date) }} — {{ \App\Support\Format::date($item->end_date) }}</p>
                    <div class="flex gap-1">
                        @can('update', $item)
                            <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="edit({{ $item->id }})"><x-icon name="pencil" class="size-4" /> Ubah</x-button>
                        @endcan
                        @can('delete', $item)
                            <x-button variant="ghost" class="min-h-9 px-2.5 text-red-600" wire:click="delete({{ $item->id }})" wire:confirm="Hapus semester {{ $item->name }}?">Hapus</x-button>
                        @endcan
                    </div>
                </li>
            @empty
                <li class="p-8 text-center text-sm text-slate-500">Tidak ada semester yang cocok.</li>
            @endforelse
        </ul>
    </x-card>

    <div class="mt-4">{{ $semesters->links() }}</div>

    {{-- Form modal --}}
    <x-modal wire:model="showForm" :title="$form->semesterId ? 'Ubah Semester' : 'Tambah Semester'">
        <form wire:submit="save" class="space-y-4">
            <x-select label="Tahun Ajaran" name="form.academic_year_id" wire:model="form.academic_year_id" :options="$academicYearOptions" placeholder="Pilih tahun ajaran" required />
            <x-select label="Semester" name="form.name" wire:model.live="form.name" :options="['Ganjil' => 'Ganjil', 'Genap' => 'Genap']" placeholder="Pilih semester" required />
            <input type="hidden" wire:model="form.number">
            <x-input label="Tanggal Mulai" name="form.start_date" type="date" wire:model="form.start_date" required />
            <x-input label="Tanggal Selesai" name="form.end_date" type="date" wire:model="form.end_date" required />
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" wire:model="form.is_active" class="size-4 rounded border-slate-300 text-teal-700">
                Tandai sebagai semester aktif
            </label>
            <div class="flex justify-end gap-2 pt-2">
                <x-button variant="secondary" x-on:click="show = false">Batal</x-button>
                <x-button type="submit">Simpan</x-button>
            </div>
        </form>
    </x-modal>
</div>
