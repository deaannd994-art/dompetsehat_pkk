<?php

namespace App\Helpers;

class CurrencyHelper
{
    public static function formatRp(int|float $amount): string
    {
        $rounded = (int) round($amount);
        if ($rounded < 0) {
            return '-Rp'.number_format(abs($rounded), 0, ',', '.');
        }

        return 'Rp'.number_format($rounded, 0, ',', '.');
    }

    public static function formatRpShort(int|float $amount): string
    {
        $rounded = (int) round($amount);
        $abs = abs($rounded);
        $prefix = $rounded < 0 ? '-Rp' : 'Rp';

        if ($abs >= 1_000_000) {
            $decimals = $abs % 1_000_000 === 0 ? 0 : 1;
            $val = number_format($abs / 1_000_000, $decimals, ',', '.');

            return $prefix.$val.' jt';
        }

        if ($abs >= 1_000) {
            return $prefix.(int) round($abs / 1_000).' rb';
        }

        return $prefix.$abs;
    }

    public static function formatDecimalId(float $value, int $decimals = 1): string
    {
        $rounded = round($value, $decimals);

        if (fmod($rounded, 1.0) === 0.0) {
            return (string) (int) $rounded;
        }

        return str_replace('.', ',', rtrim(rtrim(number_format($rounded, $decimals, '.', ''), '0'), '.'));
    }
}
