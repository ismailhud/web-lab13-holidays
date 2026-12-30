<?php

namespace App;

/**
 * The only class that talks to the public API (Nager.Date).
 */
class HolidaysClient
{
    private const BASE_URL = 'https://date.nager.at/api/v3/PublicHolidays/';

    /** The raw list of public holidays, or [] when the API has no data for this country. */
    public function fetch(int $year, string $countryCode): array
    {
        $url = self::BASE_URL . $year . '/' . rawurlencode($countryCode);

        $context = stream_context_create([
            'http' => [
                'timeout' => 8,
                'ignore_errors' => true,
                'header' => "Accept: application/json\r\nUser-Agent: web-lab13-holidays\r\n",
            ],
        ]);

        $body = @file_get_contents($url, false, $context);
        if ($body === false) {
            throw new \RuntimeException('Nager.Date could not be reached.');
        }

        // After a redirect PHP keeps the headers of every answer: the last "HTTP/..." line is the final status.
        $status = 0;
        foreach ($http_response_header ?? [] as $header) {
            if (preg_match('#^HTTP/\S+\s+(\d{3})#', $header, $m)) {
                $status = (int) $m[1];
            }
        }

        if ($status === 404 || $status === 204 || trim($body) === '') {
            return [];
        }
        if ($status !== 200) {
            throw new \RuntimeException('Nager.Date answered with status ' . $status . '.');
        }

        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new \RuntimeException('Nager.Date did not send JSON.');
        }
        return $data;
    }
}