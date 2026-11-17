<div>
    <x-page-header title="Rapor Siswa" description="Kelola dan cetak rapor per rombel.">
        <x-slot:actions>
            @if ($classId)
                @can(App\Enums\Permission::ReportCardsManage->value)
                    <x-button variant="secondary" wire:click="calculate"
                        wire:confirm="Hitung ulang nilai akhir semua siswa di rombel ini?">
                        <x-icon name="calculator" /> Hitung Nilai Akhir
                    </x-button>
                @endcan
            @endif
        </x-slot:actions>
    </x-page-header>

    {{-- Filter --}}
    <div class="mb-4 grid gap-3 sm:grid-cols-2">
        <x-select name="classId" wire:model.live="classId" :options="$classOptions" placeholder="Semua rombel" />
        <x-select name="status" wire:model.live="status" :options="$statusOptions" placeholder="Semua status" />
    </div>

    <x-card class="overflow-hidden">
        <div class="hidden overflow-x-auto md:block">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold tracking-wide text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">Siswa</th>
                        <th class="px-4 py-3">Rombel</th>
                        <th class="px-4 py-3">Jumlah Mapel</th>
                        <th class="px-4 py-3">Rata-rata</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($reportCards as $rc)
                        @php
                            $avg = $rc->details->whereNotNull('knowledge_score')->avg('knowledge_score');
                        @endphp
                        <tr wire:key="rc-{{ $rc->id }}">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $rc->student->full_name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $rc->schoolClass?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $rc->details->count() }} mapel</td>
                            <td class="px-4 py-3 font-semibold text-teal-700">
                                {{ $avg !== null ? number_format($avg, 1) : '–' }}
                            </td>
                            <td class="px-4 py-3">
                                @php($st = $rc->status instanceof \App\Enums\ReportCardStatus ? $rc->status : \App\Enums\ReportCardStatus::tryFrom($rc->status))
                                <x-badge :color="$st?->badgeColor() ?? 'slate'">{{ $st?->label() ?? $rc->status }}</x-badge>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-end gap-1">
                                    <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="viewReportCard({{ $rc->id }})">
                                        <x-icon name="clipboard" class="size-4" /> Detail
                                    </x-button>
                                    @if ($rc->status instanceof \App\Enums\ReportCardStatus ? $rc->status === \App\Enums\ReportCardStatus::Draft : $rc->status === 'draft')
                                        @can(App\Enums\Permission::ReportCardsManage->value)
                                            <x-button variant="ghost" class="min-h-9 px-2.5"
                                                wire:click="finalize({{ $rc->id }})"
                                                wire:confirm="Tandai rapor {{ $rc->student->full_name }} sebagai selesai?">
                                                Selesaikan
                                            </x-button>
                                        @endcan
                                    @elseif ($rc->status instanceof \App\Enums\ReportCardStatus ? $rc->status === \App\Enums\ReportCardStatus::Finalized : $rc->status === 'finalized')
                                        @can(App\Enums\Permission::ReportCardsApprove->value)
                                            <x-button variant="ghost" class="min-h-9 px-2.5 text-teal-700"
                                                wire:click="approve({{ $rc->id }})"
                                                wire:confirm="Setujui rapor {{ $rc->student->full_name }}?">
                                                Setujui
                                            </x-button>
                                        @endcan
                                    @endif
                                    @can(App\Enums\Permission::ReportCardsPrint->value)
                                        <a href="{{ route('grades.report-card.print', $rc->id) }}" target="_blank">
                                            <x-button variant="ghost" class="min-h-9 px-2.5">
                                                <x-icon name="printer" class="size-4" /> Cetak
                                            </x-button>
                                        </a>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada data rapor. Pilih rombel lalu klik "Hitung Nilai Akhir".</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile --}}
        <ul class="divide-y divide-slate-100 md:hidden">
            @forelse ($reportCards as $rc)
                @php($st = $rc->status instanceof \App\Enums\ReportCardStatus ? $rc->status : \App\Enums\ReportCardStatus::tryFrom($rc->status))
                <li wire:key="rc-m-{{ $rc->id }}" class="p-4 space-y-2">
                    <div class="flex items-start justify-between gap-2">
                        <p class="font-medium text-slate-900">{{ $rc->student->full_name }}</p>
                        <x-badge :color="$st?->badgeColor() ?? 'slate'">{{ $st?->label() }}</x-badge>
                    </div>
                    <p class="text-sm text-slate-600">{{ $rc->details->count() }} mapel</p>
                    <div class="flex gap-1 flex-wrap">
                        <x-button variant="ghost" class="min-h-9 px-2.5" wire:click="viewReportCard({{ $rc->id }})">
                            <x-icon name="clipboard" class="size-4" /> Detail
                        </x-button>
                        @can(App\Enums\Permission::ReportCardsPrint->value)
                            <a href="{{ route('grades.report-card.print', $rc->id) }}" target="_blank">
                                <x-button variant="ghost" class="min-h-9 px-2.5">
                                    <x-icon name="printer" class="size-4" /> Cetak
                                </x-button>
                            </a>
                        @endcan
                    </div>
                </li>
            @empty
                <li class="p-8 text-center text-sm text-slate-500">Belum ada data rapor.</li>
            @endforelse
        </ul>
    </x-card>

    <div class="mt-4">{{ $reportCards->links() }}</div>

    {{-- Detail / Catatan Modal --}}
    @if ($viewingRc)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/50 sm:items-center sm:p-4" role="dialog">
            <div class="relative max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-t-2xl bg-white shadow-xl sm:rounded-2xl">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Rapor — {{ $viewingRc->student->full_name }}</h2>
                        <p class="text-sm text-slate-500">{{ $viewingRc->schoolClass->name }} · {{ $viewingRc->semester->name }} {{ $viewingRc->semester->academicYear->year ?? '' }}</p>
                    </div>
                    <button type="button" wire:click="$set('viewingId', null)" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100">
                        <x-icon name="x" />
                    </button>
                </div>
                <div class="px-5 py-4 space-y-5">
                    {{-- Nilai Mapel --}}
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold tracking-wide text-slate-600 uppercase">
                            <tr>
                                <th class="px-3 py-2 text-left">Mata Pelajaran</th>
                                <th class="px-3 py-2 text-center">Pengetahuan</th>
                                <th class="px-3 py-2 text-center">Keterampilan</th>
                                <th class="px-3 py-2 text-center">Sikap</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($viewingRc->details->sortBy('subject.name') as $detail)
                                <tr wire:key="det-{{ $detail->id }}">
                                    <td class="px-3 py-2 font-medium text-slate-900">{{ $detail->subject->name }}</td>
                                    <td class="px-3 py-2 text-center">
                                        @if ($detail->knowledge_score !== null)
                                            <span class="font-semibold">{{ number_format($detail->knowledge_score, 1) }}</span>
                                            <span class="ml-1 text-xs text-slate-500">({{ \App\Models\ReportCardDetail::toLetterGrade($detail->knowledge_score) }})</span>
                                        @else
                                            <span class="text-slate-400">–</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 text-center">
                                        @if ($detail->skill_score !== null)
                                            <span class="font-semibold">{{ number_format($detail->skill_score, 1) }}</span>
                                            <span class="ml-1 text-xs text-slate-500">({{ \App\Models\ReportCardDetail::toLetterGrade($detail->skill_score) }})</span>
                                        @else
                                            <span class="text-slate-400">–</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 text-center">
                                        <span class="font-semibold">{{ $detail->attitude_score ?? '–' }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- Catatan wali kelas --}}
                    @can(App\Enums\Permission::ReportCardsManage->value)
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Catatan Wali Kelas</label>
                            <textarea wire:model="homeroomNotes" rows="3"
                                class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-2 focus:outline-teal-600"
                                placeholder="Catatan perkembangan siswa..."></textarea>
                        </div>
                        <div class="flex justify-end gap-2">
                            <x-button variant="secondary" wire:click="$set('viewingId', null)">Tutup</x-button>
                            <x-button wire:click="saveNotes">Simpan Catatan</x-button>
                        </div>
                    @else
                        @if ($viewingRc->homeroom_notes)
                            <div class="rounded-lg bg-slate-50 p-3">
                                <p class="text-xs font-semibold text-slate-500 mb-1">Catatan Wali Kelas</p>
                                <p class="text-sm text-slate-700">{{ $viewingRc->homeroom_notes }}</p>
                            </div>
                        @endif
                        <div class="flex justify-end">
                            <x-button variant="secondary" wire:click="$set('viewingId', null)">Tutup</x-button>
                        </div>
                    @endcan
                </div>
            </div>
        </div>
    @endif
</div>
