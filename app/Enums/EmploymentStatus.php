<?php

namespace App\Enums;

enum EmploymentStatus: string
{
    case PNS = 'pns';
    case Honorer = 'honorer';
    case GTT = 'gtt';
    case PTT = 'ptt';

    public function label(): string
    {
        return match ($this) {
            self::PNS => 'PNS',
            self::Honorer => 'Honorer',
            self::GTT => 'Guru Tidak Tetap',
            self::PTT => 'Pegawai Tidak Tetap',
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
