<?php

namespace App\Enums;

enum AnnouncementTarget: string
{
    case All = 'semua';
    case Role = 'role';
    case ClassGroup = 'class';

    public function label(): string
    {
        return match ($this) {
            self::All => 'Semua',
            self::Role => 'Per Peran',
            self::ClassGroup => 'Per Rombel',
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
