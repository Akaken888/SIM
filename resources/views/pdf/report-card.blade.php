<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rapor {{ $reportCard->student->full_name }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 10pt; color: #1e293b; margin: 0; padding: 20px; }
        h1 { font-size: 13pt; font-weight: bold; text-align: center; margin: 0; }
        h2 { font-size: 11pt; font-weight: bold; text-align: center; margin: 2px 0 8px; }
        .header { text-align: center; margin-bottom: 12px; border-bottom: 2px solid #0f766e; padding-bottom: 10px; }
        .school-name { font-size: 14pt; font-weight: bold; }
        .subtitle { font-size: 10pt; color: #475569; }
        .section-title { font-size: 10pt; font-weight: bold; background: #f1f5f9; padding: 4px 8px; margin: 12px 0 6px; border-left: 3px solid #0f766e; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        th, td { border: 1px solid #e2e8f0; padding: 4px 7px; font-size: 9.5pt; }
        th { background: #f8fafc; font-weight: bold; text-align: left; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .score { font-weight: bold; color: #0f766e; }
        .grade { font-size: 8.5pt; color: #64748b; }
        .info-table td { border: none; padding: 2px 6px; }
        .info-table td:first-child { width: 35%; font-weight: bold; color: #475569; }
        .signature { margin-top: 30px; }
        .signature-box { display: inline-block; width: 45%; text-align: center; }
        .footer { margin-top: 20px; font-size: 8.5pt; color: #94a3b8; text-align: center; }
        .attendance-box { display: inline-block; margin-right: 20px; text-align: center; }
        .att-num { font-size: 16pt; font-weight: bold; color: #0f766e; display: block; }
        .att-label { font-size: 8pt; color: #64748b; }
        .predicate { font-size: 8pt; color: #64748b; }
    </style>
</head>
<body>

{{-- ===== HEADER SEKOLAH ===== --}}
<div class="header">
    <div class="school-name">{{ $school['school_name'] ?? config('app.name') }}</div>
    <div class="subtitle">{{ $school['school_address'] ?? '' }}{{ $school['school_city'] ? ', '.$school['school_city'] : '' }}</div>
    <div class="subtitle">Telp: {{ $school['school_phone'] ?? '-' }} | NPSN: {{ $school['school_npsn'] ?? '-' }}</div>
</div>

<h1>LAPORAN HASIL BELAJAR SISWA</h1>
<h2>{{ $reportCard->semester->name }} – Tahun Ajaran {{ $reportCard->semester->academicYear->year ?? '-' }}</h2>

{{-- ===== DATA SISWA ===== --}}
<div class="section-title">Data Siswa</div>
<table class="info-table">
    <tr>
        <td>Nama</td>
        <td>: <strong>{{ $reportCard->student->full_name }}</strong></td>
        <td>Kelas</td>
        <td>: {{ $reportCard->schoolClass->name ?? '-' }}</td>
    </tr>
    <tr>
        <td>NIS / NISN</td>
        <td>: {{ $reportCard->student->nis }} / {{ $reportCard->student->nisn ?? '-' }}</td>
        <td>Wali Kelas</td>
        <td>: {{ $reportCard->schoolClass->homeroomEmployee?->full_name ?? '-' }}</td>
    </tr>
</table>

{{-- ===== NILAI ===== --}}
<div class="section-title">Nilai Mata Pelajaran</div>
<table>
    <thead>
        <tr>
            <th style="width:5%">No</th>
            <th>Mata Pelajaran</th>
            <th class="text-center" style="width:13%">Pengetahuan</th>
            <th class="text-center" style="width:13%">Keterampilan</th>
            <th class="text-center" style="width:8%">Sikap</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($details as $i => $detail)
        <tr>
            <td class="text-center">{{ $i + 1 }}</td>
            <td>{{ $detail->subject->name }}</td>
            <td class="text-center">
                @if ($detail->knowledge_score !== null)
                    <span class="score">{{ number_format($detail->knowledge_score, 1) }}</span>
                    <span class="grade"> ({{ \App\Models\ReportCardDetail::toLetterGrade($detail->knowledge_score) }})</span>
                @else
                    –
                @endif
            </td>
            <td class="text-center">
                @if ($detail->skill_score !== null)
                    <span class="score">{{ number_format($detail->skill_score, 1) }}</span>
                    <span class="grade"> ({{ \App\Models\ReportCardDetail::toLetterGrade($detail->skill_score) }})</span>
                @else
                    –
                @endif
            </td>
            <td class="text-center">
                <strong>{{ $detail->attitude_score ?? '–' }}</strong>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{-- ===== REKAP ABSENSI ===== --}}
<div class="section-title">Rekap Kehadiran</div>
<div style="padding: 8px 0 12px;">
    <div class="attendance-box">
        <span class="att-num">{{ $attendance['hadir'] }}</span>
        <span class="att-label">Hadir</span>
    </div>
    <div class="attendance-box">
        <span class="att-num" style="color:#b45309;">{{ $attendance['sakit'] }}</span>
        <span class="att-label">Sakit</span>
    </div>
    <div class="attendance-box">
        <span class="att-num" style="color:#0f766e;">{{ $attendance['izin'] }}</span>
        <span class="att-label">Izin</span>
    </div>
    <div class="attendance-box">
        <span class="att-num" style="color:#dc2626;">{{ $attendance['alpa'] }}</span>
        <span class="att-label">Alpa</span>
    </div>
</div>

{{-- ===== CATATAN ===== --}}
@if ($reportCard->homeroom_notes)
<div class="section-title">Catatan Wali Kelas</div>
<p style="padding: 4px 0 8px; font-style:italic;">{{ $reportCard->homeroom_notes }}</p>
@endif

{{-- ===== TANDA TANGAN ===== --}}
<div class="signature">
    <table style="border:none; width:100%;">
        <tr>
            <td style="border:none; width:50%; text-align:center;">
                <p>Orang Tua / Wali</p>
                <br><br><br>
                <p>(_________________________)</p>
            </td>
            <td style="border:none; width:50%; text-align:center;">
                {{ $school['school_city'] ?? '' }}, {{ \App\Support\Format::longDate(now()) }}<br>
                Wali Kelas,<br><br><br><br>
                <strong>{{ $reportCard->schoolClass->homeroomEmployee?->full_name ?? '___________________' }}</strong><br>
                <span style="font-size:8.5pt;">NIP. {{ $reportCard->schoolClass->homeroomEmployee?->nip ?? '-' }}</span>
            </td>
        </tr>
    </table>
    <table style="border:none; width:100%; margin-top:12px;">
        <tr>
            <td style="border:none; text-align:center;">
                Mengetahui,<br>
                Kepala Sekolah,<br><br><br><br>
                <strong>{{ $school['principal_name'] ?? '___________________' }}</strong><br>
                <span style="font-size:8.5pt;">NIP. {{ $school['principal_nip'] ?? '-' }}</span>
            </td>
        </tr>
    </table>
</div>

<div class="footer">Dicetak pada {{ \App\Support\Format::dateTime(now()) }} · SIM Sekolah</div>

</body>
</html>
