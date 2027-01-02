<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Jalaali (Persian) calendar conversion.
 * Port of the Borkowski algorithm as implemented by jalaali-js (MIT, see
 * THIRD-PARTY-LICENSES/jalaali-js-MIT.txt). Exact for Jalaali years -61..3177.
 */
final class Jalali
{
    private const BREAKS = [-61, 9, 38, 199, 426, 686, 756, 818, 1111, 1181, 1210, 1635, 2060, 2097, 2192, 2262, 2324, 2394, 2456, 3178];

    /** @var list<string> */
    private const MONTH_NAMES = ['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'];

    /** Saturday-first weekday names: index 0 = Saturday … 6 = Friday. */
    private const WEEKDAY_NAMES = ['شنبه', 'یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه'];

    private static function div(int $a, int $b): int
    {
        return intdiv($a, $b);
    }

    private static function mod(int $a, int $b): int
    {
        return $a - intdiv($a, $b) * $b;
    }

    /** @return array{gy:int, march:int, jump:int, n:int} */
    private static function jalCalCore(int $jy): array
    {
        $gy = $jy + 621;
        $leapJ = -14;
        $jp = self::BREAKS[0];
        $jump = 0;
        $count = count(self::BREAKS);
        for ($i = 1; $i < $count; $i++) {
            $jm = self::BREAKS[$i];
            $jump = $jm - $jp;
            if ($jy < $jm) {
                break;
            }
            $leapJ += self::div($jump, 33) * 8 + self::div(self::mod($jump, 33), 4);
            $jp = $jm;
        }
        $n = $jy - $jp;
        $leapJ += self::div($n, 33) * 8 + self::div(self::mod($n, 33) + 3, 4);
        if (self::mod($jump, 33) === 4 && $jump - $n === 4) {
            $leapJ++;
        }
        $leapG = self::div($gy, 4) - self::div((self::div($gy, 100) + 1) * 3, 4) - 150;
        $march = 20 + $leapJ - $leapG;
        return ['gy' => $gy, 'march' => $march, 'jump' => $jump, 'n' => $n];
    }

    private static function leapFromCycle(int $jump, int $n): int
    {
        $adjusted = $n;
        if ($jump - $n < 6) {
            $adjusted = $n - $jump + self::div($jump + 4, 33) * 33;
        }
        $leap = self::mod(self::mod($adjusted + 1, 33) - 1, 4);
        if ($leap === -1) {
            $leap = 4;
        }
        return $leap;
    }

    public static function isLeap(int $jy): bool
    {
        // jalCalLeap path
        $jp = self::BREAKS[0];
        $jump = 0;
        $count = count(self::BREAKS);
        for ($i = 1; $i < $count; $i++) {
            $jm = self::BREAKS[$i];
            $jump = $jm - $jp;
            if ($jy < $jm) {
                break;
            }
            $jp = $jm;
        }
        return self::leapFromCycle($jump, $jy - $jp) === 0;
    }

    public static function monthLength(int $jy, int $jm): int
    {
        if ($jm <= 6) {
            return 31;
        }
        if ($jm <= 11) {
            return 30;
        }
        return self::isLeap($jy) ? 30 : 29;
    }

    public static function isValid(int $jy, int $jm, int $jd): bool
    {
        return $jm >= 1 && $jm <= 12 && $jd >= 1 && $jd <= self::monthLength($jy, $jm);
    }

    public static function g2d(int $gy, int $gm, int $gd): int
    {
        $d = self::div(($gy + self::div($gm - 8, 6) + 100100) * 1461, 4)
            + self::div(153 * self::mod($gm + 9, 12) + 2, 5)
            + $gd - 34840408;
        $d = $d - self::div(self::div($gy + 100100 + self::div($gm - 8, 6), 100) * 3, 4) + 752;
        return $d;
    }

    /** @return array{gy:int, gm:int, gd:int} */
    public static function d2g(int $jdn): array
    {
        $j = 4 * $jdn + 139361631;
        $j += self::div(self::div(4 * $jdn + 183187720, 146097) * 3, 4) * 4 - 3908;
        $i = self::div(self::mod($j, 1461), 4) * 5 + 308;
        $gd = self::div(self::mod($i, 153), 5) + 1;
        $gm = self::mod(self::div($i, 153), 12) + 1;
        $gy = self::div($j, 1461) - 100100 + self::div(8 - $gm, 6);
        return ['gy' => $gy, 'gm' => $gm, 'gd' => $gd];
    }

    public static function j2d(int $jy, int $jm, int $jd): int
    {
        $r = self::jalCalCore($jy);
        return self::g2d($r['gy'], 3, $r['march']) + ($jm - 1) * 31 - self::div($jm, 7) * ($jm - 7) + $jd - 1;
    }

    /** @return array{jy:int, jm:int, jd:int} */
    public static function d2j(int $jdn): array
    {
        $gy = self::d2g($jdn)['gy'];
        $jy = min($gy - 621, 3177);
        $r = self::jalCalCore($jy);
        $leap = self::leapFromCycle($r['jump'], $r['n']);
        $jdn1f = self::g2d($r['gy'], 3, $r['march']);
        $k = $jdn - $jdn1f;
        if ($k >= 0) {
            if ($k <= 185) {
                return ['jy' => $jy, 'jm' => 1 + self::div($k, 31), 'jd' => self::mod($k, 31) + 1];
            }
            $k -= 186;
        } else {
            $jy -= 1;
            $k += 179;
            if ($leap === 1) {
                $k += 1;
            }
        }
        return ['jy' => $jy, 'jm' => 7 + self::div($k, 30), 'jd' => self::mod($k, 30) + 1];
    }

    /** @return array{jy:int, jm:int, jd:int} */
    public static function toJalaali(int $gy, int $gm, int $gd): array
    {
        return self::d2j(self::g2d($gy, $gm, $gd));
    }

    /** @return array{gy:int, gm:int, gd:int} */
    public static function toGregorian(int $jy, int $jm, int $jd): array
    {
        return self::d2g(self::j2d($jy, $jm, $jd));
    }

    /** @return array{jy:int, jm:int, jd:int} */
    public static function fromDateTime(\DateTimeInterface $dt): array
    {
        return self::toJalaali((int)$dt->format('Y'), (int)$dt->format('m'), (int)$dt->format('d'));
    }

    /** Gregorian Y-m-d from a Jalali date. */
    public static function jalaliToGregorianString(int $jy, int $jm, int $jd): string
    {
        $g = self::toGregorian($jy, $jm, $jd);
        return sprintf('%04d-%02d-%02d', $g['gy'], $g['gm'], $g['gd']);
    }

    /**
     * Parse a Jalali date text like "1405/09/24", "1405-9-2" or with Persian digits.
     * Returns Gregorian Y-m-d or null.
     */
    public static function parseJalali(string $text): ?string
    {
        $text = trim(str_replace(['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'], ['0','1','2','3','4','5','6','7','8','9'], $text));
        if ($text === '') {
            return null;
        }
        $parts = preg_split('/[\/\-\.]/', $text) ?: [];
        if (count($parts) !== 3 || !ctype_digit(ltrim($parts[0], '+')) ) {
            return null;
        }
        [$jy, $jm, $jd] = array_map('intval', $parts);
        if (!self::isValid($jy, $jm, $jd)) {
            return null;
        }
        return self::jalaliToGregorianString($jy, $jm, $jd);
    }

    /** Saturday-first weekday index (0=Sat … 6=Fri) for a Gregorian Y-m-d date. */
    public static function weekdaySaturdayFirst(string $ymd): int
    {
        $ts = strtotime($ymd . ' 12:00:00');
        if ($ts === false) {
            return 0;
        }
        $w = (int)date('w', $ts); // 0=Sunday..6=Saturday
        return ($w + 1) % 7;
    }

    public static function monthName(int $jm): string
    {
        return self::MONTH_NAMES[$jm - 1] ?? '';
    }

    public static function weekdayName(int $satFirstIndex): string
    {
        return self::WEEKDAY_NAMES[$satFirstIndex] ?? '';
    }

    /** @return list<string> */
    public static function monthNames(): array
    {
        return self::MONTH_NAMES;
    }

    /** @return list<string> */
    public static function weekdayNames(): array
    {
        return self::WEEKDAY_NAMES;
    }

    /**
     * Format a Gregorian datetime/date string (Y-m-d or Y-m-d H:i:s) as Jalali.
     * $pattern tokens: Y m d H i s F (month name) w (weekday name)
     */
    public static function format(?string $gregorian, string $pattern = 'Y/m/d'): string
    {
        if ($gregorian === null || $gregorian === '') {
            return '—';
        }
        $ts = strtotime($gregorian);
        if ($ts === false) {
            return '—';
        }
        $j = self::toJalaali((int)date('Y', $ts), (int)date('m', $ts), (int)date('d', $ts));
        $map = [
            'Y' => (string)$j['jy'],
            'm' => sprintf('%02d', $j['jm']),
            'd' => sprintf('%02d', $j['jd']),
            'H' => date('H', $ts),
            'i' => date('i', $ts),
            's' => date('s', $ts),
            'F' => self::monthName($j['jm']),
            'w' => self::weekdayName(self::weekdaySaturdayFirst(date('Y-m-d', $ts))),
            'n' => (string)$j['jm'],
            'j' => (string)$j['jd'],
        ];
        return strtr($pattern, $map);
    }

    /** Jalali year of today (app timezone is set by bootstrap). */
    public static function currentYear(): int
    {
        $j = self::toJalaali((int)date('Y'), (int)date('m'), (int)date('d'));
        return $j['jy'];
    }
}
