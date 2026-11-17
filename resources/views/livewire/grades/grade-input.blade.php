<div>
    <x-page-header title="Input Nilai" description="Isi nilai per komponen per mata pelajaran." />

    {{-- Selector --}}
    <x-card class="mb-6 p-5">
        <div class="grid gap-4 sm:grid-cols-2">
            <x-select
                label="Mata Pelajaran / Rombel"
                name="subjectTeacherId"
                wire:model.live="subjectTeacherId"
                :options="$stOptions->all()"
                placeholder="Pilih mapel & rombel..."
            />
            <x-select
                label="Jenis Nilai"
                name="gradeType"
                wire:model.live="gradeType"
                :options="$gradeTypeOptions"
            />
        </div>
    </x-card>

    @if (! $subjectTeacherId)
        <x-card class="p-8 text-center text-slate-500">Pilih mata pelajaran dan rombel untuk mulai mengisi nilai.</x-card>
    @elseif ($members->isEmpty())
        <x-card class="p-8 text-center text-slate-500">Tidak ada siswa aktif di rombel ini.</x-card>
    @else
        {{-- Header info --}}
        <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm font-medium text-slate-700">
                {{ $subjectTeacher->subject->name }} —
                {{ $subjectTeacher->schoolClass->name }} |
                {{ \App\Enums\GradeType::tryFrom($gradeType)?->label() }}
                ({{ $components->count() }} komponen)
            </p>
            @can(App\Enums\Permission::GradesInput->value)
                <x-button variant="secondary" wire:click="addComponent">
                    <x-icon name="plus" /> Tambah Komponen
                </x-button>
            @endcan
        </div>

        @if ($components->isEmpty())
            <x-card class="p-8 text-center text-slate-500">
                Belum ada komponen nilai. Klik "Tambah Komponen" untuk memulai.
            </x-card>
        @else
            <form wire:submit="save">
                <x-card class="overflow-x-auto">
                    <table class="min-w-full border-collapse text-sm">
                        <thead>
                            <tr class="bg-slate-50 text-xs font-semibold tracking-wide text-slate-600 uppercase">
                                <th class="sticky left-0 bg-slate-50 border border-slate-200 px-3 py-2 text-left w-48">Nama Siswa</th>
                                @foreach ($components as $comp)
                                    <th class="border border-slate-200 px-2 py-2 text-center min-w-24" wire:key="th-{{ $comp->id }}">
                                        <div class="flex flex-col items-center gap-0.5">
                                            <span>{{ $comp->name }}</span>
                                            <span class="text-[10px] font-normal text-slate-400">bobot {{ $comp->weight }}</span>
                                            @can(App\Enums\Permission::GradesInput->value)
                                                <button type="button"
                                                    wire:click="deleteComponent({{ $comp->id }})"
                                                    wire:confirm="Hapus komponen {{ $comp->name }}? Semua nilai di komponen ini akan terhapus."
                                                    class="mt-0.5 text-[10px] text-red-400 hover:text-red-600">hapus</button>
                                            @endcan
                                        </div>
                                    </th>
                                @endforeach
                                <th class="border border-slate-200 px-2 py-2 text-center bg-teal-50 text-teal-700 w-20">Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($members as $member)
                                @php
                                    $sid = $member->student_id;
                                    $avg = collect($components)->map(fn($c) =>
                                        isset($scores[$c->id][$sid]) && $scores[$c->id][$sid] !== ''
                                            ? (float) $scores[$c->id][$sid]
                                            : null
                                    )->filter()->average();
                                @endphp
                                <tr wire:key="row-{{ $sid }}" class="hover:bg-slate-50">
                                    <td class="sticky left-0 bg-white border border-slate-200 px-3 py-2 font-medium text-slate-900 whitespace-nowrap">
                                        {{ $member->student->full_name }}
                                        <span class="block font-mono font-normal text-[10px] text-slate-400">{{ $member->student->nis }}</span>
                                    </td>
                                    @foreach ($components as $comp)
                                        <td class="border border-slate-100 px-1 py-1" wire:key="cell-{{ $comp->id }}-{{ $sid }}">
                                            <input
                                                type="number"
                                                wire:model.blur="scores.{{ $comp->id }}.{{ $sid }}"
                                                min="0" max="100" step="0.5"
                                                placeholder="–"
                                                class="w-full rounded border border-slate-200 bg-white px-1.5 py-1 text-center text-sm focus:border-teal-400 focus:outline-none
                                                    @error("scores.{$comp->id}.{$sid}") border-red-400 @enderror"
                                            >
                                        </td>
                                    @endforeach
                                    <td class="border border-slate-100 px-2 py-2 text-center font-semibold text-teal-700">
                                        {{ $avg !== null ? number_format($avg, 1) : '–' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </x-card>

                <div class="mt-4 flex justify-end gap-3">
                    <p class="self-center text-sm text-slate-500">{{ $members->count() }} siswa</p>
                    <x-button type="submit">
                        <x-icon name="check-circle" /> Simpan Nilai
                    </x-button>
                </div>
            </form>
        @endif
    @endif
</div>
