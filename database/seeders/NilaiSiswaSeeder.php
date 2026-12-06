<?php

namespace Database\Seeders;

use App\Actions\Grades\CalculateGrades;
use App\Enums\GradeType;
use App\Enums\ReportCardStatus;
use App\Models\ClassMember;
use App\Models\GradeComponent;
use App\Models\ReportCard;
use App\Models\ReportCardDetail;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\StudentGrade;
use App\Models\SubjectTeacher;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Seeder;

/**
 * Data dummy nilai siswa semester Ganjil 2026/2027.
 *
 * Alur:
 * 1. Buat komponen nilai per subject_teacher (K13 2 jenis × beberapa komponen).
 * 2. Isi student_grades untuk setiap siswa di kelas tersebut.
 * 3. Jalankan CalculateGrades::forClass() untuk mengisi report_card_details
 *    dengan nilai rata-rata berbobot yang sudah ada di Action.
 * 4. Isi attitude_score + deskripsi, lalu ubah status rapor ke Approved.
 *
 * Komponen nilai per mapel (K13):
 *   Pengetahuan : UH 1 (bobot 2), UH 2 (bobot 2), UTS (bobot 3), UAS (bobot 3)
 *   Keterampilan: Praktik 1 (bobot 2), Praktik 2 (bobot 2), Proyek (bobot 3), Portofolio (bobot 3)
 *
 * Profil nilai per siswa:
 *   Tiap siswa punya μ (rata-rata kemampuan) yang diundi sekali,
 *   kemudian tiap nilai adalah μ ± noise. Ini membuat rekap terlihat
 *   wajar: siswa tertentu konsisten tinggi/rendah.
 */
class NilaiSiswaSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Template komponen nilai K13.
     * Format: [name, type, weight, sort_order]
     *
     * @var list<array{string, GradeType, int, int}>
     */
    private const COMPONENTS = [
        ['UH 1',         GradeType::Knowledge, 2, 0],
        ['UH 2',         GradeType::Knowledge, 2, 1],
        ['UTS',          GradeType::Knowledge, 3, 2],
        ['UAS',          GradeType::Knowledge, 3, 3],
        ['Praktik 1',    GradeType::Skill,     2, 4],
        ['Praktik 2',    GradeType::Skill,     2, 5],
        ['Proyek',       GradeType::Skill,     3, 6],
        ['Portofolio',   GradeType::Skill,     3, 7],
    ];

    /** Template deskripsi sikap per predikat. */
    private const ATTITUDE_DESC = [
        'A' => 'Sangat baik dalam bersikap, aktif, dan bertanggung jawab.',
        'B' => 'Baik dalam bersikap dan mengikuti pembelajaran.',
        'C' => 'Cukup baik, perlu peningkatan kedisiplinan.',
        'D' => 'Perlu bimbingan lebih dalam sikap dan kedisiplinan.',
    ];

    /** Template deskripsi nilai pengetahuan per predikat. */
    private const KNOWLEDGE_DESC = [
        'A' => 'Sangat baik dalam memahami dan menerapkan konsep.',
        'B' => 'Baik dalam memahami konsep dasar dan penerapannya.',
        'C' => 'Cukup memahami materi, perlu pendalaman lebih lanjut.',
        'D' => 'Perlu bimbingan dalam memahami materi.',
    ];

    /** Template deskripsi nilai keterampilan per predikat. */
    private const SKILL_DESC = [
        'A' => 'Sangat terampil dan kreatif dalam praktik.',
        'B' => 'Terampil dalam melaksanakan tugas praktik.',
        'C' => 'Cukup terampil, perlu latihan lebih.',
        'D' => 'Perlu bimbingan dalam keterampilan praktik.',
    ];

    public function run(): void
    {
        $semester = Semester::where('is_active', true)->firstOrFail();
        $approver = User::where('username', 'kepsek')->firstOrFail();

        $subjectTeachers = SubjectTeacher::with(['schoolClass'])
            ->where('semester_id', $semester->id)
            ->get()
            ->groupBy('school_class_id');

        $classes = SchoolClass::where('academic_year_id', $semester->academic_year_id)
            ->where('is_active', true)
            ->get();

        // Profil kemampuan siswa: student_id => μ (60-95)
        $studentProfiles = $this->buildStudentProfiles($classes);

        $componentRows = [];
        $gradeRows = [];
        $existingComponentKeys = GradeComponent::query()
            ->whereIn('subject_teacher_id',
                SubjectTeacher::where('semester_id', $semester->id)->pluck('id'))
            ->get(['subject_teacher_id', 'name', 'type'])
            ->mapWithKeys(fn ($c) => [$c->subject_teacher_id.'|'.$c->name.'|'.$c->type->value => true]);

        foreach ($classes as $class) {
            $sts = $subjectTeachers->get($class->id, collect());
            $members = ClassMember::where('school_class_id', $class->id)
                ->where('status', 'aktif')
                ->pluck('student_id')
                ->all();

            if (empty($members)) {
                continue;
            }

            foreach ($sts as $st) {
                // Buat komponen hanya kalau belum ada.
                if ($existingComponentKeys->has($st->id)) {
                    // sudah ada, skip — akan diambil ulang setelah insert selesai
                } else {
                    foreach (self::COMPONENTS as [$name, $type, $weight, $sort]) {
                        $key = $st->id.'|'.$name.'|'.$type->value;
                        if ($existingComponentKeys->has($key)) {
                            continue;
                        }
                        $componentRows[] = [
                            'subject_teacher_id' => $st->id,
                            'name' => $name,
                            'type' => $type->value,
                            'weight' => $weight,
                            'sort_order' => $sort,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }
            }
        }

        // Insert komponen nilai sekaligus.
        foreach (array_chunk($componentRows, 500) as $chunk) {
            GradeComponent::query()->insert($chunk);
        }

        $this->command?->info('Komponen nilai: '.count($componentRows).' baris dibuat.');

        // Reload semua komponen dari DB supaya dapat id-nya.
        $allComponents = GradeComponent::query()
            ->whereIn('subject_teacher_id',
                SubjectTeacher::where('semester_id', $semester->id)->pluck('id'))
            ->get()
            ->groupBy('subject_teacher_id');

        $existingGradesKey = StudentGrade::query()
            ->whereIn('grade_component_id', $allComponents->flatten()->pluck('id'))
            ->get(['grade_component_id', 'student_id'])
            ->mapWithKeys(fn ($r) => [$r->grade_component_id.'|'.$r->student_id => true]);

        foreach ($classes as $class) {
            $sts = $subjectTeachers->get($class->id, collect());
            $members = ClassMember::where('school_class_id', $class->id)
                ->where('status', 'aktif')
                ->pluck('student_id')
                ->all();

            if (empty($members)) {
                continue;
            }

            foreach ($sts as $st) {
                $components = $allComponents->get($st->id, collect());
                if ($components->isEmpty()) {
                    continue;
                }

                foreach ($members as $studentId) {
                    $mu = $studentProfiles[$studentId] ?? 75;

                    foreach ($components as $component) {
                        $key = $component->id.'|'.$studentId;
                        if ($existingGradesKey->has($key)) {
                            continue;
                        }

                        $score = $this->randomScore($mu);
                        $gradeRows[] = [
                            'grade_component_id' => $component->id,
                            'student_id' => $studentId,
                            'score' => $score,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }
            }
        }

        foreach (array_chunk($gradeRows, 500) as $chunk) {
            StudentGrade::query()->insert($chunk);
        }

        $this->command?->info('Nilai siswa: '.count($gradeRows).' baris dibuat.');

        // Hitung nilai akhir dan isi report_card_details via Action.
        $calculator = new CalculateGrades;
        foreach ($classes as $class) {
            $calculator->forClass($class, $semester);
        }

        $this->command?->info('Report card details dihitung untuk '.count($classes).' kelas.');

        // Isi attitude_score + deskripsi, lalu setujui semua rapor.
        $this->finalizeReportCards($classes, $semester, $approver, $studentProfiles);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    /**
     * Buat profil kemampuan per siswa: μ antara 60–95.
     * Siswa dengan μ tinggi akan konsisten dapat nilai bagus di semua mapel.
     *
     * @param  Collection<int, SchoolClass>  $classes
     * @return array<int, float>
     */
    private function buildStudentProfiles($classes): array
    {
        $profiles = [];
        foreach ($classes as $class) {
            $members = ClassMember::where('school_class_id', $class->id)
                ->where('status', 'aktif')
                ->pluck('student_id');

            foreach ($members as $studentId) {
                if (! isset($profiles[$studentId])) {
                    $profiles[$studentId] = mt_rand(600, 950) / 10; // 60.0–95.0
                }
            }
        }

        return $profiles;
    }

    /**
     * Nilai acak di sekitar μ dengan noise ±10, dibulatkan ke 1 desimal.
     * Diklem ke rentang 0–100.
     */
    private function randomScore(float $mu): float
    {
        $noise = (mt_rand(-100, 100) / 10); // ±10
        $score = round($mu + $noise, 1);

        return max(0.0, min(100.0, $score));
    }

    private function finalizeReportCards($classes, Semester $semester, User $approver, array $studentProfiles): void
    {
        $attitudeRows = [];

        foreach ($classes as $class) {
            $members = ClassMember::where('school_class_id', $class->id)
                ->where('status', 'aktif')
                ->pluck('student_id');

            foreach ($members as $studentId) {
                $reportCard = ReportCard::where('student_id', $studentId)
                    ->where('semester_id', $semester->id)
                    ->first();

                if (! $reportCard) {
                    continue;
                }

                // Sikap didasarkan pada profil kemampuan siswa (korelasi longgar).
                $mu = $studentProfiles[$studentId] ?? 75;
                $attitudeScore = $this->muToAttitudeLetter($mu);

                // Update semua detail: isi attitude + deskripsi.
                foreach ($reportCard->details as $detail) {
                    $kLetter = ReportCardDetail::toLetterGrade($detail->knowledge_score ?? 0);
                    $sLetter = ReportCardDetail::toLetterGrade($detail->skill_score ?? 0);

                    $detail->update([
                        'attitude_score' => $attitudeScore,
                        'knowledge_desc' => self::KNOWLEDGE_DESC[$kLetter],
                        'skill_desc' => self::SKILL_DESC[$sLetter],
                    ]);
                }

                // Catatan wali kelas berdasarkan profil.
                $homeroomNote = $this->homeroomNote($mu);

                $reportCard->update([
                    'status' => ReportCardStatus::Approved->value,
                    'homeroom_notes' => $homeroomNote,
                    'approved_by' => $approver->id,
                    'approved_at' => now()->subDays(mt_rand(1, 7)),
                ]);
            }
        }
    }

    private function muToAttitudeLetter(float $mu): string
    {
        // Tambah sedikit noise supaya sikap tidak 100% korelasi dengan nilai.
        $roll = mt_rand(-15, 15);
        $effective = $mu + $roll;

        return match (true) {
            $effective >= 86 => 'A',
            $effective >= 71 => 'B',
            $effective >= 56 => 'C',
            default => 'D',
        };
    }

    private function homeroomNote(float $mu): string
    {
        $notes = [
            95 => 'Siswa sangat berprestasi dan menjadi teladan di kelas. Pertahankan terus.',
            85 => 'Siswa menunjukkan prestasi yang baik dan aktif dalam kegiatan belajar.',
            75 => 'Siswa cukup aktif dan menunjukkan perkembangan yang positif.',
            65 => 'Siswa perlu meningkatkan kedisiplinan dan ketekunan dalam belajar.',
            0 => 'Siswa memerlukan perhatian dan bimbingan lebih intensif dari orang tua.',
        ];

        foreach ($notes as $threshold => $note) {
            if ($mu >= $threshold) {
                return $note;
            }
        }

        return 'Perlu bimbingan lebih lanjut.';
    }
}
