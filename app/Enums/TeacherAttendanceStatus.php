<?php

namespace App\Enums;

enum TeacherAttendanceStatus: string
{
    case Present = 'hadir';
    case Sick = 'sakit';
    case Permission = 'izin';
    case Absent = 'alpa';
    case Official = 'dinas';

    public function label(): string
    {
        return match ($this) {
            self::Present => 'Hadir',
            self::Sick => 'Sakit',
            self::Permission => 'Izin',
            self::Absent => 'Alpa',
            self::Official => 'Dinas',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Present => 'green',
            self::Sick => 'amber',
            self::Permission => 'teal',
            self::Absent => 'red',
            self::Official => 'slate',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case): array => [$case->value => $case->label()])
            ->all();
    }
}
