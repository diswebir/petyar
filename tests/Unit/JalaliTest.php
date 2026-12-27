<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\Jalali;
use Tests\Support\TestCase;

final class JalaliTest extends TestCase
{
    public function testKnownGregorianToJalaliDates(): void
    {
        $this->assertSame([1405, 9, 24], Jalali::toJalali(2026, 12, 15));
        $this->assertSame([1403, 1, 1], Jalali::toJalali(2024, 3, 20));
        $this->assertSame([1404, 1, 1], Jalali::toJalali(2025, 3, 21));
        $this->assertSame([1400, 12, 29], Jalali::toJalali(2022, 3, 20));
        $this->assertSame([1401, 1, 1], Jalali::toJalali(2022, 3, 21));
    }

    public function testKnownJalaliToGregorianDates(): void
    {
        $this->assertSame([2026, 12, 15], Jalali::toGregorian(1405, 9, 24));
        $this->assertSame([2024, 3, 20], Jalali::toGregorian(1403, 1, 1));
        $this->assertSame([2025, 3, 20], Jalali::toGregorian(1403, 12, 30));
    }

    public function testRoundTripAcrossYears(): void
    {
        foreach (range(1395, 1410) as $year) {
            $this->assertSame([$year, 1, 1], Jalali::toJalali(...Jalali::toGregorian($year, 1, 1)));
            $this->assertSame([$year, 12, 29], Jalali::toJalali(...Jalali::toGregorian($year, 12, 29)));
        }
    }

    public function testLeapYearsAndMonthLengths(): void
    {
        $this->assertTrue(Jalali::isLeap(1403), '1403 must be a leap year (30 Esfand).');
        $this->assertSame(30, Jalali::daysInMonth(1403, 12));
        $this->assertSame(31, Jalali::daysInMonth(1404, 1));
        $this->assertSame(30, Jalali::daysInMonth(1404, 7));
        $this->assertSame(29, Jalali::daysInMonth(1404, 12));
        $this->assertSame(366, Jalali::daysInYear(1403));
        $this->assertSame(365, Jalali::daysInYear(1404));
    }

    public function testParseJalaliWithPersianDigits(): void
    {
        $this->assertSame('2026-12-15', Jalali::parseJalali('۱۴۰۵/۰۹/۲۴'));
        $this->assertSame('2026-12-15', Jalali::parseJalali('1405-09-24'));
        $this->assertSame(null, Jalali::parseJalali('1405/13/01'));
        $this->assertSame(null, Jalali::parseJalali('not-a-date'));
    }

    public function testFormatting(): void
    {
        $this->assertSame('1405/09/24', Jalali::format('2026-12-15', 'Y/m/d'));
        $this->assertSame('1405/09/24 14:05', Jalali::format('2026-12-15 14:05:00', 'Y/m/d H:i'));
        $this->assertSame('24 آذر 1405', Jalali::format('2026-12-15', 'j F Y'));
        $this->assertSame('', Jalali::format(null));
    }

    public function testMonthGridStartsOnSaturday(): void
    {
        $grid = Jalali::monthGrid(1405, 9);
        $this->assertSame(1, $grid['start_weekday'], '1 Azar 1405 (2026-11-22) is a Sunday.');
        $this->assertSame(42, count($grid['cells']));
    }

    public function testHelpersUseJalali(): void
    {
        $this->assertSame('۱۴۰۵/۰۹/۲۴', jdate('2026-12-15'));
        $this->assertSame('1405/09/24', jdate('2026-12-15', 'Y/m/d', false));
        $this->assertSame('2026-12-15', parse_date_input('1405/09/24'));
    }
}
