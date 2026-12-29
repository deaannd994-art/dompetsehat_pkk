<?php

use App\Helpers\CurrencyHelper;

if (! function_exists('format_rp')) {
    function format_rp(int|float $amount): string
    {
        return CurrencyHelper::formatRp($amount);
    }
}

if (! function_exists('format_rp_short')) {
    function format_rp_short(int|float $amount): string
    {
        return CurrencyHelper::formatRpShort($amount);
    }
}
