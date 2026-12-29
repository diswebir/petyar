<?php
// Jalali (Persian) calendar conversions.
// Display dates are Jalali; storage dates stay Gregorian (DATE/DATETIME).
// Leap-year rule: 33-year arithmetic cycle, verified against jdatetime
// for Jalali years 1300-1500 (see tests/run.php).
class Jalali
{
    private const MONTHS = [
        'فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور',
        'مهر','آبان','آذر','دی','بهمن','اسفند',
    ];
    private const DAYS_IN_MONTH = [31,31,31,31,31,31,30,30,30,30,30,29];
    private const LEAP_OFFSETS = [1,5,9,13,17,22,26,30]; // within 33-year cycle starting 1386

    public static function isLeap(int $jy): bool
    {
        $r = (($jy - 1386) % 33 + 33) % 33;
        return in_array($r, self::LEAP_OFFSETS, true);
    }

    public static function daysInMonth(int $jy, int $jm): int
    {
        if ($jm === 12) return self::isLeap($jy) ? 30 : 29;
        return self::DAYS_IN_MONTH[$jm - 1];
    }

    public static function monthName(int $jm): string
    {
        return self::MONTHS[$jm - 1] ?? '';
    }

    // Gregorian date -> Julian Day Number (Fliegel & Van Flandern)
    private static function g2dn(int $gy, int $gm, int $gd): int
    {
        $a = intdiv(14 - $gm, 12);
        $y = $gy + 4800 - $a;
        $m = $gm + 12 * $a - 3;
        return $gd + intdiv(153 * $m + 2, 5) + 365 * $y
            + intdiv($y, 4) - intdiv($y, 100) + intdiv($y, 400) - 32045;
    }

    // Julian Day Number -> Gregorian date
    private static function dn2g(int $jdn): array
    {
        $a = $jdn + 32044;
        $b = intdiv(4 * $a + 3, 146097);
        $c = $a - intdiv(146097 * $b, 4);
        $d = intdiv(4 * $c + 3, 1461);
        $e = $c - intdiv(1461 * $d, 4);
        $m = intdiv(5 * $e + 2, 153);
        $day = $e - intdiv(153 * $m + 2, 5) + 1;
        $month = $m + 3 - 12 * intdiv($m, 10);
        $year = 100 * $b + $d - 4800 + intdiv($m, 10);
        return [$year, $month, $day];
    }

    // JDN of Jalali new year (1 Farvardin) of year $jy. Anchor: 1400-01-01 = 2021-03-21.
    private static function yearStartJdn(int $jy): int
    {
        static $cache = [];
        if (isset($cache[$jy])) return $cache[$jy];
        $jdn = self::g2dn(2021, 3, 21);
        if ($jy >= 1400) {
            for ($y = 1400; $y < $jy; $y++) $jdn += self::isLeap($y) ? 366 : 365;
        } else {
            for ($y = 1399; $y >= $jy; $y--) $jdn -= self::isLeap($y) ? 366 : 365;
        }
        $cache[$jy] = $jdn;
        return $jdn;
    }

    /** @return array{0:int,1:int,2:int} [jy,jm,jd] */
    public static function fromGregorian(int $gy, int $gm, int $gd): array
    {
        $jdn = self::g2dn($gy, $gm, $gd);
        // Estimate then correct.
        $jy = $gy - 621;
        while ($jdn < self::yearStartJdn($jy)) $jy--;
        while ($jdn >= self::yearStartJdn($jy + 1)) $jy++;
        $doy = $jdn - self::yearStartJdn($jy); // 0-based day of Jalali year
        $jm = 1;
        while ($doy >= self::daysInMonth($jy, $jm)) {
            $doy -= self::daysInMonth($jy, $jm);
            $jm++;
        }
        return [$jy, $jm, $doy + 1];
    }

    /** @return array{0:int,1:int,2:int} [gy,gm,gd] */
    public static function toGregorian(int $jy, int $jm, int $jd): array
    {
        $jdn = self::yearStartJdn($jy);
        for ($m = 1; $m < $jm; $m++) $jdn += self::daysInMonth($jy, $m);
        $jdn += $jd - 1;
        return self::dn2g($jdn);
    }

    public static function isValid(int $jy, int $jm, int $jd): bool
    {
        if ($jm < 1 || $jm > 12 || $jd < 1) return false;
        return $jd <= self::daysInMonth($jy, $jm);
    }

    /** Gregorian Y-m-d -> Jalali string "1405/10/06" (or with month name). */
    public static function formatDate(?string $gregDate, bool $withMonthName = false, bool $persianDigits = true): string
    {
        if (!$gregDate) return '—';
        $parts = explode('-', substr($gregDate, 0, 10));
        if (count($parts) !== 3) return '—';
        [$jy, $jm, $jd] = self::fromGregorian((int)$parts[0], (int)$parts[1], (int)$parts[2]);
        $s = $withMonthName
            ? sprintf('%d %s %d', $jd, self::monthName($jm), $jy)
            : sprintf('%04d/%02d/%02d', $jy, $jm, $jd);
        return $persianDigits ? fa_digits($s) : $s;
    }

    /** Parse user Jalali input "1405/10/06" or "1405-10-6" (Persian/Arabic digits ok) -> Gregorian Y-m-d or null. */
    public static function parseInput(?string $input): ?string
    {
        if ($input === null) return null;
        $s = normalize_digits(trim($input));
        $s = str_replace(['/', '\\'], '-', $s);
        if (!preg_match('/^(\d{3,4})-(\d{1,2})-(\d{1,2})$/', $s, $m)) return null;
        $jy = (int)$m[1]; $jm = (int)$m[2]; $jd = (int)$m[3];
        if (!self::isValid($jy, $jm, $jd)) return null;
        [$gy, $gm, $gd] = self::toGregorian($jy, $jm, $jd);
        return sprintf('%04d-%02d-%02d', $gy, $gm, $gd);
    }

    /** Gregorian Y-m-d -> Jalali input value "1405/10/06" (latin digits, for form fields). */
    public static function toInputValue(?string $gregDate): string
    {
        if (!$gregDate) return '';
        $parts = explode('-', substr($gregDate, 0, 10));
        if (count($parts) !== 3) return '';
        [$jy, $jm, $jd] = self::fromGregorian((int)$parts[0], (int)$parts[1], (int)$parts[2]);
        return sprintf('%04d/%02d/%02d', $jy, $jm, $jd);
    }

    /** Build a Jalali month grid for calendars: weeks starting Saturday. */
    public static function monthGrid(int $jy, int $jm): array
    {
        $dim = self::daysInMonth($jy, $jm);
        [$gy, $gm, $gd] = self::toGregorian($jy, $jm, 1);
        // Weekday of Gregorian date: 0=Sunday (PHP date('w'))
        $w = (int)date('w', mktime(12, 0, 0, $gm, $gd, $gy));
        // Convert to Saturday-first index: Sat=0 ... Fri=6
        $offset = ($w + 1) % 7;
        $weeks = [];
        $day = 1;
        $week = array_fill(0, $offset, null);
        while ($day <= $dim) {
            $week[] = $day;
            if (count($week) === 7) { $weeks[] = $week; $week = []; }
            $day++;
        }
        if ($week) { while (count($week) < 7) $week[] = null; $weeks[] = $week; }
        return ['days_in_month' => $dim, 'first_offset' => $offset, 'weeks' => $weeks];
    }

    public static function nextMonth(int $jy, int $jm): array
    {
        return $jm === 12 ? [$jy + 1, 1] : [$jy, $jm + 1];
    }
    public static function prevMonth(int $jy, int $jm): array
    {
        return $jm === 1 ? [$jy - 1, 12] : [$jy, $jm - 1];
    }
}
