<?php
namespace Tests\Unit;
use App\Support\Fa;
use App\Support\Jalali;
use PHPUnit\Framework\TestCase;
class JalaliTest extends TestCase
{
    public function test_known_gregorian_to_jalali_dates(): void
    {
        $cases = [
            [[2026,12,27],[1405,10,6]],
            [[2026,3,21],[1405,1,1]],
            [[2026,3,20],[1404,12,29]],
            [[2024,2,29],[1402,12,10]],
            [[1979,2,11],[1357,11,22]],
            [[2000,1,1],[1378,10,11]],
            [[2025,3,21],[1404,1,1]],
        ];
        foreach ($cases as [$g,$j]) {
            $this->assertSame($j, Jalali::fromGregorian($g[0],$g[1],$g[2]), "gregorian {$g[0]}-{$g[1]}-{$g[2]}");
            $this->assertSame($g, Jalali::toGregorian($j[0],$j[1],$j[2]), "jalali {$j[0]}-{$j[1]}-{$j[2]}");
        }
    }
    public function test_leap_years_and_roundtrip(): void
    {
        $this->assertTrue(Jalali::isLeapJalaliYear(1403));
        $this->assertFalse(Jalali::isLeapJalaliYear(1405));
        $this->assertSame([2026,12,27], Jalali::toGregorian(1405,10,6));
        $this->assertSame('۱۴۰۵/۱۰/۰۶', Jalali::formatFa('2026-12-27'));
        $this->assertSame('۶ دی ۱۴۰۵', Jalali::formatFa('2026-12-27', 'j F Y'));
    }
    public function test_fa_digits_and_mobile_normalization(): void
    {
        $this->assertSame('۰۹۱۲', Fa::digits('0912'));
        $this->assertSame('09123456789', Fa::normalizeMobile('+989123456789'));
        $this->assertSame('09123456789', Fa::normalizeMobile('۰۹۱۲۳۴۵۶۷۸۹'));
        $this->assertNull(Fa::normalizeMobile('12345'));
        $this->assertSame('۰۸:۳۰', Fa::time('08:30:00'));
    }
}
