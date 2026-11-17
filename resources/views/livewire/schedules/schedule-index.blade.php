<div>
    <x-page-header title="Jadwal Pelajaran" description="Susun dan lihat jadwal per rombel atau per guru.">
        <x-slot:actions>
            @if ($classId && $viewMode === 'class')
                @can(App\Enums\Permission::SchedulesManage->value)
                    <a href="{{ route('schedules.print', ['classId' => $classId]) }}" target="_blank">
                        <x-button variant="secondary"><x-icon name="printer" /> Cetak</x-button>
                    </a>
                @endcan
            @endif
        </x-slot:actions>
    </x-page-header>

    {{-- Mode & Filter --}}
    <x-card class="mb-5 p-4">
        <div class="grid gap-3 sm:grid-cols-3">
            {{-- View mode toggle --}}
            <div>
                <p class="mb-1 text-xs font-semibold text-slate-500 uppercase">Lihat jadwal</p>
                <div class="flex rounded-lg border border-slate-200 overflow-hidden text-sm">
                    <button type="button"
                        wire:click="$set('viewMode', 'class')"
                        @class(['flex-1 py-2 font-medium transition', 'bg-teal-700 text-white' => $viewMode === 'class', 'bg-white text-slate-600 hover:bg-slate-50' => $viewMode !== 'class'])>
                        Per Rombel
                    </button>
                    <button type="button"
                        wire:click="$set('viewMode', 'teacher')"
                        @class(['flex-1 py-2 font-medium transition', 'bg-teal-700 text-white' => $viewMode === 'teacher', 'bg-white text-slate-600 hover:bg-slate-50' => $viewMode !== 'teacher'])>
                        Per Guru
                    </button>
                </div>
            </div>

            @if ($viewMode === 'class')
                <div class="sm:col-span-2">
                    <x-select label="Rombongan Belajar" name="classId" wire:model.live="classId"
                        :options="$classOptions" placeholder="Pilih rombel..." />
                </div>
            @else
                <div class="sm:col-span-2">
                    <x-select label="Guru" name="employeeId" wire:model.live="employeeId"
                        :options="$employeeOptions" placeholder="Pilih guru..." />
                </div>
            @endif
        </div>
    </x-card>

    {{-- Semester info --}}
    @if ($activeSemester)
        <p class="mb-3 text-xs text-slate-500">
            Semester aktif: <span class="font-semibold text-teal-700">{{ $activeSemester->name }} {{ $activeSemester->academicYear->year ?? '' }}</span>
        </p>
    @endif

    @php($hasFilter = ($viewMode === 'class' && $classId) || ($viewMode === 'teacher' && $employeeId))

    @if (! $hasFilter)
        <x-card class="p-10 text-center text-slate-500">
            Pilih {{ $viewMode === 'class' ? 'rombel' : 'guru' }} untuk menampilkan jadwal.
        </x-card>
    @elseif (empty($grid))
        <x-card class="p-10 text-center text-slate-500">Belum ada jadwal.</x-card>
    @else
        {{-- Desktop grid --}}
        <div class="hidden overflow-x-auto lg:block">
            <table class="min-w-full border-collapse text-sm">
                <thead>
                    <tr class="bg-teal-800 text-white text-xs font-semibold tracking-wide">
                        <th class="border border-teal-700 px-3 py-2 text-left w-36">Jam</th>
                        @foreach ($days as $day => $label)
                            <th class="border border-teal-700 px-3 py-2 text-center">{{ $label }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($timeSlots as $slot)
                        <tr wire:key="slot-{{ $slot->id }}"
                            @class(['bg-amber-50' => $slot->is_break, 'hover:bg-slate-50' => !$slot->is_break])>
                            <td class="border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600 whitespace-nowrap">
                                @if ($slot->is_break)
                                    <span class="text-amber-700">🕐 Istirahat</span>
                                @else
                                    <span class="font-semibold">Jam {{ $slot->slot_number }}</span>
                                @endif
                                <span class="block text-[10px] text-slate-400">
                                    {{ \Illuminate\Support\Carbon::parse($slot->start_time)->format('H:i') }}–{{ \Illuminate\Support\Carbon::parse($slot->end_time)->format('H:i') }}
                                </span>
                            </td>
                            @foreach ($days as $day => $label)
                                @php($schedule = $grid[$day][$slot->id] ?? null)
                                <td class="border border-slate-100 px-2 py-1.5 text-center align-top min-w-[120px]"
                                    wire:key="cell-{{ $day }}-{{ $slot->id }}">
                                    @if ($slot->is_break)
                                        <span class="text-xs text-amber-500">—</span>
                                    @elseif ($schedule)
                                        <div class="rounded-lg bg-teal-50 border border-teal-200 p-1.5 text-left">
                                            <p class="font-semibold text-xs text-teal-900 leading-tight">{{ $schedule->subject->short_name ?? $schedule->subject->name }}</p>
                                            @if ($viewMode === 'class')
                                                <p class="text-[10px] text-slate-500 mt-0.5 truncate">{{ $schedule->employee->full_name }}</p>
                                            @else
                                                <p class="text-[10px] text-slate-500 mt-0.5">{{ $schedule->schoolClass->name }}</p>
                                            @endif
                                            @if ($schedule->room)
                                                <p class="text-[10px] text-slate-400">{{ $schedule->room->code }}</p>
                                            @endif
                                            @can(App\Enums\Permission::SchedulesManage->value)
                                                <div class="mt-1 flex gap-0.5">
                                                    <button wire:click="openEdit({{ $schedule->id }})"
                                                        class="rounded px-1.5 py-0.5 text-[10px] text-teal-700 hover:bg-teal-100">ubah</button>
                                                    <button wire:click="delete({{ $schedule->id }})"
                                                        wire:confirm="Hapus jadwal {{ $schedule->subject->name }} ini?"
                                                        class="rounded px-1.5 py-0.5 text-[10px] text-red-500 hover:bg-red-50">hapus</button>
                                                </div>
                                            @endcan
                                        </div>
                                    @else
                                        @if ($viewMode === 'class')
                                            @can(App\Enums\Permission::SchedulesManage->value)
                                                <button wire:click="openCreate({{ $day }}, {{ $slot->id }})"
                                                    class="w-full h-10 rounded-lg border border-dashed border-slate-200 text-slate-300 hover:border-teal-300 hover:text-teal-500 transition text-lg">
                                                    +
                                                </button>
                                            @endcan
                                        @endif
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile: list per hari --}}
        <div class="space-y-4 lg:hidden">
            @foreach ($days as $day => $label)
                <x-card class="overflow-hidden">
                    <div class="border-b border-slate-200 bg-teal-800 px-4 py-2">
                        <h3 class="font-semibold text-white">{{ $label }}</h3>
                    </div>
                    <ul class="divide-y divide-slate-100">
                        @foreach ($timeSlots->where('is_break', false) as $slot)
                            @php($schedule = $grid[$day][$slot->id] ?? null)
                            <li wire:key="m-{{ $day }}-{{ $slot->id }}" class="flex items-start gap-3 px-4 py-3">
                                <div class="text-xs text-slate-400 w-16 shrink-0 pt-0.5">
                                    <span class="font-semibold text-slate-600">Jam {{ $slot->slot_number }}</span><br>
                                    {{ \Illuminate\Support\Carbon::parse($slot->start_time)->format('H:i') }}
                                </div>
                                @if ($schedule)
                                    <div class="flex-1 rounded-lg bg-teal-50 border border-teal-200 px-3 py-2">
                                        <p class="font-semibold text-sm text-teal-900">{{ $schedule->subject->name }}</p>
                                        @if ($viewMode === 'class')
                                            <p class="text-xs text-slate-500">{{ $schedule->employee->full_name }}</p>
                                        @else
                                            <p class="text-xs text-slate-500">{{ $schedule->schoolClass->name }}</p>
                                        @endif
                                        @if ($schedule->room) <p class="text-xs text-slate-400">{{ $schedule->room->name }}</p> @endif
                                    </div>
                                @elseif ($viewMode === 'class')
                                    @can(App\Enums\Permission::SchedulesManage->value)
                                        <button wire:click="openCreate({{ $day }}, {{ $slot->id }})"
                                            class="flex-1 rounded-lg border border-dashed border-slate-200 py-3 text-sm text-slate-400 hover:border-teal-300 hover:text-teal-500">
                                            + Tambah
                                        </button>
                                    @endcan
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </x-card>
            @endforeach
        </div>
    @endif

    {{-- Form Modal --}}
    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/50 sm:items-center sm:p-4" role="dialog">
            <div class="relative max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-t-2xl bg-white shadow-xl sm:rounded-2xl">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <h2 class="text-lg font-semibold text-slate-900">
                        {{ $editingId ? 'Ubah Jadwal' : 'Tambah Jadwal' }}
                    </h2>
                    <button type="button" wire:click="$set('showForm', false)" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100">
                        <x-icon name="x" />
                    </button>
                </div>

                <form wire:submit="save" class="space-y-4 px-5 py-4">
                    <div class="grid gap-3 sm:grid-cols-2">
                        {{-- Hari --}}
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Hari</label>
                            <select wire:model.live="formDay"
                                class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:outline-2 focus:outline-teal-600">
                                <option value="">Pilih hari</option>
                                @foreach ($days as $d => $label)
                                    <option value="{{ $d }}" @selected($formDay == $d)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('formDay') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        {{-- Jam --}}
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Jam Pelajaran</label>
                            <select wire:model.live="formSlotId"
                                class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:outline-2 focus:outline-teal-600">
                                <option value="">Pilih jam</option>
                                @foreach ($timeSlots->where('is_break', false) as $slot)
                                    <option value="{{ $slot->id }}" @selected($formSlotId == $slot->id)>{{ $slot->label() }}</option>
                                @endforeach
                            </select>
                            @error('formSlotId') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Mata Pelajaran --}}
                    <x-select label="Mata Pelajaran" name="formSubjectId" wire:model="formSubjectId"
                        :options="$subjectOptions" placeholder="Pilih mata pelajaran" required />

                    {{-- Guru --}}
                    <div>
                        <x-select label="Guru" name="formEmployeeId" wire:model.live="formEmployeeId"
                            :options="$allEmployeeOptions" placeholder="Pilih guru" required />
                        @if (isset($conflicts['employee']))
                            <p class="mt-1 flex items-center gap-1 text-xs font-medium text-red-600">
                                <x-icon name="warning" class="size-3.5 shrink-0" />
                                {{ $conflicts['employee'] }}
                            </p>
                        @endif
                    </div>

                    {{-- Ruangan --}}
                    <div>
                        <x-select label="Ruangan (opsional)" name="formRoomId" wire:model.live="formRoomId"
                            :options="$roomOptions" placeholder="Tanpa ruangan tetap" />
                        @if (isset($conflicts['room']))
                            <p class="mt-1 flex items-center gap-1 text-xs font-medium text-red-600">
                                <x-icon name="warning" class="size-3.5 shrink-0" />
                                {{ $conflicts['room'] }}
                            </p>
                        @endif
                    </div>

                    @if (isset($conflicts['class']))
                        <p class="rounded-lg bg-red-50 px-3 py-2 text-sm font-medium text-red-700">
                            ⚠ {{ $conflicts['class'] }}
                        </p>
                    @endif

                    <div class="flex justify-end gap-2 pt-2">
                        <x-button variant="secondary" wire:click="$set('showForm', false)">Batal</x-button>
                        <x-button type="submit" :disabled="! empty($conflicts)">
                            {{ $editingId ? 'Simpan Perubahan' : 'Tambah' }}
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
