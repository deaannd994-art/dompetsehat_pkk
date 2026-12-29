<?php

namespace App\Services;

use InvalidArgumentException;

class PhoneNormalizerService
{
    /**
     * Normalize Indonesian WhatsApp number into canonical format: 628xxxxxxxxx
     */
    public function normalize(string $raw): string
    {
        $digits = preg_replace('/\D+/', '', $raw) ?? '';

        if ($digits === '') {
            throw new InvalidArgumentException('Nomor WhatsApp wajib diisi.');
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        if (! preg_match('/^628[1-9][0-9]{6,10}$/', $digits)) {
            throw new InvalidArgumentException('Format nomor WhatsApp Indonesia tidak valid (contoh: 0812-3456-7890).');
        }

        return $digits;
    }

    /**
     * Try normalizing, returning null when invalid.
     */
    public function tryNormalize(string $raw): ?string
    {
        try {
            return $this->normalize($raw);
        } catch (InvalidArgumentException) {
            return null;
        }
    }

    /**
     * Convert canonical 628xxxxxxxxx to human-friendly 08xx-xxxx-xxxx format.
     */
    public function formatDisplay(string $canonical): string
    {
        $digits = preg_replace('/\D+/', '', $canonical) ?? '';
        if (str_starts_with($digits, '62')) {
            $local = '0'.substr($digits, 2);
        } else {
            $local = $digits;
        }

        $len = strlen($local);
        if ($len <= 4) {
            return $local;
        }
        if ($len <= 8) {
            return substr($local, 0, 4).'-'.substr($local, 4);
        }

        return substr($local, 0, 4).'-'.substr($local, 4, 4).'-'.substr($local, 8);
    }
}
