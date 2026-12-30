<?php
namespace App\Support;
use DateTimeInterface;
/**
 * Gregorian <-> Jalali conversion (arithmetic 33-year cycle, validated
 * against reference implementations). Storage stays Gregorian; this
 * class is only for display and for accepting Jalali input parts.
 */
class Jalali
{
    private static function tdiv(int $a, int $b): int
    {
        $q = intdiv(abs($a), abs($b));
        return (($a < 0) !== ($b < 0)) ? -$q : $q;
    }
    private static function mod(int $a, int $b): int { return $a - self::tdiv($a, $b) * $b; }

    /** @return array{0:int,1:int} [gregorianYear, marchDay] Farvardin-1 is March <marchDay> */
    private static function jalCal(int $jy): array
    {
        $breaks = [-61,9,38,199,426,686,756,818,1111,1181,1210,1635,2060,2097,2192,2262,2324,2394,2456,3178];
        $gy = $jy + 621; $leapJ = -14; $jp = $breaks[0]; $jump = 0;
        foreach (array_slice($breaks, 1) as $jm) {
            $jump = $jm - $jp;
            if ($jy < $jm) break;
            $leapJ += self::tdiv($jump, 33) * 8 + self::tdiv(self::mod($jump, 33), 4);
            $jp = $jm;
        }
        $n = $jy - $jp;
        $leapJ += self::tdiv($n, 33) * 8 + self::tdiv(self::mod($n, 33) + 3, 4);
        if (self::mod($jump, 33) === 4 && $jump - $n === 4) $leapJ++;
        $leapG = self::tdiv($gy, 4) - self::tdiv((self::tdiv($gy, 100) + 1) * 3, 4) - 150;
        $march = 20 + $leapJ - $leapG;
        return [$gy, $march];
    }
    private static function g2d(int $gy, int $gm, int $gd): int
    {
        $a = self::tdiv(14 - $gm, 12); $y = $gy + 4800 - $a; $m = $gm + 12 * $a - 3;
        return $gd + self::tdiv(153 * $m + 2, 5) + 365 * $y + self::tdiv($y, 4) - self::tdiv($y, 100) + self::tdiv($y, 400) - 32045;
    }
    /** @return array{0:int,1:int,2:int} */
    private static function d2g(int $jdn): array
    {
        $a = $jdn + 32044; $b = self::tdiv(4 * $a + 3, 146097); $c = $a - self::tdiv(146097 * $b, 4);
        $d = self::tdiv(4 * $c + 3, 1461); $e = $c - self::tdiv(1461 * $d, 4); $m = self::tdiv(5 * $e + 2, 153);
        return [100 * $b + $d - 4800 + self::tdiv($m, 10), $m + 3 - 12 * self::tdiv($m, 10), $e - self::tdiv(153 * $m + 2, 5) + 1];
    }
    private static function yearStartJdn(int $jy): int
    {
        [$gy, $march] = self::jalCal($jy);
        return self::g2d($gy, 3, $march);
    }
    private static function daysBeforeMonth(int $jm): int
    {
        return $jm <= 7 ? ($jm - 1) * 31 : 186 + ($jm - 7) * 30;
    }
    /** @return array{0:int,1:int,2:int} [jy,jm,jd] */
    public static function fromGregorian(int $gy, int $gm, int $gd): array
    {
        return self::fromJdn(self::g2d($gy, $gm, $gd));
    }
    /** @return array{0:int,1:int,2:int} */
    public static function fromJdn(int $jdn): array
    {
        $gy = self::d2g($jdn)[0]; $jy = $gy - 621; $start = self::yearStartJdn($jy);
        if ($jdn < $start) { $jy--; $start = self::yearStartJdn($jy); }
        $jd = $jdn - $start;
        if ($jd < 186) return [$jy, intdiv($jd, 31) + 1, ($jd % 31) + 1];
        $r = $jd - 186;
        return [$jy, 7 + intdiv($r, 30), ($r % 30) + 1];
    }
    /** @return array{0:int,1:int,2:int} [gy,gm,gd] */
    public static function toGregorian(int $jy, int $jm, int $jd): array
    {
        return self::d2g(self::yearStartJdn($jy) + self::daysBeforeMonth($jm) + $jd - 1);
    }
    public static function isLeapJalaliYear(int $jy): bool
    {
        return (self::yearStartJdn($jy + 1) - self::yearStartJdn($jy)) > 365;
    }
    /** Format a Gregorian date/datetime as Jalali. Pattern chars: Y y m n d j F */
    public static function format(DateTimeInterface|string $date, string $pattern = 'Y/m/d'): string
    {
        if (is_string($date)) $date = new \DateTimeImmutable($date);
        [$jy, $jm, $jd] = self::fromGregorian((int) $date->format('Y'), (int) $date->format('n'), (int) $date->format('j'));
        $months = ['فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور','مهر','آبان','آذر','دی','بهمن','اسفند'];
        $map = [
            'Y' => str_pad((string) $jy, 4, '0', STR_PAD_LEFT),
            'y' => str_pad((string) ($jy % 100), 2, '0', STR_PAD_LEFT),
            'm' => str_pad((string) $jm, 2, '0', STR_PAD_LEFT),
            'n' => (string) $jm,
            'd' => str_pad((string) $jd, 2, '0', STR_PAD_LEFT),
            'j' => (string) $jd,
            'F' => $months[$jm - 1],
        ];
        return strtr($pattern, $map);
    }
    public static function formatFa(DateTimeInterface|string $date, string $pattern = 'Y/m/d'): string
    {
        return Fa::digits(self::format($date, $pattern));
    }
}
