<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable(['user_id', 'event', 'auditable_type', 'auditable_id', 'old_values', 'new_values', 'ip_address', 'user_agent'])]
class AuditLog extends Model
{
    public const UPDATED_AT = null;

    /**
     * Indonesian names for the audited models, shown in the audit log page.
     *
     * @var array<class-string, string>
     */
    public const MODEL_LABELS = [
        User::class => 'Pengguna',
        Setting::class => 'Pengaturan',
        AcademicYear::class => 'Tahun Ajaran',
        Semester::class => 'Semester',
        Room::class => 'Ruangan',
        Subject::class => 'Mata Pelajaran',
        SchoolClass::class => 'Rombongan Belajar',
        Employee::class => 'Pegawai',
        Student::class => 'Siswa',
        Guardian::class => 'Wali Siswa',
        ClassMember::class => 'Anggota Rombel',
        StudentMutation::class => 'Mutasi Siswa',
        SubjectTeacher::class => 'Pengajar Mapel',
        StudentAttendance::class => 'Absensi Siswa',
        TeacherAttendance::class => 'Absensi Guru',
        TeachingJournal::class => 'Jurnal Mengajar',
        GradeComponent::class => 'Komponen Nilai',
        StudentGrade::class => 'Nilai Siswa',
        ReportCard::class => 'Rapor',
        ReportCardDetail::class => 'Detail Rapor',
        FeeType::class => 'Jenis Tagihan',
        Bill::class => 'Tagihan',
        Payment::class => 'Pembayaran',
        TimeSlot::class => 'Jam Pelajaran',
        Schedule::class => 'Jadwal',
        CourseMaterial::class => 'Materi Pelajaran',
        Assignment::class => 'Tugas',
        Submission::class => 'Pengumpulan Tugas',
        Announcement::class => 'Pengumuman',
    ];

    /**
     * Indonesian names for the events.
     *
     * @var array<string, string>
     */
    public const EVENT_LABELS = [
        'created' => 'Dibuat',
        'updated' => 'Diubah',
        'deleted' => 'Dihapus',
        'roles_updated' => 'Peran diubah',
        'password_reset' => 'Password direset',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /**
     * Write an audit entry for the given model, attributed to the current user.
     *
     * @param  array<string, mixed>|null  $oldValues
     * @param  array<string, mixed>|null  $newValues
     */
    public static function record(Model $auditable, string $event, ?array $oldValues, ?array $newValues): self
    {
        return static::create([
            'user_id' => auth()->id(),
            'event' => $event,
            'auditable_type' => $auditable->getMorphClass(),
            'auditable_id' => $auditable->getKey(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return MorphTo<Model, $this> */
    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    public function modelLabel(): string
    {
        return self::MODEL_LABELS[$this->auditable_type] ?? class_basename($this->auditable_type);
    }

    public function eventLabel(): string
    {
        return self::EVENT_LABELS[$this->event] ?? $this->event;
    }
}
