<?php
declare(strict_types=1);

namespace App\Helpers;

class Formatter
{
    /**
     * Format an ISO date string (Y-m-d or similar) into a human-readable form.
     *
     * @param string $isoDate
     * @return string e.g. "Mar 5, 2025"
     */
    public static function date(string $isoDate): string
    {
        $timestamp = strtotime($isoDate);
        if ($timestamp === false) {
            return $isoDate; // fallback to raw input
        }
        return date('M j, Y', $timestamp);
    }

    /**
     * Format a numeric amount as US dollars.
     *
     * @param float $amount
     * @return string e.g. "$1,234.56" or "-$123.45"
     */
    public static function currency(float $amount): string
    {
        $isNegative = $amount < 0;
        $abs = abs($amount);

        // number_format: two decimals, thousands separator
        $formatted = '$' . number_format($abs, 2, '.', ',');

        return $isNegative
            ? '-' . $formatted
            : $formatted;
    }
}
