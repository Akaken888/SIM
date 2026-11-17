<div>
    <x-page-header title="Pengumuman" description="Sampaikan informasi ke seluruh warga sekolah atau target tertentu.">
        <x-slot:actions>
            @if ($canCreate)
                <x-button wire:click="create"><x-icon name="plus" /> Buat Pengumuman</x-button>
            @endif
        </x-slot:actions>
    </x-page-header>

    <div class="space-y-3">
        @forelse ($announcements as $ann)
            <x-card wire:key="ann-{{ $ann->id }}" class="p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex-1">
                        <div class="flex items-center gap-2">
                            <h3 class="font-semibold text-slate-900">{{ $ann->title }}</h3>
                            @php($target = \App\Enums\AnnouncementTarget::tryFrom($ann->target_type))
                            @if ($target?->value !== 'semua')
                                <x-badge color="teal">
                                    @if ($target === \App\Enums\AnnouncementTarget::Role)
                                        {{ \App\Enums\Role::tryFrom($ann->target_value)?->label() ?? $ann->target_value }}
                                    @elseif ($target === \App\Enums\AnnouncementTarget::ClassGroup)
                                        Rombel tertentu
                                    @endif
                                </x-badge>
                            @endif
                            @if (! $ann->isPublished())
                                <x-badge color="amber">Draft</x-badge>
                            @endif
                        </div>
                        <p class="mt-1.5 whitespace-pre-wrap text-sm text-slate-600">{{ $ann->content }}</p>
                        <div class="mt-2 flex items-center gap-3 text-xs text-slate-400">
                            <span>{{ $ann->creator?->name ?? '-' }}</span>
                            @if ($ann->published_at)
                                <span>• {{ \App\Support\Format::dateTime($ann->published_at) }}</span>
                            @endif
                            @if ($ann->expires_at)
                                <span>• berakhir {{ \App\Support\Format::date($ann->expires_at) }}</span>
                            @endif
                        </div>
                    </div>
                    @if ($canCreate)
                        <div class="flex gap-1">
                            <button wire:click="edit({{ $ann->id }})" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100">
                                <x-icon name="pencil" class="size-4" />
                            </button>
                            <button wire:click="delete({{ $ann->id }})" wire:confirm="Hapus pengumuman ini?"
                                class="rounded-lg p-2 text-red-500 hover:bg-red-50">
                                <x-icon name="x" class="size-4" />
                            </button>
                        </div>
                    @endif
                </div>
            </x-card>
        @empty
            <x-card class="p-8 text-center text-slate-500">Belum ada pengumuman.</x-card>
        @endforelse
    </div>

    <div class="mt-4">{{ $announcements->links() }}</div>

    {{-- Form Modal --}}
    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/50 sm:items-center sm:p-4" role="dialog">
            <div class="relative max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-t-2xl bg-white shadow-xl sm:rounded-2xl">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <h2 class="text-lg font-semibold text-slate-900">{{ $editingId ? 'Ubah Pengumuman' : 'Buat Pengumuman' }}</h2>
                    <button type="button" wire:click="$set('showForm', false)" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100"><x-icon name="x" /></button>
                </div>
                <form wire:submit="save" class="space-y-4 px-5 py-4">
                    <x-input label="Judul" name="title" wire:model="title" required />
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Isi Pengumuman</label>
                        <textarea wire:model="content" rows="5" required
                            class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-2 focus:outline-teal-600"></textarea>
                        @error('content') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Target</label>
                            <select wire:model.live="targetType"
                                class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:outline-2 focus:outline-teal-600">
                                @foreach ($targetOptions as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        @if ($targetType === 'role')
                            <x-select label="Peran" name="targetValue" wire:model="targetValue" :options="$roleOptions" placeholder="Pilih peran" required />
                        @elseif ($targetType === 'class')
                            <x-select label="Rombel" name="targetValue" wire:model="targetValue" :options="$classOptions" placeholder="Pilih rombel" required />
                        @endif
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Tanggal Publikasi</label>
                        <input type="datetime-local" wire:model="publishedAt"
                            class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-2 focus:outline-teal-600">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <x-button variant="secondary" wire:click="$set('showForm', false)">Batal</x-button>
                        <x-button type="submit">{{ $editingId ? 'Simpan' : 'Terbitkan' }}</x-button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
