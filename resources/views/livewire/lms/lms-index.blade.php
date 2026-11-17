<div>
    <x-page-header title="Materi & Tugas" description="Unggah materi, buat tugas, dan nilai pengumpulan siswa.">
        <x-slot:actions>
            @if ($canManage && $subjectTeacherId)
                <x-button variant="secondary" wire:click="createMaterial"><x-icon name="plus" /> Materi</x-button>
                <x-button wire:click="createAssignment"><x-icon name="plus" /> Tugas</x-button>
            @endif
        </x-slot:actions>
    </x-page-header>

    {{-- Pilih Mapel & Rombel --}}
    <x-card class="mb-6 p-5">
        <x-select label="Mata Pelajaran / Rombel" name="subjectTeacherId" wire:model.live="subjectTeacherId"
            :options="$stOptions" placeholder="Pilih mapel & rombel..." />
    </x-card>

    @if (! $subjectTeacherId)
        <x-card class="p-8 text-center text-slate-500">Pilih mata pelajaran untuk melihat materi dan tugas.</x-card>
    @else
        {{-- Materials --}}
        <div class="mb-8">
            <h2 class="mb-3 flex items-center gap-2 text-sm font-semibold tracking-wide text-slate-500 uppercase">
                <x-icon name="book-open" class="size-5 text-teal-700" /> Materi Pelajaran
            </h2>
            @forelse ($materials as $mat)
                <x-card wire:key="mat-{{ $mat->id }}" class="mb-3 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1">
                            <h3 class="font-semibold text-slate-900">{{ $mat->title }}</h3>
                            @if ($mat->content) <p class="mt-1 text-sm text-slate-600">{{ Str::limit($mat->content, 200) }}</p> @endif
                            <div class="mt-2 flex flex-wrap gap-3 text-xs text-slate-400">
                                @if ($mat->published_at) <span>📅 {{ \App\Support\Format::date($mat->published_at) }}</span> @endif
                                @if ($mat->file_path)
                                    <a href="{{ Storage::disk('public')->url($mat->file_path) }}" target="_blank" class="text-teal-600 hover:underline">📎 {{ $mat->file_name ?? 'Unduh' }}</a>
                                @endif
                                <span>oleh {{ $mat->creator?->name ?? '-' }}</span>
                            </div>
                        </div>
                        @if ($canManage)
                            <button wire:click="deleteMaterial({{ $mat->id }})" wire:confirm="Hapus materi {{ $mat->title }}?"
                                class="rounded-lg p-2 text-red-500 hover:bg-red-50">
                                <x-icon name="x" class="size-4" />
                            </button>
                        @endif
                    </div>
                </x-card>
            @empty
                <p class="rounded-lg bg-slate-50 p-4 text-center text-sm text-slate-500">Belum ada materi.</p>
            @endforelse
        </div>

        {{-- Assignments --}}
        <div>
            <h2 class="mb-3 flex items-center gap-2 text-sm font-semibold tracking-wide text-slate-500 uppercase">
                <x-icon name="pencil" class="size-5 text-teal-700" /> Tugas
            </h2>
            @forelse ($assignments as $asg)
                <x-card wire:key="asg-{{ $asg->id }}" class="mb-3 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1">
                            <h3 class="font-semibold text-slate-900">{{ $asg->title }}</h3>
                            @if ($asg->description) <p class="mt-1 text-sm text-slate-600">{{ Str::limit($asg->description, 200) }}</p> @endif
                            <div class="mt-2 flex flex-wrap gap-3 text-xs text-slate-400">
                                <span>⏰ Tenggat: {{ \App\Support\Format::date($asg->due_date) }}</span>
                                <span>Skor maks: {{ $asg->max_score }}</span>
                                @if ($asg->file_path)
                                    <a href="{{ Storage::disk('public')->url($asg->file_path) }}" target="_blank" class="text-teal-600 hover:underline">📎 {{ $asg->file_name ?? 'Unduh soal' }}</a>
                                @endif
                                @if ($asg->isOverdue()) <x-badge color="red">Lewat tenggat</x-badge> @endif
                            </div>
                            {{-- Student view: show their submission --}}
                            @if (! $canManage)
                                @php($mySub = $mySubmissions->get($asg->id))
                                @if ($mySub)
                                    <div class="mt-2 rounded-lg bg-teal-50 p-2 text-sm">
                                        <p class="font-medium text-teal-800">✓ Sudah dikumpulkan ({{ \App\Support\Format::dateTime($mySub->submitted_at) }})</p>
                                        @if ($mySub->isGraded())
                                            <p class="text-teal-700">Nilai: <strong>{{ $mySub->score }}</strong> / {{ $asg->max_score }}</p>
                                            @if ($mySub->feedback) <p class="text-slate-600 italic">{{ $mySub->feedback }}</p> @endif
                                        @else
                                            <p class="text-slate-500">Belum dinilai</p>
                                        @endif
                                    </div>
                                @elseif (! $asg->isOverdue())
                                    <x-button variant="secondary" class="mt-2 min-h-8" wire:click="openSubmit({{ $asg->id }})">
                                        Kumpulkan Tugas
                                    </x-button>
                                @endif
                            @endif
                        </div>
                        @if ($canManage)
                            <div class="flex flex-col items-end gap-2">
                                <button wire:click="deleteAssignment({{ $asg->id }})" wire:confirm="Hapus tugas {{ $asg->title }}?"
                                    class="rounded-lg p-2 text-red-500 hover:bg-red-50">
                                    <x-icon name="x" class="size-4" />
                                </button>
                                {{-- Submissions count --}}
                                @php($count = $asg->submissions()->count())
                                <x-badge color="teal">{{ $count }} pengumpulan</x-badge>
                                {{-- List submissions for grading --}}
                                @if ($count > 0)
                                    <div class="mt-1 w-full space-y-1">
                                        @foreach ($asg->submissions()->with('student')->latest()->get() as $sub)
                                            <button wire:key="sub-{{ $sub->id }}" wire:click="openGrade({{ $sub->id }})"
                                                class="w-full flex items-center justify-between rounded-lg border border-slate-200 px-2 py-1.5 text-xs hover:bg-slate-50">
                                                <span class="font-medium text-slate-700">{{ $sub->student->full_name }}</span>
                                                @if ($sub->isGraded())
                                                    <span class="text-teal-700 font-semibold">{{ $sub->score }}</span>
                                                @else
                                                    <span class="text-amber-600">Belum dinilai</span>
                                                @endif
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </x-card>
            @empty
                <p class="rounded-lg bg-slate-50 p-4 text-center text-sm text-slate-500">Belum ada tugas.</p>
            @endforelse
        </div>
    @endif

    {{-- Material Form Modal --}}
    @if ($showMaterialForm)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/50 sm:items-center sm:p-4" role="dialog">
            <div class="relative max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-t-2xl bg-white shadow-xl sm:rounded-2xl">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <h2 class="text-lg font-semibold text-slate-900">Unggah Materi</h2>
                    <button type="button" wire:click="$set('showMaterialForm', false)" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100"><x-icon name="x" /></button>
                </div>
                <form wire:submit="saveMaterial" class="space-y-4 px-5 py-4">
                    <x-input label="Judul" name="matTitle" wire:model="matTitle" required />
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Isi (opsional)</label>
                        <textarea wire:model="matContent" rows="4" class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-2 focus:outline-teal-600"></textarea>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">File (max 10MB)</label>
                        <input type="file" wire:model="matFile" class="block w-full text-sm text-slate-500">
                        @error('matFile') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <x-input label="Tanggal Publikasi" name="matPublishedAt" type="date" wire:model="matPublishedAt" />
                    <div class="flex justify-end gap-2">
                        <x-button variant="secondary" wire:click="$set('showMaterialForm', false)">Batal</x-button>
                        <x-button type="submit">Simpan</x-button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Assignment Form Modal --}}
    @if ($showAssignmentForm)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/50 sm:items-center sm:p-4" role="dialog">
            <div class="relative max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-t-2xl bg-white shadow-xl sm:rounded-2xl">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <h2 class="text-lg font-semibold text-slate-900">Buat Tugas</h2>
                    <button type="button" wire:click="$set('showAssignmentForm', false)" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100"><x-icon name="x" /></button>
                </div>
                <form wire:submit="saveAssignment" class="space-y-4 px-5 py-4">
                    <x-input label="Judul Tugas" name="asgTitle" wire:model="asgTitle" required />
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Deskripsi (opsional)</label>
                        <textarea wire:model="asgDescription" rows="3" class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-2 focus:outline-teal-600"></textarea>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-input label="Tenggat" name="asgDueDate" type="date" wire:model="asgDueDate" required />
                        <x-input label="Skor Maks" name="asgMaxScore" type="number" wire:model="asgMaxScore" required />
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Lampiran Soal (opsional, max 10MB)</label>
                        <input type="file" wire:model="asgFile" class="block w-full text-sm text-slate-500">
                    </div>
                    <div class="flex justify-end gap-2">
                        <x-button variant="secondary" wire:click="$set('showAssignmentForm', false)">Batal</x-button>
                        <x-button type="submit">Simpan</x-button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Submit Modal (Student) --}}
    @if ($submitAssignmentId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4" role="dialog">
            <div class="w-full max-w-md rounded-2xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <h2 class="text-lg font-semibold text-slate-900">Kumpulkan Tugas</h2>
                    <button type="button" wire:click="$set('submitAssignmentId', null)" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100"><x-icon name="x" /></button>
                </div>
                <form wire:submit="saveSubmit" class="space-y-4 px-5 py-4">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">File Tugas (max 10MB)</label>
                        <input type="file" wire:model="submitFile" class="block w-full text-sm text-slate-500">
                        @error('submitFile') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Catatan (opsional)</label>
                        <textarea wire:model="submitNotes" rows="2" class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-2 focus:outline-teal-600"></textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <x-button variant="secondary" wire:click="$set('submitAssignmentId', null)">Batal</x-button>
                        <x-button type="submit">Kumpulkan</x-button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Grade Modal --}}
    @if ($gradingSub)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4" role="dialog">
            <div class="w-full max-w-md rounded-2xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Nilai Tugas</h2>
                        <p class="text-sm text-slate-500">{{ $gradingSub->student->full_name }}</p>
                    </div>
                    <button type="button" wire:click="$set('gradingSubmissionId', null)" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100"><x-icon name="x" /></button>
                </div>
                <form wire:submit="saveGrade" class="space-y-4 px-5 py-4">
                    @if ($gradingSub->file_path)
                        <a href="{{ Storage::disk('public')->url($gradingSub->file_path) }}" target="_blank" class="block rounded-lg bg-teal-50 p-3 text-sm text-teal-700 hover:bg-teal-100">
                            📎 {{ $gradingSub->file_name ?? 'Lihat file' }}
                        </a>
                    @endif
                    @if ($gradingSub->notes)
                        <div class="rounded-lg bg-slate-50 p-3 text-sm text-slate-600">{{ $gradingSub->notes }}</div>
                    @endif
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Nilai</label>
                        <input type="number" wire:model="gradeScore" min="0" step="0.5"
                            class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-2 focus:outline-teal-600">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Feedback (opsional)</label>
                        <textarea wire:model="gradeFeedback" rows="3" class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-2 focus:outline-teal-600"></textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <x-button variant="secondary" wire:click="$set('gradingSubmissionId', null)">Batal</x-button>
                        <x-button type="submit">Simpan Nilai</x-button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
