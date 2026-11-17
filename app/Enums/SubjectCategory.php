<?php

namespace App\Enums;

enum SubjectCategory: string
{
    case Mandatory = 'wajib';
    case Optional = 'pilihan';

    public function label(): string
    {
        return match ($this) {
            self::Mandatory => 'Wajib',
            self::Optional => 'Pilihan',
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
