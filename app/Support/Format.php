<?php

namespace App\Support;

class Format
{
    // 34500 -> "Rp 34.500"
    public static function rupiah(int|float|string|null $amount): string
    {
        return 'Rp ' . number_format((float) ($amount ?? 0), 0, ',', '.');
    }

    // 12.5 -> "12,5" ; 120.0 -> "120" ; 1200 -> "1.200"
    public static function qty(int|float|string|null $qty): string
    {
        $text = number_format((float) ($qty ?? 0), 3, ',', '.');

        return rtrim(rtrim($text, '0'), ',');
    }
}
