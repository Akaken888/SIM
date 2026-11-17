<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kuitansi {{ $payment->receipt_number }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 10pt; color: #1e293b; margin: 0; padding: 16px 24px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #0f766e; padding-bottom: 10px; margin-bottom: 14px; }
        .school-name { font-size: 13pt; font-weight: bold; color: #0f766e; }
        .school-info { font-size: 8.5pt; color: #475569; }
        .title { font-size: 14pt; font-weight: bold; text-align: right; color: #0f766e; }
        .receipt-no { font-size: 9pt; color: #64748b; text-align: right; }
        table.info { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table.info td { padding: 3px 6px; font-size: 10pt; border: none; }
        table.info td:first-child { width: 32%; font-weight: bold; color: #475569; }
        .amount-box { border: 2px solid #0f766e; border-radius: 8px; padding: 10px 16px; margin: 12px 0; text-align: center; }
        .amount-box .label { font-size: 9pt; color: #64748b; margin-bottom: 2px; }
        .amount-box .value { font-size: 18pt; font-weight: bold; color: #0f766e; }
        .footer { margin-top: 18px; }
        .sig-col { display: inline-block; width: 45%; text-align: center; vertical-align: top; }
        .sig-line { margin-top: 40px; border-top: 1px solid #94a3b8; padding-top: 4px; font-size: 9pt; }
        .notice { margin-top: 10px; font-size: 8pt; color: #94a3b8; border-top: 1px dashed #e2e8f0; padding-top: 6px; }
    </style>
</head>
<body>

<div class="header">
    <div>
        <div class="school-name">{{ $school['school_name'] ?? config('app.name') }}</div>
        <div class="school-info">{{ $school['school_address'] ?? '' }}{{ $school['school_city'] ? ', '.$school['school_city'] : '' }}</div>
        <div class="school-info">Telp: {{ $school['school_phone'] ?? '-' }}</div>
    </div>
    <div>
        <div class="title">KUITANSI</div>
        <div class="receipt-no">No. {{ $payment->receipt_number }}</div>
        <div class="receipt-no">Tanggal: {{ \App\Support\Format::date($payment->paid_at) }}</div>
    </div>
</div>

<table class="info">
    <tr>
        <td>Telah diterima dari</td>
        <td>: <strong>{{ $payment->student->full_name }}</strong></td>
    </tr>
    <tr>
        <td>NIS</td>
        <td>: {{ $payment->student->nis }}</td>
    </tr>
    <tr>
        <td>Untuk pembayaran</td>
        <td>: {{ $payment->bill->feeType->name }}
            @if ($payment->bill->month)
                – {{ $payment->bill->monthLabel() }}
            @endif
            ({{ $payment->bill->academicYear->year }})
        </td>
    </tr>
    <tr>
        <td>Metode</td>
        <td>: {{ \App\Enums\PaymentMethod::tryFrom($payment->method)?->label() ?? $payment->method }}</td>
    </tr>
    @if ($payment->notes)
    <tr>
        <td>Keterangan</td>
        <td>: {{ $payment->notes }}</td>
    </tr>
    @endif
</table>

<div class="amount-box">
    <div class="label">Jumlah yang diterima</div>
    <div class="value">Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}</div>
</div>

<div class="footer">
    <div style="display:flex; justify-content:space-between; align-items:flex-end;">
        <div style="font-size:9pt; color:#64748b;">
            @php
                $totalBill = $payment->bill->amount;
                $totalPaid = $payment->bill->totalPaid();
                $remaining = $totalBill - $totalPaid;
            @endphp
            Tagihan: Rp {{ number_format($totalBill, 0, ',', '.') }}<br>
            Total dibayar: Rp {{ number_format($totalPaid, 0, ',', '.') }}<br>
            @if ($remaining > 0)
                <strong style="color:#dc2626;">Sisa: Rp {{ number_format($remaining, 0, ',', '.') }}</strong>
            @else
                <strong style="color:#16a34a;">LUNAS</strong>
            @endif
        </div>
        <div style="text-align:center;">
            {{ $school['school_city'] ?? '' }}, {{ \App\Support\Format::date($payment->paid_at) }}<br>
            Petugas,<br><br><br>
            <strong>{{ $payment->receiver?->name ?? '___________________' }}</strong>
        </div>
    </div>
</div>

<div class="notice">
    * Kuitansi ini dicetak secara otomatis oleh SIM Sekolah dan sah tanpa tanda tangan basah jika memiliki nomor kuitansi yang valid.
</div>

</body>
</html>
