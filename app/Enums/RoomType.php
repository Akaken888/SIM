<?php

namespace App\Enums;

enum RoomType: string
{
    case Classroom = 'kelas';
    case Laboratory = 'lab';
    case Hall = 'aula';
    case Other = 'lainnya';

    public function label(): string
    {
        return match ($this) {
            self::Classroom => 'Ruang Kelas',
            self::Laboratory => 'Laboratorium',
            self::Hall => 'Aula',
            self::Other => 'Lainnya',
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
