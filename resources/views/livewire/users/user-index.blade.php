<div>
    <x-page-header title="Manajemen Pengguna" description="Kelola akun, peran, dan password pengguna.">
        <x-slot:actions>
            <x-button wire:click="create"><x-icon name="plus" /> Tambah Pengguna</x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- Filters --}}
    <div class="mb-4 grid gap-3 sm:grid-cols-3">
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute top-2.5 left-3 text-slate-400" />
            <input
                type="search"
                wire:model.live.debounce.400ms="search"
                placeholder="Cari nama, username, email…"
                aria-label="Cari pengguna"
                class="block w-full rounded-lg border border-slate-300 bg-white py-2 pr-3 pl-10 text-base shadow-xs focus:outline-2 focus:outline-teal-600 sm:text-sm"
            >
        </div>
        <x-select name="role" wire:model.live="role" :options="$roleOptions" placeholder="Semua peran" aria-label="Filter peran" />
        <x-select name="status" wire:model.live="status" :options="['active' => 'Aktif', 'inactive' => 'Nonaktif']" placeholder="Semua status" aria-label="Filter status" />
    </div>

    <x-card class="overflow-hidden">
        {{-- Desktop table --}}
        <div class="hidden overflow-x-auto md:block">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold tracking-wide text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Username</th>
                        <th class="px-4 py-3">Peran</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Login Terakhir</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr wire:key="user-row-{{ $user->id }}">
                            <td class="px-4 py-3">
                                <p class="font-medium text-slate-900">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $user->email ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $user->username }}</td>
                            <td class="px-4 py-3">{{ $user->roleLabels() }}</td>
                            <td class="px-4 py-3">
                                <x-badge :color="$user->is_active ? 'green' : 'red'">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ \App\Support\Format::dateTime($user->last_login_at) }}</td>
                            <td class="px-4 py-3">
                                @include('livewire.users.partials.row-actions')
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Tidak ada pengguna yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile list --}}
        <ul class="divide-y divide-slate-100 md:hidden">
            @forelse ($users as $user)
                <li wire:key="user-card-{{ $user->id }}" class="space-y-2 p-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="font-medium text-slate-900">{{ $user->name }}</p>
                            <p class="font-mono text-xs text-slate-500">{{ $user->username }}</p>
                        </div>
                        <x-badge :color="$user->is_active ? 'green' : 'red'">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                    </div>
                    <p class="text-sm text-slate-600">{{ $user->roleLabels() }}</p>
                    @include('livewire.users.partials.row-actions')
                </li>
            @empty
                <li class="p-8 text-center text-sm text-slate-500">Tidak ada pengguna yang cocok.</li>
            @endforelse
        </ul>
    </x-card>

    <div class="mt-4">{{ $users->links() }}</div>

    {{-- Create / edit form --}}
    <x-modal wire:model="showForm" :title="$form->userId ? 'Ubah Pengguna' : 'Tambah Pengguna'">
        <form wire:submit="save" class="space-y-4">
            <x-input label="Nama Lengkap" name="form.name" wire:model="form.name" required />
            <x-input label="Username" name="form.username" wire:model="form.username" hint="Untuk siswa gunakan NIS, untuk guru gunakan NIP." required />
            <x-input label="Email (opsional)" name="form.email" type="email" wire:model="form.email" />

            <fieldset>
                <legend class="mb-2 text-sm font-medium text-slate-700">Peran</legend>
                <div class="grid grid-cols-2 gap-2">
                    @foreach ($assignableRoleOptions as $value => $label)
                        <label wire:key="role-option-{{ $value }}" class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm has-checked:border-teal-500 has-checked:bg-teal-50">
                            <input type="checkbox" value="{{ $value }}" wire:model="form.roles" class="size-4 rounded border-slate-300 text-teal-700">
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
                <p class="mt-2 text-xs text-slate-500">Peran Wali Kelas diberikan otomatis saat guru ditetapkan sebagai wali rombel.</p>
                @error('form.roles') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                @error('form.roles.*') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </fieldset>

            @unless ($form->userId)
                <p class="rounded-lg bg-slate-50 p-3 text-sm text-slate-600">Password sementara akan dibuat otomatis dan wajib diganti saat pengguna pertama kali masuk.</p>
            @endunless

            <div class="flex justify-end gap-2 pt-2">
                <x-button variant="secondary" x-on:click="show = false">Batal</x-button>
                <x-button type="submit">Simpan</x-button>
            </div>
        </form>
    </x-modal>

    {{-- Temporary password, shown once --}}
    @if ($issuedCredentials)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4" role="dialog" aria-modal="true">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h2 class="text-lg font-semibold text-slate-900">Password Sementara</h2>
                <p class="mt-1 text-sm text-slate-600">Berikan data berikut kepada <strong>{{ $issuedCredentials['name'] }}</strong>. Password ini hanya ditampilkan sekali dan wajib diganti saat pertama masuk.</p>

                <dl class="mt-4 space-y-2 rounded-xl bg-slate-50 p-4">
                    <div class="flex justify-between gap-4">
                        <dt class="text-sm text-slate-500">Username</dt>
                        <dd class="font-mono font-semibold">{{ $issuedCredentials['username'] }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-sm text-slate-500">Password</dt>
                        <dd class="font-mono text-lg font-semibold tracking-wider text-teal-800">{{ $issuedCredentials['password'] }}</dd>
                    </div>
                </dl>

                <div class="mt-5 flex justify-end">
                    <x-button wire:click="closeCredentials">Sudah dicatat</x-button>
                </div>
            </div>
        </div>
    @endif
</div>
