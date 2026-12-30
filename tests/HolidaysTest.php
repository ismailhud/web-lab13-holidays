<?php

use App\Holidays;
use PHPUnit\Framework\TestCase;

class HolidaysTest extends TestCase
{
    public function test_summarize_keeps_only_what_the_page_needs_sorted_by_date(): void
    {
        $raw = [
            ['date' => '2027-03-01', 'localName' => 'Dan nezavisnosti', 'name' => 'Independence Day',
             'countryCode' => 'BA', 'fixed' => true, 'global' => true, 'types' => ['Public']],
            ['date' => '2027-01-01', 'localName' => 'Nova godina', 'name' => "New Year's Day",
             'countryCode' => 'BA', 'fixed' => true, 'global' => true, 'types' => ['Public']],
        ];

        $this->assertSame(
            [
                ['date' => '2027-01-01', 'weekday' => 'Friday', 'name' => "New Year's Day", 'local' => 'Nova godina'],
                ['date' => '2027-03-01', 'weekday' => 'Monday', 'name' => 'Independence Day', 'local' => 'Dan nezavisnosti'],
            ],
            Holidays::summarize($raw)
        );
    }

    public function test_summarize_empty_answer_returns_empty_list(): void
    {
        $this->assertSame([], Holidays::summarize([]));
    }

    public function test_summarize_missing_english_name_uses_local_name(): void
    {
        $raw = [['date' => '2027-05-01', 'localName' => 'Praznik rada']];

        $this->assertSame('Praznik rada', Holidays::summarize($raw)[0]['name']);
    }

    public function test_next_returns_the_first_holiday_from_today(): void
    {
        $list = Holidays::summarize([
            ['date' => '2027-01-01', 'name' => "New Year's Day"],
            ['date' => '2027-03-01', 'name' => 'Independence Day'],
        ]);

        $this->assertSame('Independence Day', Holidays::next($list, '2027-02-10')['name']);
        $this->assertNull(Holidays::next($list, '2027-12-31'));
    }

    public function test_country_code_must_be_two_letters(): void
    {
        $this->assertTrue(Holidays::isValidCountryCode('ba'));
        $this->assertFalse(Holidays::isValidCountryCode('BIH'));
        $this->assertFalse(Holidays::isValidCountryCode(''));
    }
}