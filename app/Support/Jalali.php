<?php

declare(strict_types=1);

namespace App\Support;

use DateTimeImmutable;
use DateTimeZone;

/**
 * Jalali (Solar Hijri) calendar conversion and formatting.
 *
 * Algorithm: the widely used jdf conversion (Gregorian <-> Jalali), stored dates
 * remain Gregorian; only presentation and date pickers use Jalali.
 */
final class Jalali
{
    /** @var array<int,string> */
    public const MONTHS = [
        1 => 'فروردین',
        2 => 'اردیبهشت',
        3 => 'خرداد',
        4 => 'تیر',
        5 => 'مرداد',
        6 => 'شهریور',
        7 => 'مهر',
        8 => 'آبان',
        9 => 'آذر',
        10 => 'دی',
        11 => 'بهمن',
        12 => 'اسفند',
    ];

    /** @var array<int,string> */
    public const WEEKDAYS = [
        0 => 'یکشنبه',
        1 => 'دوشنبه',
        2 => 'سه‌شنبه',
        3 => 'چهارشنبه',
        4 => 'پنجشنبه',
        5 => 'جمعه',
        6 => 'شنبه',
    ];

    /** Saturday-first weekday names used by the calendar UI. */
    public const WEEK_HEADER = ['شنبه', 'یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه'];

    /**
     * @return array{0:int,1:int,2:int} [year, month, day]
     */
    public static function toJalali(int $gy, int $gm, int $gd): array
    {
        $gDaysInMonth = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
        $gy2 = $gm > 2 ? $gy + 1 : $gy;

        $days = 355666 + (365 * $gy)
            + intdiv($gy2 + 3, 4)
            - intdiv($gy2 + 99, 100)
            + intdiv($gy2 + 399, 400)
            + $gd
            + $gDaysInMonth[$gm - 1];

        $jy = -1595 + (33 * intdiv($days, 12053));
        $days %= 12053;
        $jy += 4 * intdiv($days, 1461);
        $days %= 1461;

        if ($days > 365) {
            $jy += intdiv($days - 1, 365);
            $days = ($days - 1) % 365;
        }

        if ($days < 186) {
            $jm = 1 + intdiv($days, 31);
            $jd = 1 + ($days % 31);
        } else {
            $jm = 7 + intdiv($days - 186, 30);
            $jd = 1 + (($days - 186) % 30);
        }

        return [$jy, $jm, $jd];
    }

    /**
     * @return array{0:int,1:int,2:int} [year, month, day]
     */
    public static function toGregorian(int $jy, int $jm, int $jd): array
    {
        $jy += 1595;
        $days = -355668 + (365 * $jy)
            + (intdiv($jy, 33) * 8)
            + intdiv(($jy % 33) + 3, 4)
            + $jd
            + ($jm < 7 ? ($jm - 1) * 31 : (($jm - 7) * 30) + 186);

        $gy = 400 * intdiv($days, 146097);
        $days %= 146097;

        if ($days > 36524) {
            $gy += 100 * intdiv(--$days, 36524);
            $days %= 36524;
            if ($days >= 365) {
                $days++;
            }
        }

        $gy += 4 * intdiv($days, 1461);
        $days %= 1461;

        if ($days > 365) {
            $gy += intdiv($days - 1, 365);
            $days = ($days - 1) % 365;
        }

        $gd = $days + 1;
        $isLeap = ($gy % 4 === 0 && $gy % 100 !== 0) || ($gy % 400 === 0);
        $monthDays = [0, 31, $isLeap ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];

        $gm = 1;
        while ($gm <= 12 && $gd > $monthDays[$gm]) {
            $gd -= $monthDays[$gm];
            $gm++;
        }

        return [$gy, $gm, $gd];
    }

    public static function daysInYear(int $jy): int
    {
        [$gy1, $gm1, $gd1] = self::toGregorian($jy, 1, 1);
        [$gy2, $gm2, $gd2] = self::toGregorian($jy + 1, 1, 1);

        return self::gregorianToJdn($gy2, $gm2, $gd2) - self::gregorianToJdn($gy1, $gm1, $gd1);
    }

    private static function gregorianToJdn(int $gy, int $gm, int $gd): int
    {
        $a = intdiv(14 - $gm, 12);
        $y = $gy + 4800 - $a;
        $m = $gm + 12 * $a - 3;

        return $gd + intdiv(153 * $m + 2, 5) + 365 * $y
            + intdiv($y, 4) - intdiv($y, 100) + intdiv($y, 400) - 32045;
    }

    public static function isLeap(int $jy): bool
    {
        return self::daysInYear($jy) === 366;
    }

    public static function daysInMonth(int $jy, int $jm): int
    {
        if ($jm <= 6) {
            return 31;
        }

        if ($jm <= 11) {
            return 30;
        }

        return self::isLeap($jy) ? 30 : 29;
    }

    public static function monthName(int $jm): string
    {
        return self::MONTHS[$jm] ?? '';
    }

    public static function weekdayName(int $w): string
    {
        return self::WEEKDAYS[$w] ?? '';
    }

    /**
     * @param array{0:int,1:int,2:int} $jalali
     */
    public static function toIsoDate(array $jalali): string
    {
        [$gy, $gm, $gd] = self::toGregorian($jalali[0], $jalali[1], $jalali[2]);

        return sprintf('%04d-%02d-%02d', $gy, $gm, $gd);
    }

    /**
     * Converts a Jalali string (1405/09/24 or 1405-09-24) to an ISO date.
     */
    public static function parseJalali(string $value): ?string
    {
        $value = strtr($value, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9', ' ' => '',
        ]);

        if (!preg_match('/^(\d{4})[\/\-](\d{1,2})[\/\-](\d{1,2})$/', $value, $m)) {
            return null;
        }

        $jy = (int) $m[1];
        $jm = (int) $m[2];
        $jd = (int) $m[3];

        if ($jy < 1300 || $jy > 1500 || $jm < 1 || $jm > 12 || $jd < 1 || $jd > self::daysInMonth($jy, $jm)) {
            return null;
        }

        return self::toIsoDate([$jy, $jm, $jd]);
    }

    /**
     * @return array{0:int,1:int,2:int}|null
     */
    public static function fromIsoDate(string $isoDate): ?array
    {
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $isoDate, $m)) {
            return null;
        }

        return self::toJalali((int) $m[1], (int) $m[2], (int) $m[3]);
    }

    /**
     * Formats a Gregorian date/datetime string as Jalali.
     */
    public static function format(?string $value, string $format = 'Y/m/d'): string
    {
        if ($value === null || trim($value) === '') {
            return '';
        }

        $jalali = self::fromIsoDate($value);
        if ($jalali === null) {
            return '';
        }

        [$jy, $jm, $jd] = $jalali;
        $timestamp = strtotime($value) ?: 0;
        $hour = (int) date('H', $timestamp);
        $minute = (int) date('i', $timestamp);
        $weekday = (int) date('w', $timestamp);

        $out = '';
        $length = strlen($format);

        for ($i = 0; $i < $length; $i++) {
            $char = $format[$i];
            $out .= match ($char) {
                'Y' => (string) $jy,
                'y' => substr((string) $jy, 2),
                'm' => sprintf('%02d', $jm),
                'n' => (string) $jm,
                'd' => sprintf('%02d', $jd),
                'j' => (string) $jd,
                'F' => self::monthName($jm),
                'l' => self::weekdayName($weekday),
                'H' => sprintf('%02d', $hour),
                'i' => sprintf('%02d', $minute),
                's' => date('s', $timestamp),
                default => $char,
            };
        }

        return $out;
    }

    /**
     * Builds a 6x7 Jalali month grid starting on Saturday.
     *
     * @return array{days:array<int,array{jalali:array{0:int,1:int,2:int},iso:string,day:int,in_month:bool}>,start_weekday:int}
     */
    public static function monthGrid(int $jy, int $jm): array
    {
        $startIso = self::toIsoDate([$jy, $jm, 1]);
        $start = new DateTimeImmutable($startIso);
        // PHP: w=0 (Sunday) .. 6 (Saturday); we want Saturday=0 .. Friday=6.
        $startWeekday = ((int) $start->format('w') + 1) % 7;
        $daysInMonth = self::daysInMonth($jy, $jm);

        $cells = [];
        for ($i = 0; $i < $startWeekday; $i++) {
            $cells[] = null;
        }

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $cells[] = [
                'jalali' => [$jy, $jm, $day],
                'iso' => self::toIsoDate([$jy, $jm, $day]),
                'day' => $day,
                'in_month' => true,
            ];
        }

        while (count($cells) % 7 !== 0) {
            $cells[] = null;
        }

        while (count($cells) < 42) {
            $cells[] = null;
        }

        /** @var array<int,array{jalali:array{0:int,1:int,2:int},iso:string,day:int,in_month:bool}> $days */
        $days = array_values(array_filter($cells, static fn ($cell) => $cell !== null));

        return ['days' => $days, 'start_weekday' => $startWeekday, 'cells' => $cells];
    }

    public static function todayIso(?string $timezone = null): string
    {
        $tz = new DateTimeZone($timezone ?? 'Asia/Tehran');

        return (new DateTimeImmutable('now', $tz))->format('Y-m-d');
    }
}
