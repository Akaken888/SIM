<?php

namespace App\Enums;

enum GradeType: string
{
    case Knowledge = 'pengetahuan';
    case Skill = 'keterampilan';

    public function label(): string
    {
        return match ($this) {
            self::Knowledge => 'Pengetahuan',
            self::Skill => 'Keterampilan',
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
