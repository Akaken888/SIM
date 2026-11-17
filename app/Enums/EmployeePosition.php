<?php

namespace App\Enums;

enum EmployeePosition: string
{
    case Teacher = 'guru';
    case Staff = 'tendik';

    public function label(): string
    {
        return match ($this) {
            self::Teacher => 'Guru',
            self::Staff => 'Tenaga Kependidikan',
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
