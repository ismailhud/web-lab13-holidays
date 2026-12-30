<?php

require __DIR__ . '/../../vendor/autoload.php';

use App\Holidays;
use App\HolidaysClient;

header('Content-Type: application/json');

$country = strtoupper(trim($_GET['country'] ?? 'BA'));
$year = (int) ($_GET['year'] ?? date('Y'));

if (!Holidays::isValidCountryCode($country) || $year < 2000 || $year > 2100) {
    http_response_code(400);
    echo json_encode(['error' => 'Use a two-letter country code (e.g. BA) and a year between 2000 and 2100.']);
    exit;
}

try {
    $holidays = Holidays::summarize((new HolidaysClient())->fetch($year, $country));

    if ($holidays === []) {
        http_response_code(404);
        echo json_encode(['error' => 'No public holidays found for ' . $country . ' in ' . $year . '.']);
        exit;
    }

    echo json_encode([
        'country'  => $country,
        'year'     => $year,
        'count'    => count($holidays),
        'next'     => Holidays::next($holidays, date('Y-m-d')),
        'holidays' => $holidays,
    ]);
} catch (\RuntimeException $e) {
    http_response_code(502);
    echo json_encode(['error' => $e->getMessage()]);
}