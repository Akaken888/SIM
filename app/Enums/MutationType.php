<?php

namespace App\Enums;

enum MutationType: string
{
    case In = 'masuk';
    case Out = 'keluar';

    public function label(): string
    {
        return match ($this) {
            self::In => 'Mutasi Masuk',
            self::Out => 'Mutasi Keluar',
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
