<?php

namespace App\Http\Controllers;

use App\Enums\Permission;
use App\Models\ReportCard;
use App\Models\Setting;
use App\Models\StudentAttendance;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class ReportCardPrintController extends Controller
{
    public function __invoke(int $id): Response
    {
        Gate::authorize(Permission::ReportCardsPrint->value);

        $reportCard = ReportCard::with([
            'student',
            'student.guardians',
            'schoolClass.homeroomEmployee',
            'semester.academicYear',
            'details.subject',
            'approver',
        ])->findOrFail($id);

        // Build attendance summary for this semester.
        $attendanceSummary = StudentAttendance::where('student_id', $reportCard->student_id)
            ->where('school_class_id', $reportCard->school_class_id)
            ->where('semester_id', $reportCard->semester_id)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $schoolProfile = Setting::SCHOOL_PROFILE;
        $schoolData = collect($schoolProfile)->mapWithKeys(fn ($label, $key) => [$key => Setting::get($key)])->all();

        $pdf = Pdf::loadView('pdf.report-card', [
            'reportCard' => $reportCard,
            'details' => $reportCard->details->sortBy('subject.name'),
            'attendance' => [
                'hadir' => $attendanceSummary['hadir'] ?? 0,
                'sakit' => $attendanceSummary['sakit'] ?? 0,
                'izin' => $attendanceSummary['izin'] ?? 0,
                'alpa' => $attendanceSummary['alpa'] ?? 0,
            ],
            'school' => $schoolData,
        ])->setPaper('a4', 'portrait');

        $filename = 'rapor-'.Str::slug($reportCard->student->full_name).'-'.$reportCard->semester->name.'.pdf';

        return $pdf->stream($filename);
    }
}
