<?php

namespace App\Http\Controllers;

use App\Enums\Permission;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Setting;
use App\Models\TimeSlot;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class SchedulePrintController extends Controller
{
    public function __invoke(Request $request): Response
    {
        Gate::authorize(Permission::SchedulesView->value);

        $classId = $request->integer('classId');
        $class = SchoolClass::with(['academicYear', 'homeroomEmployee'])->findOrFail($classId);
        $semester = Semester::where('is_active', true)->firstOrFail();

        $schedules = Schedule::with(['subject', 'employee', 'room', 'timeSlot'])
            ->where('school_class_id', $classId)
            ->where('semester_id', $semester->id)
            ->get();

        $timeSlots = TimeSlot::orderBy('slot_number')->get();

        // Build grid: day => slot_id => schedule
        $grid = [];
        foreach (Schedule::DAY_LABELS as $day => $label) {
            $grid[$day] = [];
            foreach ($timeSlots as $slot) {
                $grid[$day][$slot->id] = $schedules
                    ->where('day_of_week', $day)
                    ->where('time_slot_id', $slot->id)
                    ->first();
            }
        }

        $school = collect(Setting::SCHOOL_PROFILE)
            ->mapWithKeys(fn ($label, $key) => [$key => Setting::get($key)])
            ->all();

        $pdf = Pdf::loadView('pdf.schedule', [
            'class' => $class,
            'semester' => $semester,
            'timeSlots' => $timeSlots,
            'grid' => $grid,
            'days' => Schedule::DAY_LABELS,
            'school' => $school,
        ])->setPaper('a4', 'landscape');

        $filename = 'jadwal-'.Str::slug($class->name).'.pdf';

        return $pdf->stream($filename);
    }
}
