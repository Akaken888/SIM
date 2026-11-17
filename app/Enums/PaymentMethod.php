<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Cash = 'tunai';
    case Transfer = 'transfer';
    case QRIS = 'qris';

    public function label(): string
    {
        return match ($this) {
            self::Cash => 'Tunai',
            self::Transfer => 'Transfer Bank',
            self::QRIS => 'QRIS',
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
