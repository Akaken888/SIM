<div>
    <x-page-header title="Guru & Pegawai" description="Kelola data guru dan tenaga kependidikan.">
        <x-slot:actions>
            @can('create', \App\Models\Employee::class)
                <x-button wire:click="create"><x-icon name="plus" /> Tambah Pegawai</x-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    {{-- Filters --}}
    <div class="mb-4 grid gap-3 sm:grid-cols-3">
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute top-2.5 left-3 text-slate-400" />
            <input type="search" wire:model.live.debounce.400ms="search" placeholder="Cari nama, NIP, NUPTK…"
                class="block w-full rounded-lg border border-slate-300 bg-white py-2 pr-3 pl-10 text-sm shadow-xs focus:outline-2 focus:outline-teal-600">
        </div>
        <x-select name="position" wire:model.live="position" :options="$positionOptions" placeholder="Semua jabatan" />
        <x-select name="employmentStatus" wire:model.live="employmentStatus" :options="$employmentStatusOptions" placeholder="Semua status kepegawaian" />
    </div>

    <x-card class="overflow-hidden">
        {{-- Desktop --}}
        <div class="hidden overflow-x-auto md:block">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold tracking-wide text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">Nama Lengkap</th>
                        <th class="px-4 py-3">NIP / NUPTK</th>
                        <th class="px-4 py-3">Jabatan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">HP</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($employees as $emp)
                        <tr wire:key="emp-{{ $emp->id }}">
                            <td class="px-4 py-3">
                                <p class="font-medium text-slate-900">{{ $emp->full_name }}</p>
                                <p class="text-xs text-slate-400">{{ \App\Enums\Gender::tryFrom($emp->gender)?->label() }}</p>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs text-slate-600">
                                {{ $emp->nip ?? $emp->nuptk ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <x-badge color="{{ $emp->position === 'guru' ? 'teal' : 'slate' }}">
                                    {{ \App\Enums\EmployeePosition::tryFrom($emp->position)?->label() ?? $emp->position }}
                                </x-badge>
                            </td>
                            <td class="px-4 py-3 text-slate-600">
                                {{ \App\Enums\EmploymentStatus::tryFrom($emp->employment_status)?->label() ?? $emp->employment_status }}
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $emp->phone ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-end gap-1">
                                    @can('update', $emp)
                                        <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="edit({{ $emp->id }})">
                                            <x-icon name="pencil" class="size-4" /> Ubah
                                        </x-button>
                                    @endcan
                                    @can('delete', $emp)
                                        <x-button variant="ghost" class="min-h-9 px-2.5 text-red-600"
                                            wire:click="delete({{ $emp->id }})"
                                            wire:confirm="Hapus data {{ $emp->full_name }}?">
                                            Hapus
                                        </x-button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Tidak ada data yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile --}}
        <ul class="divide-y divide-slate-100 md:hidden">
            @forelse ($employees as $emp)
                <li wire:key="emp-m-{{ $emp->id }}" class="space-y-2 p-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="font-medium text-slate-900">{{ $emp->full_name }}</p>
                            <p class="font-mono text-xs text-slate-500">{{ $emp->nip ?? $emp->nuptk ?? '-' }}</p>
                        </div>
                        <x-badge color="{{ $emp->position === 'guru' ? 'teal' : 'slate' }}">
                            {{ \App\Enums\EmployeePosition::tryFrom($emp->position)?->label() }}
                        </x-badge>
                    </div>
                    <p class="text-sm text-slate-600">{{ \App\Enums\EmploymentStatus::tryFrom($emp->employment_status)?->label() }}</p>
                    <div class="flex gap-1">
                        @can('update', $emp)
                            <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="edit({{ $emp->id }})">
                                <x-icon name="pencil" class="size-4" /> Ubah
                            </x-button>
                        @endcan
                        @can('delete', $emp)
                            <x-button variant="ghost" class="min-h-9 px-2.5 text-red-600"
                                wire:click="delete({{ $emp->id }})"
                                wire:confirm="Hapus data {{ $emp->full_name }}?">Hapus</x-button>
                        @endcan
                    </div>
                </li>
            @empty
                <li class="p-8 text-center text-sm text-slate-500">Tidak ada data yang cocok.</li>
            @endforelse
        </ul>
    </x-card>

    <div class="mt-4">{{ $employees->links() }}</div>

    {{-- Form Modal --}}
    <x-modal wire:model="showForm" :title="$form->employeeId ? 'Ubah Data Pegawai' : 'Tambah Pegawai'" max-width="max-w-2xl">
        <form wire:submit="save" class="space-y-4">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <x-input label="Nama Lengkap" name="form.full_name" wire:model="form.full_name" required />
                </div>
                <x-select label="Jenis Kelamin" name="form.gender" wire:model="form.gender" :options="$genderOptions" placeholder="Pilih" required />
                <x-select label="Jabatan" name="form.position" wire:model="form.position" :options="$positionOptions" placeholder="Pilih" required />
                <x-input label="NIP" name="form.nip" wire:model="form.nip" hint="18 digit (opsional)" />
                <x-input label="NUPTK" name="form.nuptk" wire:model="form.nuptk" hint="16 digit (opsional)" />
                <x-input label="Tempat Lahir" name="form.birth_place" wire:model="form.birth_place" />
                <x-input label="Tanggal Lahir" name="form.birth_date" type="date" wire:model="form.birth_date" />
                <x-input label="Agama" name="form.religion" wire:model="form.religion" />
                <x-input label="No. HP" name="form.phone" wire:model="form.phone" />
                <x-input label="Email" name="form.email" type="email" wire:model="form.email" />
                <x-select label="Status Kepegawaian" name="form.employment_status" wire:model="form.employment_status" :options="$employmentStatusOptions" placeholder="Pilih" required />
                <x-input label="Tanggal Bergabung" name="form.join_date" type="date" wire:model="form.join_date" required />
                <div class="sm:col-span-2">
                    <x-input label="Alamat" name="form.address" wire:model="form.address" />
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <x-button variant="secondary" x-on:click="show = false">Batal</x-button>
                <x-button type="submit">Simpan</x-button>
            </div>
        </form>
    </x-modal>
</div>
