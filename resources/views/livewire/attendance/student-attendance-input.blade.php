<div>
    <x-page-header title="Input Absensi Siswa" description="Isi kehadiran siswa per rombel per hari." />

    {{-- Pilih Rombel & Tanggal --}}
    <x-card class="mb-6 p-5">
        <div class="grid gap-4 sm:grid-cols-3">
            <x-select
                label="Rombongan Belajar"
                name="classId"
                wire:model.live="classId"
                :options="$classOptions"
                placeholder="Pilih rombel..."
            />
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Tanggal</label>
                <input
                    type="date"
                    wire:model.live="date"
                    class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-xs focus:outline-2 focus:outline-teal-600"
                >
            </div>
            @if ($selectedClass && $date)
                <div class="flex items-end">
                    <p class="text-sm text-slate-600">
                        <span class="font-semibold text-teal-800">{{ $selectedClass->name }}</span><br>
                        {{ $dateFormatted }}
                    </p>
                </div>
            @endif
        </div>
    </x-card>

    @if ($classId && count($rows) === 0)
        <x-card class="p-8 text-center text-slate-500">
            Tidak ada siswa aktif di rombel ini.
        </x-card>
    @elseif (count($rows) > 0)
        <form wire:submit="save">
            <x-card class="overflow-hidden">
                {{-- Desktop --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold tracking-wide text-slate-600 uppercase">
                            <tr>
                                <th class="px-4 py-3 w-8">#</th>
                                <th class="px-4 py-3">Nama Siswa</th>
                                <th class="px-4 py-3">NIS</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($rows as $studentId => $row)
                                @php($no = $loop->iteration)
                                <tr wire:key="row-{{ $studentId }}">
                                    <td class="px-4 py-2.5 text-slate-400 text-xs">{{ $no }}</td>
                                    <td class="px-4 py-2.5 font-medium text-slate-900">{{ $row['name'] }}</td>
                                    <td class="px-4 py-2.5 font-mono text-xs text-slate-500">{{ $row['nis'] }}</td>
                                    <td class="px-4 py-2.5">
                                        <div class="flex gap-1.5 flex-wrap">
                                            @foreach ($statusOptions as $value => $label)
                                                @php($isChecked = $rows[$studentId]['status'] === $value)
                                                <button type="button"
                                                    wire:key="opt-{{ $studentId }}-{{ $value }}"
                                                    wire:click="$set('rows.{{ $studentId }}.status', '{{ $value }}')"
                                                    @class([
                                                        'rounded-lg border px-2.5 py-1 text-xs font-medium transition cursor-pointer',
                                                        'border-green-500 bg-green-50 text-green-800' => $isChecked && $value === 'hadir',
                                                        'border-amber-400 bg-amber-50 text-amber-800' => $isChecked && $value === 'sakit',
                                                        'border-teal-500 bg-teal-50 text-teal-800' => $isChecked && $value === 'izin',
                                                        'border-red-400 bg-red-50 text-red-700' => $isChecked && $value === 'alpa',
                                                        'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' => !$isChecked,
                                                    ])
                                                >{{ $label }}</button>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-4 py-2.5">
                                        <input
                                            type="text"
                                            wire:model.blur="rows.{{ $studentId }}.notes"
                                            placeholder="Catatan..."
                                            class="w-full rounded-lg border border-slate-200 bg-white px-2 py-1 text-sm focus:border-teal-400 focus:outline-none"
                                        >
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile cards --}}
                <ul class="divide-y divide-slate-100 md:hidden">
                    @foreach ($rows as $studentId => $row)
                        <li wire:key="card-{{ $studentId }}" class="p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-slate-900">{{ $row['name'] }}</p>
                                    <p class="font-mono text-xs text-slate-500">{{ $row['nis'] }}</p>
                                </div>
                            </div>
                            <div class="flex gap-1.5 flex-wrap">
                                @foreach ($statusOptions as $value => $label)
                                    @php($isChecked = $rows[$studentId]['status'] === $value)
                                    <button type="button"
                                        wire:key="m-opt-{{ $studentId }}-{{ $value }}"
                                        wire:click="$set('rows.{{ $studentId }}.status', '{{ $value }}')"
                                        @class([
                                            'rounded-lg border px-3 py-1.5 text-sm font-medium transition cursor-pointer',
                                            'border-green-500 bg-green-50 text-green-800' => $isChecked && $value === 'hadir',
                                            'border-amber-400 bg-amber-50 text-amber-800' => $isChecked && $value === 'sakit',
                                            'border-teal-500 bg-teal-50 text-teal-800' => $isChecked && $value === 'izin',
                                            'border-red-400 bg-red-50 text-red-700' => $isChecked && $value === 'alpa',
                                            'border-slate-200 bg-white text-slate-600' => !$isChecked,
                                        ])
                                    >{{ $label }}</button>
                                @endforeach
                            </div>
                            <input type="text" wire:model.blur="rows.{{ $studentId }}.notes"
                                placeholder="Catatan..."
                                class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm focus:border-teal-400 focus:outline-none">
                        </li>
                    @endforeach
                </ul>
            </x-card>

            <div class="mt-4 flex justify-end gap-3">
                <p class="self-center text-sm text-slate-500">{{ count($rows) }} siswa</p>
                <x-button type="submit">
                    <x-icon name="check-circle" /> Simpan Absensi
                </x-button>
            </div>
        </form>
    @else
        <x-card class="p-8 text-center text-slate-500">
            Pilih rombel dan tanggal untuk mulai mengisi absensi.
        </x-card>
    @endif
</div>
