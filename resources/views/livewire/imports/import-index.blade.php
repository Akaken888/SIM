<div>
    <x-page-header title="Import Data" description="Import data siswa atau guru & pegawai dari file Excel/CSV." />

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Form --}}
        <div class="lg:col-span-2">
            <x-card class="p-5">
                <form wire:submit="import" class="space-y-5">
                    {{-- Pilih jenis import --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Jenis Data</label>
                        <div class="flex gap-3">
                            @if ($canImportStudents)
                                <label @class(['flex cursor-pointer items-center gap-2 rounded-lg border px-4 py-2 text-sm font-medium transition',
                                    'border-teal-500 bg-teal-50 text-teal-800' => $importType === 'students',
                                    'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' => $importType !== 'students'])>
                                    <input type="radio" wire:model.live="importType" value="students" class="sr-only">
                                    <x-icon name="student" class="size-5" /> Siswa
                                </label>
                            @endif
                            @if ($canImportEmployees)
                                <label @class(['flex cursor-pointer items-center gap-2 rounded-lg border px-4 py-2 text-sm font-medium transition',
                                    'border-teal-500 bg-teal-50 text-teal-800' => $importType === 'employees',
                                    'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' => $importType !== 'employees'])>
                                    <input type="radio" wire:model.live="importType" value="employees" class="sr-only">
                                    <x-icon name="identification" class="size-5" /> Guru & Pegawai
                                </label>
                            @endif
                        </div>
                    </div>

                    {{-- Upload file --}}
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">File Excel / CSV</label>
                        <input type="file" wire:model="file" accept=".xlsx,.xls,.csv"
                            class="block w-full text-sm text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-teal-700 file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-teal-800">
                        <p class="mt-1 text-xs text-slate-400">Format: .xlsx, .xls, atau .csv · Maksimal 10 MB</p>
                        @error('file') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- Error --}}
                    @if ($errorMessage)
                        <div class="rounded-lg bg-red-50 p-3 text-sm text-red-700">
                            <x-icon name="warning" class="mr-1 inline size-4" />
                            {{ $errorMessage }}
                        </div>
                    @endif

                    {{-- Hasil --}}
                    @if ($imported !== null)
                        <div class="rounded-lg bg-green-50 p-4">
                            <p class="font-semibold text-green-800">
                                <x-icon name="check-circle" class="mr-1 inline size-5" />
                                Import selesai
                            </p>
                            <div class="mt-2 grid grid-cols-2 gap-3 text-sm">
                                <div class="rounded-lg bg-white p-2 text-center">
                                    <p class="text-2xl font-bold text-green-700">{{ $imported }}</p>
                                    <p class="text-xs text-slate-500">data berhasil diimpor</p>
                                </div>
                                <div class="rounded-lg bg-white p-2 text-center">
                                    <p class="text-2xl font-bold text-amber-600">{{ $skipped }}</p>
                                    <p class="text-xs text-slate-500">baris dilewati (duplikat/kosong)</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <x-button type="submit" :disabled="! $file">
                        <x-icon name="check-circle" /> Mulai Import
                    </x-button>
                </form>
            </x-card>
        </div>

        {{-- Panduan kolom --}}
        <div>
            <x-card class="p-5">
                <h3 class="mb-3 text-sm font-semibold text-slate-700">Format Kolom {{ $importType === 'students' ? 'Siswa' : 'Guru & Pegawai' }}</h3>
                <p class="mb-3 text-xs text-slate-500">Baris pertama file harus berisi nama kolom (heading row) sebagai berikut:</p>
                <ul class="space-y-1.5">
                    @foreach ($columns as $col)
                        <li wire:key="col-{{ $col }}" class="flex items-center gap-2 text-sm text-slate-700">
                            <span class="inline-block size-1.5 rounded-full bg-teal-500"></span>
                            <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">{{ $col }}</code>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-4 rounded-lg bg-amber-50 p-3 text-xs text-amber-800">
                    <p class="font-medium">Catatan:</p>
                    <ul class="mt-1 space-y-0.5">
                        <li>• Tanggal: format YYYY-MM-DD atau DD/MM/YYYY</li>
                        <li>• Jenis kelamin: L atau P</li>
                        <li>• Baris dengan NIS/nama yang sudah ada akan dilewati</li>
                        <li>• Kolom tanpa "(...)" wajib diisi</li>
                    </ul>
                </div>
            </x-card>
        </div>
    </div>
</div>
