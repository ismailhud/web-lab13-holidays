# Public Holidays

![CI](https://github.com/<ismailhud>/web-lab13-holidays/actions/workflows/ci.yml/badge.svg)

**Live:** https://web-lab13-holidays-production-d6689e4c.up.railway.app

A small app: the page calls our own endpoint `api/holidays.php?country=BA&year=2027`,
which calls the Nager.Date API and returns only what the page needs as JSON.
The browser never calls the public API directly.

## Run locally

    composer install
    php -S localhost:8000 -t public
    vendor/bin/phpunit

## Structure

- `src/HolidaysClient.php` – the only class that talks to Nager.Date
- `src/Holidays.php` – pure functions (summarize, next, isValidCountryCode), unit-tested
- `public/api/holidays.php` – our endpoint: GET api/holidays.php?country=BA&year=2027 → JSON (400 / 404 / 502 on errors)
- `public/api/health.php` – shows the live commit
- `tests/HolidaysTest.php` – 5 unit tests with fake API answers (no network)
- `.github/workflows/ci.yml` – runs the tests on every push to main and on pull requests

## Red run (not deployed)

RED-RUN-LINK-HERE