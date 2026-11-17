<div>
    <x-page-header title="Tagihan & Pembayaran" description="Kelola tagihan siswa dan catat pembayaran.">
        <x-slot:actions>
            @can(App\Enums\Permission::FinanceManage->value)
                <x-button wire:click="openGenerate">
                    <x-icon name="plus" /> Generate Tagihan
                </x-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    {{-- Filters --}}
    <div class="mb-4 grid gap-3 sm:grid-cols-3">
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute top-2.5 left-3 text-slate-400" />
            <input type="search" wire:model.live.debounce.400ms="search" placeholder="Cari nama / NIS siswa…"
                class="block w-full rounded-lg border border-slate-300 bg-white py-2 pr-3 pl-10 text-sm shadow-xs focus:outline-2 focus:outline-teal-600">
        </div>
        <x-select name="feeTypeId" wire:model.live="feeTypeId" :options="$feeTypeOptions" placeholder="Semua jenis tagihan" />
        <x-select name="status" wire:model.live="status" :options="$statusOptions" placeholder="Semua status" />
    </div>

    <x-card class="overflow-hidden">
        <div class="hidden overflow-x-auto md:block">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold tracking-wide text-slate-600 uppercase">
                    <tr>
                        <th class="px-4 py-3">Siswa</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Periode</th>
                        <th class="px-4 py-3 text-right">Tagihan</th>
                        <th class="px-4 py-3 text-right">Dibayar</th>
                        <th class="px-4 py-3 text-right">Sisa</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($bills as $bill)
                        @php
                            $totalPaid = $bill->payments->sum('amount_paid');
                            $remaining = $bill->amount - $totalPaid;
                            $st = $bill->status instanceof \App\Enums\BillStatus ? $bill->status : \App\Enums\BillStatus::tryFrom($bill->status);
                            $lastPayment = $bill->payments->sortByDesc('id')->first();
                        @endphp
                        <tr wire:key="bill-{{ $bill->id }}">
                            <td class="px-4 py-3">
                                <p class="font-medium text-slate-900">{{ $bill->student->full_name }}</p>
                                <p class="font-mono text-xs text-slate-400">{{ $bill->student->nis }}</p>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $bill->feeType->name }}</td>
                            <td class="px-4 py-3 text-slate-600">
                                {{ $bill->monthLabel() ?: ($bill->academicYear->year ?? '-') }}
                            </td>
                            <td class="px-4 py-3 text-right text-slate-700">Rp {{ number_format($bill->amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right text-green-700">Rp {{ number_format($totalPaid, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right @if($remaining > 0) text-red-600 font-semibold @else text-slate-400 @endif">
                                Rp {{ number_format($remaining, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3">
                                <x-badge :color="$st?->badgeColor() ?? 'slate'">{{ $st?->label() ?? $bill->status }}</x-badge>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-end gap-1">
                                    @if ($remaining > 0)
                                        @can(App\Enums\Permission::FinanceManage->value)
                                            <x-button variant="ghost" class="min-h-9 px-2.5 text-teal-700"
                                                wire:click="openPayment({{ $bill->id }})">
                                                <x-icon name="money" class="size-4" /> Bayar
                                            </x-button>
                                        @endcan
                                    @endif
                                    @if ($lastPayment)
                                        <a href="{{ route('finance.receipt.print', $lastPayment->id) }}" target="_blank">
                                            <x-button variant="ghost" class="min-h-9 px-2.5">
                                                <x-icon name="printer" class="size-4" /> Kuitansi
                                            </x-button>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-10 text-center text-slate-500">Tidak ada tagihan. Gunakan "Generate Tagihan" untuk membuat tagihan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile --}}
        <ul class="divide-y divide-slate-100 md:hidden">
            @forelse ($bills as $bill)
                @php
                    $totalPaid = $bill->payments->sum('amount_paid');
                    $remaining = $bill->amount - $totalPaid;
                    $st = $bill->status instanceof \App\Enums\BillStatus ? $bill->status : \App\Enums\BillStatus::tryFrom($bill->status);
                    $lastPayment = $bill->payments->sortByDesc('id')->first();
                @endphp
                <li wire:key="bill-m-{{ $bill->id }}" class="p-4 space-y-2">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="font-medium text-slate-900">{{ $bill->student->full_name }}</p>
                            <p class="text-xs text-slate-500">{{ $bill->feeType->name }} · {{ $bill->monthLabel() ?: $bill->academicYear->year }}</p>
                        </div>
                        <x-badge :color="$st?->badgeColor() ?? 'slate'">{{ $st?->label() }}</x-badge>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-600">Rp {{ number_format($bill->amount, 0, ',', '.') }}</span>
                        @if ($remaining > 0)
                            <span class="font-semibold text-red-600">Sisa: Rp {{ number_format($remaining, 0, ',', '.') }}</span>
                        @else
                            <span class="text-green-600 font-semibold">Lunas</span>
                        @endif
                    </div>
                    <div class="flex gap-1">
                        @if ($remaining > 0)
                            @can(App\Enums\Permission::FinanceManage->value)
                                <x-button variant="ghost" class="min-h-9 px-2.5 text-teal-700"
                                    wire:click="openPayment({{ $bill->id }})">
                                    <x-icon name="money" class="size-4" /> Bayar
                                </x-button>
                            @endcan
                        @endif
                        @if ($lastPayment)
                            <a href="{{ route('finance.receipt.print', $lastPayment->id) }}" target="_blank">
                                <x-button variant="ghost" class="min-h-9 px-2.5">
                                    <x-icon name="printer" class="size-4" /> Kuitansi
                                </x-button>
                            </a>
                        @endif
                    </div>
                </li>
            @empty
                <li class="p-8 text-center text-sm text-slate-500">Tidak ada tagihan.</li>
            @endforelse
        </ul>
    </x-card>

    <div class="mt-4">{{ $bills->links() }}</div>

    {{-- Generate Tagihan Modal --}}
    @if ($showGenerate)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4" role="dialog">
            <div class="w-full max-w-md rounded-2xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <h2 class="text-lg font-semibold text-slate-900">Generate Tagihan</h2>
                    <button type="button" wire:click="$set('showGenerate', false)" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100">
                        <x-icon name="x" />
                    </button>
                </div>
                <form wire:submit="generate" class="space-y-4 px-5 py-4">
                    <x-select label="Jenis Tagihan" name="generateFeeTypeId" wire:model.live="generateFeeTypeId"
                        :options="$feeTypeOptions" placeholder="Pilih jenis tagihan" required />

                    @php
                        $selectedFt = $generateFeeTypeId
                            ? $allFeeTypes->firstWhere('id', $generateFeeTypeId)
                            : null;
                        $isMonthly = $selectedFt && (
                            ($selectedFt->period instanceof \App\Enums\FeePeriod && $selectedFt->period === \App\Enums\FeePeriod::Monthly)
                            || $selectedFt->period === 'bulanan'
                        );
                    @endphp

                    @if ($isMonthly)
                        <x-select label="Bulan" name="generateMonth" wire:model="generateMonth"
                            :options="$monthOptions" placeholder="Pilih bulan" required />
                    @endif

                    <p class="rounded-lg bg-teal-50 p-3 text-sm text-teal-800">
                        Tagihan akan dibuat untuk <strong>seluruh siswa aktif</strong> di tahun ajaran yang sedang berjalan. Siswa yang sudah memiliki tagihan ini tidak akan diduplikasi.
                    </p>
                    <div class="flex justify-end gap-2">
                        <x-button variant="secondary" wire:click="$set('showGenerate', false)">Batal</x-button>
                        <x-button type="submit">Generate</x-button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Bayar Modal --}}
    @if ($payingBill)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4" role="dialog">
            <div class="w-full max-w-md rounded-2xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Catat Pembayaran</h2>
                        <p class="text-sm text-slate-500">{{ $payingBill->student->full_name }} — {{ $payingBill->feeType->name }}</p>
                    </div>
                    <button type="button" wire:click="$set('payingBillId', null)" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100">
                        <x-icon name="x" />
                    </button>
                </div>
                <form wire:submit="savePayment" class="space-y-4 px-5 py-4">
                    <div class="rounded-lg bg-slate-50 p-3 text-sm grid grid-cols-2 gap-1">
                        <span class="text-slate-500">Total tagihan</span>
                        <span class="font-semibold">Rp {{ number_format($payingBill->amount, 0, ',', '.') }}</span>
                        <span class="text-slate-500">Sudah dibayar</span>
                        <span class="text-green-700 font-semibold">Rp {{ number_format($payingBill->payments->sum('amount_paid'), 0, ',', '.') }}</span>
                        <span class="text-slate-500">Sisa</span>
                        <span class="text-red-600 font-semibold">Rp {{ number_format($payingBill->balance(), 0, ',', '.') }}</span>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Jumlah Bayar (Rp)</label>
                        <input type="number" wire:model="payAmount" min="1" step="1000"
                            class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-xs focus:outline-2 focus:outline-teal-600 @error('payAmount') border-red-400 @enderror">
                        @error('payAmount') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <x-select label="Metode Pembayaran" name="payMethod" wire:model="payMethod" :options="$paymentMethodOptions" required />
                    <x-input label="Tanggal Bayar" name="payDate" type="date" wire:model="payDate" required />
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Keterangan (opsional)</label>
                        <input type="text" wire:model="payNotes"
                            class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:outline-2 focus:outline-teal-600"
                            placeholder="Cicilan ke-1, transfer BCA...">
                    </div>
                    <div class="flex justify-end gap-2">
                        <x-button variant="secondary" wire:click="$set('payingBillId', null)">Batal</x-button>
                        <x-button type="submit" class="bg-teal-700">Simpan & Cetak</x-button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
