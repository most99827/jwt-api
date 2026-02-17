<?php

if (!function_exists('calculateDuration')) {
    /**
     * Calculate duration between two dates and return formatted string
     *
     * @param string|null $beginDate Start date
     * @param string|null $endDate End date
     * @return string Formatted duration (e.g., "2h 30m" or "45 min")
     */
    function calculateDuration($beginDate, $endDate): string
    {
        if (!$endDate || !$beginDate) {
            return '-';
        }

        $begin = \Carbon\Carbon::parse($beginDate);
        $end = \Carbon\Carbon::parse($endDate);
        $diffInMinutes = round($begin->diffInMinutes($end));

        if ($diffInMinutes < 60) {
            return $diffInMinutes . ' min';
        }

        $hours = floor($diffInMinutes / 60);
        $minutes = $diffInMinutes % 60;
        return $hours . 'h ' . $minutes . 'm';
    }
}
