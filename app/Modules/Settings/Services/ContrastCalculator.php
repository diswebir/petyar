<?php
namespace App\Modules\Settings\Services;
/** WCAG relative-luminance contrast helpers + brand shade derivation. */
class ContrastCalculator
{
    public function normalize(string $hex): string
    {
        $hex = trim($hex);
        if (preg_match('/^#([0-9a-fA-F]{3})$/', $hex, $m)) {
            $hex = '#' . implode('', array_map(fn ($c) => $c . $c, str_split($m[1])));
        }
        return strtoupper($hex);
    }

    public function isValidColor(string $hex): bool
    {
        return (bool) preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', trim($hex));
    }

    /** @return array{0:int,1:int,2:int} */
    public function rgb(string $hex): array
    {
        $hex = ltrim($this->normalize($hex), '#');
        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    }

    public function luminance(string $hex): float
    {
        [$r, $g, $b] = $this->rgb($hex);
        $f = fn ($v) => ($v /= 255) <= 0.03928 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4;
        return 0.2126 * $f($r) + 0.7152 * $f($g) + 0.0722 * $f($b);
    }

    public function ratio(string $a, string $b): float
    {
        $l1 = $this->luminance($a); $l2 = $this->luminance($b);
        [$hi, $lo] = $l1 >= $l2 ? [$l1, $l2] : [$l2, $l1];
        return ($hi + 0.05) / ($lo + 0.05);
    }

    /** Readable foreground on the given background: white or near-black, whichever contrasts more. */
    public function onColor(string $bg): string
    {
        return $this->ratio($bg, '#FFFFFF') >= $this->ratio($bg, '#111827') ? '#FFFFFF' : '#111827';
    }

    /** Blend $hex toward $target by $pct (0..1). */
    public function mix(string $hex, string $target, float $pct): string
    {
        [$r, $g, $b] = $this->rgb($hex);
        [$tr, $tg, $tb] = $this->rgb($target);
        $c = fn ($a, $b2) => (int) round($a + ($b2 - $a) * $pct);
        return sprintf('#%02X%02X%02X', $c($r, $tr), $c($g, $tg), $c($b, $tb));
    }

    public function hover(string $hex): string { return $this->mix($hex, '#000000', 0.14); }
    public function soft(string $hex): string { return $this->mix($hex, '#FFFFFF', 0.90); }
}
