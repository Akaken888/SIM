<div>
    <x-page-header title="Rombongan Belajar" description="Kelola rombongan belajar (rombel) per tahun ajaran.">
        <x-slot:actions>
            @can('create', \App\Models\SchoolClass::class)
                <x-button wire:click="create"><x-icon name="plus" /> Tambah Rombel</x-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mb-4 grid gap-3 sm:grid-cols-3">
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute top-2.5 left-3 text-slate-400" />
            <input
                type="search"
                wire:model.live.debounce.400ms="search"
                placeholder="Cari nama rombel…"
                aria-label="Cari rombel"
                class="block w-full rounded-lg border border-slate-300 bg-white py-2 pr-3 pl-10 text-base shadow-xs focus:outline-2 focus:outline-teal-600 sm:text-sm"
            >
        </div>
        <x-select name="academicYearId" wire:model.live="academicYearId" :options="$academicYearOptions" placeholder="Semua tahun ajaran" aria-label="Filter tahun ajaran" />
        <x-select name="gradeLevel" wire:model.live="gradeLevel" :options="$gradeLevelOptions" placeholder="Semua tingkat" aria-label="Filter tingkat" />
    </div>

    <x-card class="overflow-hidden">
        {{-- Desktop table --}}
        <div class="hidden overflow-x-auto md:block">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold tracking-wide text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">Nama Rombel</th>
                        <th class="px-4 py-3">Tahun Ajaran</th>
                        <th class="px-4 py-3">Ruangan</th>
                        <th class="px-4 py-3">Wali Kelas</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($schoolClasses as $item)
                        <tr wire:key="cls-row-{{ $item->id }}">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $item->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->academicYear->year }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->room?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-600">-</td>
                            <td class="px-4 py-3">
                                <x-badge :color="$item->is_active ? 'green' : 'slate'">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-end gap-1">
                                    @can('update', $item)
                                        <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="edit({{ $item->id }})"><x-icon name="pencil" class="size-4" /> Ubah</x-button>
                                    @endcan
                                    @can('delete', $item)
                                        <x-button variant="ghost" class="min-h-9 px-2.5 text-red-600" wire:click="delete({{ $item->id }})" wire:confirm="Hapus rombel {{ $item->name }}?">Hapus</x-button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Tidak ada rombel yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile list --}}
        <ul class="divide-y divide-slate-100 md:hidden">
            @forelse ($schoolClasses as $item)
                <li wire:key="cls-card-{{ $item->id }}" class="space-y-2 p-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="font-medium text-slate-900">{{ $item->name }}</p>
                            <p class="text-xs text-slate-500">{{ $item->academicYear->year }}</p>
                        </div>
                        <x-badge :color="$item->is_active ? 'green' : 'slate'">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                    </div>
                    <p class="text-sm text-slate-600">Ruangan: {{ $item->room?->name ?? '-' }}</p>
                    <div class="flex gap-1">
                        @can('update', $item)
                            <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="edit({{ $item->id }})"><x-icon name="pencil" class="size-4" /> Ubah</x-button>
                        @endcan
                        @can('delete', $item)
                            <x-button variant="ghost" class="min-h-9 px-2.5 text-red-600" wire:click="delete({{ $item->id }})" wire:confirm="Hapus rombel {{ $item->name }}?">Hapus</x-button>
                        @endcan
                    </div>
                </li>
            @empty
                <li class="p-8 text-center text-sm text-slate-500">Tidak ada rombel yang cocok.</li>
            @endforelse
        </ul>
    </x-card>

    <div class="mt-4">{{ $schoolClasses->links() }}</div>

    {{-- Form modal --}}
    <x-modal wire:model="showForm" :title="$form->schoolClassId ? 'Ubah Rombel' : 'Tambah Rombel'">
        <form wire:submit="save" class="space-y-4">
            <x-select label="Tahun Ajaran" name="form.academic_year_id" wire:model="form.academic_year_id" :options="$academicYearOptions" placeholder="Pilih tahun ajaran" required />
            <x-select label="Tingkat Kelas" name="form.grade_level" wire:model="form.grade_level" :options="$gradeLevelOptions" placeholder="Pilih tingkat" required />
            <x-input label="Paralel" name="form.parallel" wire:model="form.parallel" hint="Satu huruf kapital (A-Z)" required />
            <x-select label="Ruangan" name="form.room_id" wire:model="form.room_id" :options="$roomOptions" placeholder="Tanpa ruangan tetap" />
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" wire:model="form.is_active" class="size-4 rounded border-slate-300 text-teal-700">
                Rombel aktif
            </label>
            <p class="rounded-lg bg-slate-50 p-3 text-sm text-slate-600">Nama rombel akan dibuat otomatis dari tingkat dan paralel, contoh "X-A".</p>
            <div class="flex justify-end gap-2 pt-2">
                <x-button variant="secondary" x-on:click="show = false">Batal</x-button>
                <x-button type="submit">Simpan</x-button>
            </div>
        </form>
    </x-modal>
</div>
