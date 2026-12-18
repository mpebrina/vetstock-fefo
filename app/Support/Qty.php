<?php

namespace App\Support;

class Qty
{
    /**
     * Format angka stok/dosis untuk tampilan UI:
     * hilangkan nol di belakang koma yang tidak perlu (15.00 -> 15, 14.50 -> 14.5, 14.75 -> 14.75).
     */
    public static function format(float|int|string|null $value): string
    {
        $rounded = round((float) ($value ?? 0), 2);

        if ($rounded == 0.0) {
            $rounded = 0.0;
        }

        $formatted = number_format($rounded, 2, '.', ',');

        if (str_contains($formatted, '.')) {
            $formatted = rtrim(rtrim($formatted, '0'), '.');
        }

        return $formatted;
    }

    /**
     * Format angka stok/dosis untuk atribut value pada input HTML (tanpa pemisah ribuan).
     */
    public static function input(float|int|string|null $value): string
    {
        $rounded = round((float) ($value ?? 0), 2);

        if ($rounded == 0.0) {
            $rounded = 0.0;
        }

        $formatted = number_format($rounded, 2, '.', '');

        if (str_contains($formatted, '.')) {
            $formatted = rtrim(rtrim($formatted, '0'), '.');
        }

        return $formatted;
    }
}
