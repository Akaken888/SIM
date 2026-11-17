<?php

namespace App\Enums;

enum StudentStatus: string
{
    case Active = 'aktif';
    case Inactive = 'nonaktif';
    case Graduated = 'lulus';
    case TransferredOut = 'mutasi_keluar';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Aktif',
            self::Inactive => 'Nonaktif',
            self::Graduated => 'Lulus',
            self::TransferredOut => 'Mutasi Keluar',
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
