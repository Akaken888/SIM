<?php

namespace App\Enums;

enum FeePeriod: string
{
    case Monthly = 'bulanan';
    case Semester = 'semester';
    case Yearly = 'tahunan';
    case Once = 'sekali';

    public function label(): string
    {
        return match ($this) {
            self::Monthly => 'Bulanan',
            self::Semester => 'Per Semester',
            self::Yearly => 'Tahunan',
            self::Once => 'Sekali Bayar',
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
