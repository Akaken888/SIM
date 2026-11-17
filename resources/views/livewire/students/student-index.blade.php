<div>
    <x-page-header title="Data Siswa" description="Kelola data siswa, wali, dan penempatan rombel.">
        <x-slot:actions>
            @can('create', \App\Models\Student::class)
                <x-button wire:click="create"><x-icon name="plus" /> Tambah Siswa</x-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    {{-- Filters --}}
    <div class="mb-4 grid gap-3 sm:grid-cols-3">
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute top-2.5 left-3 text-slate-400" />
            <input type="search" wire:model.live.debounce.400ms="search" placeholder="Cari nama, NIS, NISN…"
                class="block w-full rounded-lg border border-slate-300 bg-white py-2 pr-3 pl-10 text-sm shadow-xs focus:outline-2 focus:outline-teal-600">
        </div>
        <x-select name="classId" wire:model.live="classId" :options="$classOptions" placeholder="Semua rombel (aktif)" />
        <x-select name="status" wire:model.live="status" :options="$statusOptions" placeholder="Semua status" />
    </div>

    <x-card class="overflow-hidden">
        {{-- Desktop --}}
        <div class="hidden overflow-x-auto md:block">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold tracking-wide text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">Nama Siswa</th>
                        <th class="px-4 py-3">NIS</th>
                        <th class="px-4 py-3">Rombel Aktif</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($students as $siswa)
                        @php($activeMember = $siswa->classMembers->where('status', 'aktif')->first())
                        <tr wire:key="stu-{{ $siswa->id }}">
                            <td class="px-4 py-3">
                                <p class="font-medium text-slate-900">{{ $siswa->full_name }}</p>
                                <p class="text-xs text-slate-400">{{ \App\Enums\Gender::tryFrom($siswa->gender)?->label() }}</p>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $siswa->nis }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $activeMember?->schoolClass?->name ?? '-' }}</td>
                            <td class="px-4 py-3">
                                @php($st = \App\Enums\StudentStatus::tryFrom($siswa->status))
                                <x-badge color="{{ $siswa->status === 'aktif' ? 'green' : ($siswa->status === 'lulus' ? 'teal' : 'red') }}">
                                    {{ $st?->label() ?? $siswa->status }}
                                </x-badge>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-end gap-1">
                                    @can('update', $siswa)
                                        <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="edit({{ $siswa->id }})">
                                            <x-icon name="pencil" class="size-4" /> Ubah
                                        </x-button>
                                        <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="openAssignClass({{ $siswa->id }})">
                                            <x-icon name="academic-cap" class="size-4" /> Rombel
                                        </x-button>
                                    @endcan
                                    <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="viewGuardians({{ $siswa->id }})">
                                        <x-icon name="users" class="size-4" /> Wali
                                    </x-button>
                                    @can('delete', $siswa)
                                        <x-button variant="ghost" class="min-h-9 px-2.5 text-red-600"
                                            wire:click="delete({{ $siswa->id }})"
                                            wire:confirm="Hapus data {{ $siswa->full_name }}?">Hapus</x-button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">Tidak ada siswa yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile --}}
        <ul class="divide-y divide-slate-100 md:hidden">
            @forelse ($students as $siswa)
                @php($activeMember = $siswa->classMembers->where('status', 'aktif')->first())
                <li wire:key="stu-m-{{ $siswa->id }}" class="space-y-2 p-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="font-medium text-slate-900">{{ $siswa->full_name }}</p>
                            <p class="font-mono text-xs text-slate-500">{{ $siswa->nis }}</p>
                        </div>
                        @php($st = \App\Enums\StudentStatus::tryFrom($siswa->status))
                        <x-badge color="{{ $siswa->status === 'aktif' ? 'green' : ($siswa->status === 'lulus' ? 'teal' : 'red') }}">
                            {{ $st?->label() ?? $siswa->status }}
                        </x-badge>
                    </div>
                    <p class="text-sm text-slate-600">Rombel: {{ $activeMember?->schoolClass?->name ?? '-' }}</p>
                    <div class="flex flex-wrap gap-1">
                        @can('update', $siswa)
                            <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="edit({{ $siswa->id }})">
                                <x-icon name="pencil" class="size-4" /> Ubah
                            </x-button>
                        @endcan
                        <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="viewGuardians({{ $siswa->id }})">
                            <x-icon name="users" class="size-4" /> Wali
                        </x-button>
                        @can('delete', $siswa)
                            <x-button variant="ghost" class="min-h-9 px-2.5 text-red-600"
                                wire:click="delete({{ $siswa->id }})"
                                wire:confirm="Hapus data {{ $siswa->full_name }}?">Hapus</x-button>
                        @endcan
                    </div>
                </li>
            @empty
                <li class="p-8 text-center text-sm text-slate-500">Tidak ada siswa yang cocok.</li>
            @endforelse
        </ul>
    </x-card>

    <div class="mt-4">{{ $students->links() }}</div>

    {{-- Form Siswa --}}
    <x-modal wire:model="showForm" :title="$form->studentId ? 'Ubah Data Siswa' : 'Tambah Siswa'" max-width="max-w-2xl">
        <form wire:submit="save" class="space-y-4">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <x-input label="Nama Lengkap" name="form.full_name" wire:model="form.full_name" required />
                </div>
                <x-input label="NIS" name="form.nis" wire:model="form.nis" hint="Nomor Induk Siswa" required />
                <x-input label="NISN" name="form.nisn" wire:model="form.nisn" hint="10 digit (opsional)" />
                <x-select label="Jenis Kelamin" name="form.gender" wire:model="form.gender" :options="$genderOptions" placeholder="Pilih" required />
                <x-input label="Agama" name="form.religion" wire:model="form.religion" />
                <x-input label="Tempat Lahir" name="form.birth_place" wire:model="form.birth_place" />
                <x-input label="Tanggal Lahir" name="form.birth_date" type="date" wire:model="form.birth_date" />
                <x-input label="No. HP" name="form.phone" wire:model="form.phone" />
                <x-input label="Tanggal Masuk" name="form.enrollment_date" type="date" wire:model="form.enrollment_date" required />
                <x-select label="Status" name="form.status" wire:model="form.status" :options="$statusOptions" placeholder="Pilih" required />
                <x-input label="Asal Sekolah" name="form.previous_school" wire:model="form.previous_school" hint="SMP asal (opsional)" />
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

    {{-- Panel Data Wali --}}
    @if ($viewingStudent)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/50 sm:items-center sm:p-4" role="dialog">
            <div class="relative max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-t-2xl bg-white shadow-xl sm:rounded-2xl">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <h2 class="text-lg font-semibold text-slate-900">Data Wali — {{ $viewingStudent->full_name }}</h2>
                    <button type="button" wire:click="closeGuardians" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100">
                        <x-icon name="x" />
                    </button>
                </div>
                <div class="px-5 py-4">
                    @if ($viewingStudent->guardians->isEmpty())
                        <p class="text-sm text-slate-500">Belum ada data wali.</p>
                    @else
                        <div class="mb-4 space-y-3">
                            @foreach ($viewingStudent->guardians as $wali)
                                <div wire:key="wali-{{ $wali->id }}" class="flex items-start justify-between gap-3 rounded-lg border border-slate-200 p-3">
                                    <div>
                                        <p class="font-medium text-slate-900">{{ $wali->name }}</p>
                                        <p class="text-xs text-slate-500">{{ \App\Enums\GuardianRelationship::tryFrom($wali->relationship)?->label() ?? $wali->relationship }} · {{ $wali->phone }}</p>
                                        @if ($wali->occupation) <p class="text-xs text-slate-500">{{ $wali->occupation }}</p> @endif
                                    </div>
                                    @can('manageGuardians', $viewingStudent)
                                        <div class="flex gap-1">
                                            <x-button variant="ghost" class="min-h-8 px-2" wire:click="editGuardian({{ $wali->id }})">
                                                <x-icon name="pencil" class="size-4" />
                                            </x-button>
                                            <x-button variant="ghost" class="min-h-8 px-2 text-red-600"
                                                wire:click="deleteGuardian({{ $wali->id }})"
                                                wire:confirm="Hapus data wali {{ $wali->name }}?">
                                                <x-icon name="x" class="size-4" />
                                            </x-button>
                                        </div>
                                    @endcan
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @can('manageGuardians', $viewingStudent)
                        @if (! $showGuardianForm)
                            <x-button variant="secondary" wire:click="createGuardian">
                                <x-icon name="plus" /> Tambah Wali
                            </x-button>
                        @else
                            <form wire:submit="saveGuardian" class="mt-2 space-y-3 rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <p class="text-sm font-semibold text-slate-700">{{ $editingGuardianId ? 'Ubah' : 'Tambah' }} Data Wali</p>
                                <x-input label="Nama" name="guardianName" wire:model="guardianName" required />
                                <x-select label="Hubungan" name="guardianRelationship" wire:model="guardianRelationship"
                                    :options="$guardianRelationshipOptions" placeholder="Pilih" required />
                                <x-input label="No. HP" name="guardianPhone" wire:model="guardianPhone" required />
                                <x-input label="Email" name="guardianEmail" type="email" wire:model="guardianEmail" />
                                <x-input label="Pekerjaan" name="guardianOccupation" wire:model="guardianOccupation" />
                                <x-input label="Alamat" name="guardianAddress" wire:model="guardianAddress" />
                                <div class="flex gap-2">
                                    <x-button type="submit">Simpan</x-button>
                                    <x-button variant="secondary" wire:click="$set('showGuardianForm', false)">Batal</x-button>
                                </div>
                            </form>
                        @endif
                    @endcan
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Assign Rombel --}}
    @if ($showAssignClass)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4" role="dialog">
            <div class="w-full max-w-md rounded-2xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <h2 class="text-lg font-semibold text-slate-900">Tempatkan ke Rombel</h2>
                    <button type="button" wire:click="$set('showAssignClass', false)" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100">
                        <x-icon name="x" />
                    </button>
                </div>
                <form wire:submit="saveAssignClass" class="space-y-4 px-5 py-4">
                    <x-select label="Rombongan Belajar" name="assignClassId" wire:model="assignClassId"
                        :options="$allClassOptions" placeholder="Pilih rombel" required />
                    <x-input label="Tanggal Masuk" name="assignJoinedAt" type="date" wire:model="assignJoinedAt" required />
                    <p class="text-xs text-slate-500">Keanggotaan aktif sebelumnya di tahun ajaran yang sama akan dinonaktifkan otomatis.</p>
                    <div class="flex justify-end gap-2">
                        <x-button variant="secondary" wire:click="$set('showAssignClass', false)">Batal</x-button>
                        <x-button type="submit">Simpan</x-button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
