<?php

namespace App\Enums;

enum BillStatus: string
{
    case Unpaid = 'belum_bayar';
    case Partial = 'cicilan';
    case Paid = 'lunas';

    public function label(): string
    {
        return match ($this) {
            self::Unpaid => 'Belum Bayar',
            self::Partial => 'Cicilan',
            self::Paid => 'Lunas',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Unpaid => 'red',
            self::Partial => 'amber',
            self::Paid => 'green',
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
