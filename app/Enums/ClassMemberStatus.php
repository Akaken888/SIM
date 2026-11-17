<?php

namespace App\Enums;

enum ClassMemberStatus: string
{
    case Active = 'aktif';
    case Transferred = 'pindah';
    case Promoted = 'naik_kelas';
    case Graduated = 'lulus';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Aktif',
            self::Transferred => 'Pindah',
            self::Promoted => 'Naik Kelas',
            self::Graduated => 'Lulus',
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
