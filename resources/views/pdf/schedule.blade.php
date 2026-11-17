<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal {{ $class->name }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 9pt; color: #1e293b; margin: 0; padding: 14px 20px; }
        .header { text-align: center; margin-bottom: 10px; }
        .school-name { font-size: 13pt; font-weight: bold; }
        .subtitle { font-size: 9pt; color: #475569; }
        h2 { font-size: 11pt; font-weight: bold; text-align: center; margin: 4px 0 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 4px 5px; vertical-align: top; }
        th { background: #0f766e; color: white; font-size: 8.5pt; text-align: center; }
        td.time-col { background: #f8fafc; font-size: 8pt; color: #475569; text-align: center; white-space: nowrap; width: 60px; }
        td.break-row { background: #fef9c3; color: #854d0e; text-align: center; font-size: 8pt; }
        .lesson { background: #f0fdfa; border-radius: 3px; padding: 2px 4px; }
        .lesson-name { font-weight: bold; font-size: 8.5pt; color: #0f766e; }
        .lesson-teacher { font-size: 7.5pt; color: #64748b; }
        .lesson-room { font-size: 7pt; color: #94a3b8; }
        .footer { margin-top: 12px; font-size: 8pt; color: #94a3b8; display: flex; justify-content: space-between; }
    </style>
</head>
<body>

<div class="header">
    <div class="school-name">{{ $school['school_name'] ?? config('app.name') }}</div>
    <div class="subtitle">{{ $school['school_address'] ?? '' }}</div>
</div>

<h2>JADWAL PELAJARAN — {{ $class->name }}</h2>
<p style="text-align:center; font-size:9pt; color:#475569; margin-bottom:10px;">
    Semester {{ $semester->name }} · Tahun Ajaran {{ $semester->academicYear->year ?? '-' }} ·
    Wali Kelas: {{ $class->homeroomEmployee?->full_name ?? '-' }}
</p>

<table>
    <thead>
        <tr>
            <th style="width:60px">Jam</th>
            @foreach ($days as $day => $label)
                <th>{{ $label }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach ($timeSlots as $slot)
            <tr>
                @if ($slot->is_break)
                    <td class="time-col">{{ \Illuminate\Support\Carbon::parse($slot->start_time)->format('H:i') }}</td>
                    <td class="break-row" colspan="{{ count($days) }}">— Istirahat —</td>
                @else
                    <td class="time-col">
                        <strong>{{ $slot->slot_number }}</strong><br>
                        {{ \Illuminate\Support\Carbon::parse($slot->start_time)->format('H:i') }}<br>
                        {{ \Illuminate\Support\Carbon::parse($slot->end_time)->format('H:i') }}
                    </td>
                    @foreach ($days as $day => $label)
                        @php($sch = $grid[$day][$slot->id] ?? null)
                        <td>
                            @if ($sch)
                                <div class="lesson">
                                    <div class="lesson-name">{{ $sch->subject->short_name ?? $sch->subject->name }}</div>
                                    <div class="lesson-teacher">{{ $sch->employee->full_name }}</div>
                                    @if ($sch->room) <div class="lesson-room">{{ $sch->room->code }}</div> @endif
                                </div>
                            @endif
                        </td>
                    @endforeach
                @endif
            </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    <span>Dicetak: {{ \App\Support\Format::dateTime(now()) }}</span>
    <span>SIM Sekolah</span>
</div>

</body>
</html>
