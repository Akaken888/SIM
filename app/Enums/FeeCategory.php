<?php

namespace App\Enums;

enum FeeCategory: string
{
    case SPP = 'spp';
    case Building = 'gedung';
    case Activity = 'kegiatan';
    case Other = 'lainnya';

    public function label(): string
    {
        return match ($this) {
            self::SPP => 'SPP',
            self::Building => 'Uang Gedung',
            self::Activity => 'Kegiatan',
            self::Other => 'Lainnya',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::SPP => 'teal',
            self::Building => 'amber',
            self::Activity => 'slate',
            self::Other => 'slate',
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
