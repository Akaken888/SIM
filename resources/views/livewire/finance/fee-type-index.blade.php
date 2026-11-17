<div>
    <x-page-header title="Jenis Tagihan" description="Kelola jenis tagihan sekolah.">
        <x-slot:actions>
            @can(App\Enums\Permission::FinanceManage->value)
                <x-button wire:click="create"><x-icon name="plus" /> Tambah Jenis</x-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <div class="mb-4">
        <div class="relative max-w-sm">
            <x-icon name="search" class="pointer-events-none absolute top-2.5 left-3 text-slate-400" />
            <input type="search" wire:model.live.debounce.400ms="search" placeholder="Cari nama tagihan…"
                class="block w-full rounded-lg border border-slate-300 bg-white py-2 pr-3 pl-10 text-sm shadow-xs focus:outline-2 focus:outline-teal-600">
        </div>
    </div>

    <x-card class="overflow-hidden">
        <div class="hidden overflow-x-auto md:block">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold tracking-wide text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Jumlah</th>
                        <th class="px-4 py-3">Periode</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($feeTypes as $ft)
                        <tr wire:key="ft-{{ $ft->id }}">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $ft->name }}</td>
                            <td class="px-4 py-3">
                                @php($cat = $ft->category instanceof \App\Enums\FeeCategory ? $ft->category : \App\Enums\FeeCategory::tryFrom($ft->category))
                                <x-badge :color="$cat?->badgeColor() ?? 'slate'">{{ $cat?->label() ?? $ft->category }}</x-badge>
                            </td>
                            <td class="px-4 py-3 font-semibold text-teal-700">{{ $ft->formattedAmount() }}</td>
                            <td class="px-4 py-3 text-slate-600">
                                {{ ($ft->period instanceof \App\Enums\FeePeriod ? $ft->period : \App\Enums\FeePeriod::tryFrom($ft->period))?->label() }}
                            </td>
                            <td class="px-4 py-3">
                                <x-badge :color="$ft->is_active ? 'green' : 'slate'">{{ $ft->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-end gap-1">
                                    @can(App\Enums\Permission::FinanceManage->value)
                                        <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="edit({{ $ft->id }})">
                                            <x-icon name="pencil" class="size-4" /> Ubah
                                        </x-button>
                                        <x-button variant="ghost" class="min-h-9 px-2.5 text-red-600"
                                            wire:click="delete({{ $ft->id }})"
                                            wire:confirm="Hapus jenis tagihan {{ $ft->name }}?">Hapus</x-button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Tidak ada jenis tagihan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <ul class="divide-y divide-slate-100 md:hidden">
            @forelse ($feeTypes as $ft)
                <li wire:key="ft-m-{{ $ft->id }}" class="p-4 space-y-1.5">
                    <div class="flex items-start justify-between gap-2">
                        <p class="font-medium text-slate-900">{{ $ft->name }}</p>
                        <x-badge :color="$ft->is_active ? 'green' : 'slate'">{{ $ft->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                    </div>
                    <p class="text-sm font-semibold text-teal-700">{{ $ft->formattedAmount() }}</p>
                    <div class="flex gap-1">
                        @can(App\Enums\Permission::FinanceManage->value)
                            <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="edit({{ $ft->id }})">
                                <x-icon name="pencil" class="size-4" /> Ubah
                            </x-button>
                        @endcan
                    </div>
                </li>
            @empty
                <li class="p-8 text-center text-sm text-slate-500">Tidak ada jenis tagihan.</li>
            @endforelse
        </ul>
    </x-card>

    <div class="mt-4">{{ $feeTypes->links() }}</div>

    {{-- Form Modal --}}
    <x-modal wire:model="showForm" :title="$editingId ? 'Ubah Jenis Tagihan' : 'Tambah Jenis Tagihan'">
        <form wire:submit="save" class="space-y-4">
            <x-input label="Nama Tagihan" name="name" wire:model="name" required />
            <x-select label="Kategori" name="category" wire:model="category" :options="$categoryOptions" placeholder="Pilih kategori" required />
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Jumlah (Rp)</label>
                <input type="number" wire:model="amount" min="0" step="1000"
                    class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-xs focus:outline-2 focus:outline-teal-600 @error('amount') border-red-400 @enderror">
                @error('amount') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <x-select label="Periode" name="period" wire:model="period" :options="$periodOptions" placeholder="Pilih periode" required />
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Deskripsi (opsional)</label>
                <textarea wire:model="description" rows="2"
                    class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:outline-2 focus:outline-teal-600"></textarea>
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" wire:model="is_active" class="size-4 rounded border-slate-300 text-teal-700">
                Aktif (muncul di pilihan saat membuat tagihan)
            </label>
            <div class="flex justify-end gap-2 pt-2">
                <x-button variant="secondary" x-on:click="show = false">Batal</x-button>
                <x-button type="submit">Simpan</x-button>
            </div>
        </form>
    </x-modal>
</div>
