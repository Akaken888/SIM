<div>
    <x-page-header title="Rekap Absensi Siswa" description="Ringkasan kehadiran per rombel per bulan." />

    {{-- Filter --}}
    <x-card class="mb-6 p-5">
        <div class="grid gap-4 sm:grid-cols-4">
            <x-select label="Rombel" name="classId" wire:model.live="classId"
                :options="$classOptions" placeholder="Pilih rombel..." />
            <x-select label="Bulan" name="month" wire:model.live="month" :options="$monthOptions" />
            <x-select label="Tahun" name="year" wire:model.live="year" :options="$yearOptions" />
            @if ($selectedClass)
                <div class="flex items-end">
                    <p class="text-sm text-slate-600">
                        <span class="font-semibold text-teal-800">{{ $selectedClass->name }}</span>
                        — {{ $monthLabel }}
                    </p>
                </div>
            @endif
        </div>
    </x-card>

    @if (! $classId)
        <x-card class="p-8 text-center text-slate-500">Pilih rombel untuk melihat rekap absensi.</x-card>
    @elseif (empty($recap))
        <x-card class="p-8 text-center text-slate-500">Belum ada data absensi untuk rombel dan bulan ini.</x-card>
    @else
        {{-- Legenda --}}
        <div class="mb-3 flex flex-wrap gap-3 text-xs">
            <span class="flex items-center gap-1"><span class="inline-block size-3 rounded-sm bg-green-200"></span> H = Hadir</span>
            <span class="flex items-center gap-1"><span class="inline-block size-3 rounded-sm bg-amber-200"></span> S = Sakit</span>
            <span class="flex items-center gap-1"><span class="inline-block size-3 rounded-sm bg-teal-200"></span> I = Izin</span>
            <span class="flex items-center gap-1"><span class="inline-block size-3 rounded-sm bg-red-200"></span> A = Alpa</span>
        </div>

        {{-- Tabel rekap (scroll horizontal) --}}
        <x-card class="overflow-x-auto">
            <table class="min-w-full border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-600">
                        <th class="sticky left-0 z-10 bg-slate-50 border border-slate-200 px-3 py-2 text-left font-semibold w-40">Nama Siswa</th>
                        @foreach ($days as $day)
                            <th class="border border-slate-200 px-1.5 py-2 text-center font-medium w-7">{{ $day }}</th>
                        @endforeach
                        <th class="border border-slate-200 px-2 py-2 text-center font-semibold text-green-700 w-8">H</th>
                        <th class="border border-slate-200 px-2 py-2 text-center font-semibold text-amber-700 w-8">S</th>
                        <th class="border border-slate-200 px-2 py-2 text-center font-semibold text-teal-700 w-8">I</th>
                        <th class="border border-slate-200 px-2 py-2 text-center font-semibold text-red-700 w-8">A</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recap as $studentId => $data)
                        <tr wire:key="rec-{{ $studentId }}" class="hover:bg-slate-50">
                            <td class="sticky left-0 z-10 bg-white border border-slate-200 px-3 py-2 font-medium text-slate-900 whitespace-nowrap">
                                {{ $data['name'] }}
                                <span class="block font-mono font-normal text-slate-400 text-[10px]">{{ $data['nis'] }}</span>
                            </td>
                            @foreach ($days as $day)
                                @php($st = $data['days'][$day] ?? null)
                                <td class="border border-slate-100 px-1 py-1.5 text-center"
                                    @class([
                                        'bg-green-50 text-green-700' => $st === 'hadir',
                                        'bg-amber-50 text-amber-700' => $st === 'sakit',
                                        'bg-teal-50 text-teal-700' => $st === 'izin',
                                        'bg-red-50 text-red-700' => $st === 'alpa',
                                    ])>
                                    @if ($st === 'hadir') H
                                    @elseif ($st === 'sakit') S
                                    @elseif ($st === 'izin') I
                                    @elseif ($st === 'alpa') A
                                    @else <span class="text-slate-200">·</span>
                                    @endif
                                </td>
                            @endforeach
                            <td class="border border-slate-100 px-2 py-1.5 text-center font-semibold text-green-700">{{ $data['counts']['hadir'] }}</td>
                            <td class="border border-slate-100 px-2 py-1.5 text-center font-semibold text-amber-700">{{ $data['counts']['sakit'] }}</td>
                            <td class="border border-slate-100 px-2 py-1.5 text-center font-semibold text-teal-700">{{ $data['counts']['izin'] }}</td>
                            <td class="border border-slate-100 px-2 py-1.5 text-center font-semibold text-red-700">{{ $data['counts']['alpa'] }}</td>
                        </tr>
                    @endforeach
                    {{-- Baris total --}}
                    <tr class="bg-slate-100 font-semibold text-slate-700">
                        <td class="sticky left-0 z-10 bg-slate-100 border border-slate-200 px-3 py-2">Total</td>
                        @foreach ($days as $day)
                            <td class="border border-slate-200 px-1 py-2 text-center text-slate-400">-</td>
                        @endforeach
                        <td class="border border-slate-200 px-2 py-2 text-center text-green-700">{{ $totals['hadir'] ?? 0 }}</td>
                        <td class="border border-slate-200 px-2 py-2 text-center text-amber-700">{{ $totals['sakit'] ?? 0 }}</td>
                        <td class="border border-slate-200 px-2 py-2 text-center text-teal-700">{{ $totals['izin'] ?? 0 }}</td>
                        <td class="border border-slate-200 px-2 py-2 text-center text-red-700">{{ $totals['alpa'] ?? 0 }}</td>
                    </tr>
                </tbody>
            </table>
        </x-card>
    @endif
</div>
