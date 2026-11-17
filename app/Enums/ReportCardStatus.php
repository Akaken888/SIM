<?php

namespace App\Enums;

enum ReportCardStatus: string
{
    case Draft = 'draft';
    case Finalized = 'finalized';
    case Approved = 'approved';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Finalized => 'Selesai',
            self::Approved => 'Disetujui',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Draft => 'slate',
            self::Finalized => 'amber',
            self::Approved => 'green',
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
