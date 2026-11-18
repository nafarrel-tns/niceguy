<?php

namespace App\Support;

class Fmt
{
    public static function rupiah(float|int|string|null $n): string
    {
        return 'Rp'.number_format((float) $n, 0, ',', '.');
    }

    public static function pct(float|int|string|null $n): string
    {
        return number_format((float) $n, 2, ',', '.').'%';
    }

    public static function date($d, string $fmt = 'd M Y'): string
    {
        return $d ? $d->locale('id')->translatedFormat($fmt) : '—';
    }
}
