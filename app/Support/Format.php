<?php

namespace App\Support;

use DateTimeInterface;
use Illuminate\Support\Carbon;

/**
 * Indonesian display formats (DD/MM/YYYY, Rp).
 */
final class Format
{
    public static function date(?DateTimeInterface $date): string
    {
        return $date === null ? '-' : Carbon::instance($date)->format('d/m/Y');
    }

    public static function dateTime(?DateTimeInterface $date): string
    {
        return $date === null ? '-' : Carbon::instance($date)->format('d/m/Y H:i');
    }

    /**
     * E.g. "Senin, 05 Oktober 2026".
     */
    public static function longDate(?DateTimeInterface $date): string
    {
        return $date === null ? '-' : Carbon::instance($date)->locale('id')->translatedFormat('l, d F Y');
    }
}
