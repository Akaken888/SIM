<?php

namespace App\Actions\Grades;

use App\Enums\GradeType;
use App\Enums\ReportCardStatus;
use App\Models\ClassMember;
use App\Models\GradeComponent;
use App\Models\ReportCard;
use App\Models\ReportCardDetail;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\SubjectTeacher;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Menghitung nilai akhir K13 dari komponen nilai,
 * lalu menyimpan / memperbarui report_card_details.
 *
 * Rumus K13:
 *   Nilai Pengetahuan  = rata-rata berbobot komponen type=pengetahuan
 *   Nilai Keterampilan = rata-rata berbobot komponen type=keterampilan
 *   Sikap              = diambil dari input manual (A/B/C/D)
 */
class CalculateGrades
{
    public function forClass(SchoolClass $class, Semester $semester): void
    {
        DB::transaction(function () use ($class, $semester): void {
            $members = ClassMember::where('school_class_id', $class->id)
                ->where('status', 'aktif')
                ->pluck('student_id');

            $subjectTeachers = SubjectTeacher::with([
                'subject',
                'gradeComponents.studentGrades',
            ])
                ->where('school_class_id', $class->id)
                ->where('semester_id', $semester->id)
                ->get();

            foreach ($members as $studentId) {
                // Ensure report card exists.
                $reportCard = ReportCard::firstOrCreate(
                    ['student_id' => $studentId, 'semester_id' => $semester->id],
                    [
                        'school_class_id' => $class->id,
                        'status' => ReportCardStatus::Draft->value,
                    ]
                );

                foreach ($subjectTeachers as $st) {
                    $knowledge = $this->weightedAverage(
                        $st->gradeComponents->where('type', GradeType::Knowledge),
                        $studentId,
                    );

                    $skill = $this->weightedAverage(
                        $st->gradeComponents->where('type', GradeType::Skill),
                        $studentId,
                    );

                    ReportCardDetail::updateOrCreate(
                        ['report_card_id' => $reportCard->id, 'subject_id' => $st->subject_id],
                        [
                            'knowledge_score' => $knowledge,
                            'skill_score' => $skill,
                            // Attitude stays as manually entered; never overwrite here.
                        ]
                    );
                }
            }
        });
    }

    /**
     * Weighted average of grade components for one student.
     *
     * @param  Collection<int, GradeComponent>  $components
     */
    private function weightedAverage(Collection $components, int $studentId): ?float
    {
        if ($components->isEmpty()) {
            return null;
        }

        $totalWeight = 0;
        $weightedSum = 0.0;

        foreach ($components as $component) {
            $grade = $component->studentGrades->firstWhere('student_id', $studentId);

            if ($grade === null || $grade->score === null) {
                continue;
            }

            $totalWeight += $component->weight;
            $weightedSum += $grade->score * $component->weight;
        }

        if ($totalWeight === 0) {
            return null;
        }

        return round($weightedSum / $totalWeight, 2);
    }
}
