<?php

namespace App;

/**
 * Pure functions: no network, no database – easy to test with a fake answer.
 */
class Holidays
{
    /** "ba" -> true, "BIH" / "1A" / "" -> false. */
    public static function isValidCountryCode(string $code): bool
    {
        return preg_match('/^[A-Za-z]{2}$/', $code) === 1;
    }

    /** Turns the raw API answer into a small list for the page, sorted by date. */
    public static function summarize(array $raw): array
    {
        $list = [];
        foreach ($raw as $h) {
            if (!is_array($h) || empty($h['date'])) {
                continue;
            }
            $english = $h['name'] ?? '';
            $list[] = [
                'date'    => $h['date'],
                'weekday' => date('l', strtotime($h['date'])),
                'name'    => $english !== '' ? $english : ($h['localName'] ?? 'Holiday'),
                'local'   => $h['localName'] ?? $english,
            ];
        }
        usort($list, fn($a, $b) => strcmp($a['date'], $b['date']));
        return $list;
    }

    /** The first holiday on or after $today (YYYY-MM-DD), or null when none is left. */
    public static function next(array $holidays, string $today): ?array
    {
        foreach ($holidays as $h) {
            if ($h['date'] >= $today) {
                return $h;
            }
        }
        return null;
    }
}