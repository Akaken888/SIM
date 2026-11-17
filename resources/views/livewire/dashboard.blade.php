<div>
    <x-page-header :title="'Selamat datang, '.auth()->user()->name" :description="\App\Support\Format::longDate(now())" />

    @php($st = $stats)

    {{-- ════════ ADMIN / KEPSEK / TU ════════ --}}
    @if ($canSeeAll)
        {{-- Stat cards --}}
        <div class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
            {{-- Siswa --}}
            <x-card class="p-4">
                <p class="text-xs font-medium tracking-wide text-slate-500 uppercase">Siswa Aktif</p>
                <p class="mt-1 text-2xl font-bold text-teal-700">{{ $st['students'] ?? 0 }}</p>
            </x-card>
            {{-- Guru --}}
            <x-card class="p-4">
                <p class="text-xs font-medium tracking-wide text-slate-500 uppercase">Guru</p>
                <p class="mt-1 text-2xl font-bold text-teal-700">{{ $st['employees'] ?? 0 }}</p>
                <p class="text-xs text-slate-400">+ {{ $st['staff'] ?? 0 }} tendik</p>
            </x-card>
            {{-- Rombel --}}
            <x-card class="p-4">
                <p class="text-xs font-medium tracking-wide text-slate-500 uppercase">Rombel Aktif</p>
                <p class="mt-1 text-2xl font-bold text-teal-700">{{ $st['classes'] ?? 0 }}</p>
            </x-card>
            {{-- Pendapatan --}}
            <x-card class="p-4">
                <p class="text-xs font-medium tracking-wide text-slate-500 uppercase">Pemasukan Bulan Ini</p>
                <p class="mt-1 text-2xl font-bold text-green-700">Rp {{ number_format($st['bills_revenue'] ?? 0, 0, ',', '.') }}</p>
            </x-card>
        </div>

        {{-- Keuangan + Absensi hari ini --}}
        <div class="mb-6 grid gap-4 lg:grid-cols-2">
            {{-- SPP bulan ini --}}
            <x-card class="p-5">
                <h3 class="mb-3 flex items-center gap-2 text-sm font-semibold text-slate-700">
                    <x-icon name="money" class="size-5 text-teal-700" /> Tagihan SPP Bulan Ini
                </h3>
                @if (($st['bills_total'] ?? 0) > 0)
                    @php($pct = round(($st['bills_paid'] / $st['bills_total']) * 100))
                    <div class="mb-2 flex justify-between text-sm">
                        <span class="text-green-700 font-medium">{{ $st['bills_paid'] }} lunas</span>
                        <span class="text-red-600 font-medium">{{ $st['bills_unpaid'] }} belum</span>
                    </div>
                    <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-green-500 transition-all" style="width: {{ $pct }}%"></div>
                    </div>
                    <p class="mt-1.5 text-center text-xs text-slate-500">{{ $pct }}% dari {{ $st['bills_total'] }} tagihan</p>
                @else
                    <p class="text-sm text-slate-500">Belum ada tagihan bulan ini.</p>
                @endif
            </x-card>

            {{-- Absensi hari ini --}}
            <x-card class="p-5">
                <h3 class="mb-3 flex items-center gap-2 text-sm font-semibold text-slate-700">
                    <x-icon name="check-circle" class="size-5 text-teal-700" /> Kehadiran Hari Ini
                </h3>
                @php($att = $st['att_today'] ?? [])
                <div class="grid grid-cols-4 gap-2 text-center">
                    <div class="rounded-lg bg-green-50 p-2">
                        <p class="text-lg font-bold text-green-700">{{ $att['hadir'] ?? 0 }}</p>
                        <p class="text-xs text-slate-500">Hadir</p>
                    </div>
                    <div class="rounded-lg bg-amber-50 p-2">
                        <p class="text-lg font-bold text-amber-700">{{ $att['sakit'] ?? 0 }}</p>
                        <p class="text-xs text-slate-500">Sakit</p>
                    </div>
                    <div class="rounded-lg bg-teal-50 p-2">
                        <p class="text-lg font-bold text-teal-700">{{ $att['izin'] ?? 0 }}</p>
                        <p class="text-xs text-slate-500">Izin</p>
                    </div>
                    <div class="rounded-lg bg-red-50 p-2">
                        <p class="text-lg font-bold text-red-700">{{ $att['alpa'] ?? 0 }}</p>
                        <p class="text-xs text-slate-500">Alpa</p>
                    </div>
                </div>
                @if (array_sum($att) === 0)
                    <p class="mt-3 text-center text-xs text-slate-400">Belum ada absensi diinput hari ini.</p>
                @endif
            </x-card>
        </div>

    {{-- ════════ GURU ════════ --}}
    @elseif ($isGuru)
        <div class="mb-6 grid gap-4 lg:grid-cols-2">
            {{-- Jadwal hari ini --}}
            <x-card class="p-5">
                <h3 class="mb-3 flex items-center gap-2 text-sm font-semibold text-slate-700">
                    <x-icon name="calendar" class="size-5 text-teal-700" /> Jadwal Mengajar Hari Ini
                </h3>
                @if (($st['today_schedule'] ?? collect())->isNotEmpty())
                    <ul class="space-y-2">
                        @foreach ($st['today_schedule'] as $sch)
                            <li wire:key="sch-{{ $sch->id }}" class="flex items-center gap-3 rounded-lg bg-slate-50 px-3 py-2">
                                <span class="text-xs font-mono text-slate-500 w-16 shrink-0">
                                    {{ \Illuminate\Support\Carbon::parse($sch->timeSlot->start_time)->format('H:i') }}
                                </span>
                                <span class="font-medium text-sm text-slate-800">{{ $sch->subject->name }}</span>
                                <span class="ml-auto text-xs text-slate-500">{{ $sch->schoolClass->name }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-slate-500">Tidak ada jadwal mengajar hari ini.</p>
                @endif
            </x-card>

            {{-- Tugas belum dinilai --}}
            <x-card class="p-5">
                <h3 class="mb-3 flex items-center gap-2 text-sm font-semibold text-slate-700">
                    <x-icon name="pencil" class="size-5 text-teal-700" /> Pengumpulan Belum Dinilai
                </h3>
                @if (($st['ungraded'] ?? collect())->isNotEmpty())
                    <ul class="space-y-2">
                        @foreach ($st['ungraded'] as $sub)
                            <li wire:key="ungr-{{ $sub->id }}" class="flex items-center justify-between gap-2 rounded-lg bg-amber-50 px-3 py-2">
                                <div>
                                    <p class="text-sm font-medium text-slate-800">{{ $sub->student->full_name }}</p>
                                    <p class="text-xs text-slate-500">{{ $sub->assignment->title }}</p>
                                </div>
                                <a href="{{ route('lms.index') }}" class="text-xs text-teal-700 hover:underline">Nilai →</a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-slate-500">Tidak ada tugas yang perlu dinilai.</p>
                @endif
            </x-card>
        </div>

    {{-- ════════ SISWA ════════ --}}
    @elseif ($isSiswa)
        <div class="mb-6 grid gap-4 lg:grid-cols-2">
            {{-- Tagihan belum dibayar --}}
            <x-card class="p-5">
                <h3 class="mb-3 flex items-center gap-2 text-sm font-semibold text-slate-700">
                    <x-icon name="money" class="size-5 text-teal-700" /> Tagihan Belum Dibayar
                </h3>
                @if (($st['student_bills'] ?? collect())->isNotEmpty())
                    <ul class="space-y-2">
                        @foreach ($st['student_bills'] as $bill)
                            <li wire:key="sb-{{ $bill->id }}" class="flex items-center justify-between gap-2 rounded-lg bg-red-50 px-3 py-2">
                                <div>
                                    <p class="text-sm font-medium text-slate-800">{{ $bill->feeType->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $bill->monthLabel() ?: $bill->academicYear->year }}</p>
                                </div>
                                <span class="text-sm font-semibold text-red-600">Rp {{ number_format($bill->amount, 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <p class="mt-3 text-right text-sm font-semibold text-red-700">Total: Rp {{ number_format($st['student_bills_total'] ?? 0, 0, ',', '.') }}</p>
                @else
                    <p class="text-sm text-green-600">✓ Tidak ada tagihan tertunggak.</p>
                @endif
            </x-card>

            {{-- Jadwal hari ini --}}
            <x-card class="p-5">
                <h3 class="mb-3 flex items-center gap-2 text-sm font-semibold text-slate-700">
                    <x-icon name="calendar" class="size-5 text-teal-700" /> Jadwal Hari Ini
                </h3>
                @if (($st['student_schedule'] ?? collect())->isNotEmpty())
                    <ul class="space-y-2">
                        @foreach ($st['student_schedule'] as $sch)
                            <li wire:key="ssch-{{ $sch->id }}" class="flex items-center gap-3 rounded-lg bg-slate-50 px-3 py-2">
                                <span class="text-xs font-mono text-slate-500 w-16 shrink-0">
                                    {{ \Illuminate\Support\Carbon::parse($sch->timeSlot->start_time)->format('H:i') }}
                                </span>
                                <span class="font-medium text-sm text-slate-800">{{ $sch->subject->name }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-slate-500">Tidak ada jadwal hari ini.</p>
                @endif
            </x-card>
        </div>

        {{-- Kehadiran bulan ini --}}
        @php($sa = $st['student_attendance'] ?? [])
        @if (array_sum($sa) > 0)
            <x-card class="mb-6 p-5">
                <h3 class="mb-3 text-sm font-semibold text-slate-700">Rekap Kehadiran Bulan Ini</h3>
                <div class="grid grid-cols-4 gap-2 text-center max-w-md">
                    <div class="rounded-lg bg-green-50 p-2"><p class="text-lg font-bold text-green-700">{{ $sa['hadir'] ?? 0 }}</p><p class="text-xs text-slate-500">Hadir</p></div>
                    <div class="rounded-lg bg-amber-50 p-2"><p class="text-lg font-bold text-amber-700">{{ $sa['sakit'] ?? 0 }}</p><p class="text-xs text-slate-500">Sakit</p></div>
                    <div class="rounded-lg bg-teal-50 p-2"><p class="text-lg font-bold text-teal-700">{{ $sa['izin'] ?? 0 }}</p><p class="text-xs text-slate-500">Izin</p></div>
                    <div class="rounded-lg bg-red-50 p-2"><p class="text-lg font-bold text-red-700">{{ $sa['alpa'] ?? 0 }}</p><p class="text-xs text-slate-500">Alpa</p></div>
                </div>
            </x-card>
        @endif
    @endif

    {{-- ════════ PENGUMUMAN TERBARU (semua role) ════════ --}}
    @if (($st['announcements'] ?? collect())->isNotEmpty())
        <h2 class="mb-3 text-sm font-semibold tracking-wide text-slate-500 uppercase">Pengumuman Terbaru</h2>
        <div class="mb-6 space-y-3">
            @foreach ($st['announcements'] as $ann)
                <x-card wire:key="ann-{{ $ann->id }}" class="p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="font-semibold text-slate-900">{{ $ann->title }}</h3>
                            <p class="mt-1 text-sm text-slate-600">{{ Str::limit($ann->content, 150) }}</p>
                        </div>
                        <span class="shrink-0 text-xs text-slate-400">{{ \App\Support\Format::date($ann->published_at) }}</span>
                    </div>
                </x-card>
            @endforeach
        </div>
    @endif

    {{-- ════════ MENU CEPAT ════════ --}}
    @if ($shortcuts->isNotEmpty())
        <h2 class="mb-3 text-sm font-semibold tracking-wide text-slate-500 uppercase">Menu Cepat</h2>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($shortcuts as $shortcut)
                <a href="{{ route($shortcut['route']) }}" wire:navigate wire:key="sc-{{ $shortcut['route'] }}"
                    class="flex flex-col items-start gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-xs transition hover:border-teal-300 hover:shadow-sm">
                    <span class="rounded-lg bg-teal-50 p-2 text-teal-700"><x-icon :name="$shortcut['icon']" class="size-6" /></span>
                    <span class="text-sm font-medium text-slate-800">{{ $shortcut['label'] }}</span>
                </a>
            @endforeach
        </div>
    @endif
</div>
