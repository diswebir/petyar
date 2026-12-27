<?php
namespace App\Support;
class Fa
{
    public static function digits(string|int|null $value): string
    {
        if ($value === null) return '';
        return strtr((string) $value, ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']);
    }
    public static function toEnglishDigits(?string $value): ?string
    {
        if ($value === null) return null;
        $out = strtr($value, ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9']);
        return $out;
    }
    /** Normalize an Iranian mobile to 09xxxxxxxxx form, or return null if invalid. */
    public static function normalizeMobile(?string $value): ?string
    {
        if ($value === null || trim($value) === '') return null;
        $v = preg_replace('/[\s\-()]/u', '', self::toEnglishDigits(trim($value))) ?? '';
        if (str_starts_with($v, '+98')) $v = '0' . substr($v, 3);
        elseif (str_starts_with($v, '98') && strlen($v) === 12) $v = '0' . substr($v, 2);
        return preg_match('/^09\d{9}$/', $v) ? $v : null;
    }
    public static function time(string $time): string
    {
        // "08:30" / "08:30:00" -> fa digits "۰۸:۳۰"
        return self::digits(substr($time, 0, 5));
    }
}
