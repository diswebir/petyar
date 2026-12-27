<?php
declare(strict_types=1);

use App\Core\Jalali;

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('fa_digits')) {
    /** Convert Latin digits to Persian digits (numbers and numeric strings). */
    function fa_digits(mixed $value): string
    {
        return str_replace(
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'],
            (string)$value
        );
    }
}

if (!function_exists('fa_num')) {
    function fa_num(int|float $value): string
    {
        return fa_digits(number_format($value));
    }
}

if (!function_exists('en_digits')) {
    function en_digits(string $value): string
    {
        return str_replace(
            ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'],
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            $value
        );
    }
}

if (!function_exists('jalali')) {
    function jalali(?string $gregorian, string $pattern = 'Y/m/d'): string
    {
        return fa_digits(Jalali::format($gregorian, $pattern));
    }
}

if (!function_exists('jalali_now')) {
    function jalali_now(string $pattern = 'Y/m/d'): string
    {
        return fa_digits(Jalali::format(date('Y-m-d H:i:s'), $pattern));
    }
}

if (!function_exists('normalize_mobile')) {
    /** Normalize Iranian mobile to 09XXXXXXXXX or return null. */
    function normalize_mobile(string $raw): ?string
    {
        $v = preg_replace('/[\s\-\(\)]/', '', en_digits(trim($raw))) ?? '';
        if (str_starts_with($v, '+98')) {
            $v = '0' . substr($v, 3);
        } elseif (str_starts_with($v, '98') && strlen($v) === 12) {
            $v = '0' . substr($v, 2);
        } elseif (str_starts_with($v, '9') && strlen($v) === 10) {
            $v = '0' . $v;
        }
        return preg_match('/^09\d{9}$/', $v) === 1 ? $v : null;
    }
}

if (!function_exists('is_valid_mobile')) {
    function is_valid_mobile(string $raw): bool
    {
        return normalize_mobile($raw) !== null;
    }
}

if (!function_exists('time_to_minutes')) {
    function time_to_minutes(string $hhmmss): int
    {
        $p = array_map('intval', explode(':', substr($hhmmss, 0, 8)));
        return ($p[0] ?? 0) * 60 + ($p[1] ?? 0);
    }
}

if (!function_exists('minutes_to_time')) {
    function minutes_to_time(int $minutes): string
    {
        $minutes = (($minutes % (24 * 60)) + 24 * 60) % (24 * 60);
        return sprintf('%02d:%02d:00', intdiv($minutes, 60), $minutes % 60);
    }
}

if (!function_exists('uuid')) {
    function uuid(): string
    {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}

if (!function_exists('age_years')) {
    /** Age in years from Gregorian birth date (approximate display value). */
    function age_years(?string $birthDate): ?int
    {
        if ($birthDate === null || $birthDate === '') {
            return null;
        }
        $ts = strtotime($birthDate);
        if ($ts === false) {
            return null;
        }
        $years = (int)date('Y') - (int)date('Y', $ts);
        if ((int)date('md') < (int)date('md', $ts)) {
            $years--;
        }
        return max($years, 0);
    }
}

if (!function_exists('pagination_html')) {
    /** Simple pagination nav (preserves current query params except page). */
    function pagination_html(int $page, int $perPage, int $total, string $basePath): string
    {
        $pages = $perPage > 0 ? (int)ceil($total / $perPage) : 1;
        if ($pages <= 1) {
            return '<div class="pagination"><span>مجموع: ' . fa_digits($total) . ' مورد</span></div>';
        }
        $query = $_GET;
        $link = static function (int $p) use ($basePath, $query): string {
            $query['page'] = $p;
            return e($basePath . '?' . http_build_query($query));
        };
        $html = '<nav class="pagination">';
        $html .= '<span>مجموع: ' . fa_digits($total) . ' مورد — صفحه ' . fa_digits($page) . ' از ' . fa_digits($pages) . '</span>';
        if ($page > 1) {
            $html .= '<a href="' . $link($page - 1) . '">قبلی</a>';
        }
        for ($p = 1; $p <= $pages; $p++) {
            if ($pages > 9 && $p > 4 && $p < $pages - 3 && abs($p - $page) > 2) {
                continue;
            }
            $html .= $p === $page
                ? '<span class="current">' . fa_digits($p) . '</span>'
                : '<a href="' . $link($p) . '">' . fa_digits($p) . '</a>';
        }
        if ($page < $pages) {
            $html .= '<a href="' . $link($page + 1) . '">بعدی</a>';
        }
        return $html . '</nav>';
    }
}

if (!function_exists('status_badge')) {
    /** Appointment status badge HTML. */
    function status_badge(string $status, ?string $label = null): string
    {
        $labels = \App\Modules\Reporting\ReportingService::statusLabels();
        $map = [
            'pending' => 'badge-warning', 'confirmed' => 'badge-success', 'in_progress' => 'badge-info',
            'completed' => 'badge-primary', 'cancelled' => 'badge-danger', 'rejected' => 'badge-danger',
            'no_show' => 'badge-danger', 'expired' => 'badge-danger',
        ];
        $text = $label ?? ($labels[$status] ?? $status);
        return '<span class="badge ' . ($map[$status] ?? '') . '">' . e($text) . '</span>';
    }
}

if (!function_exists('jalali_picker')) {
    /**
     * Jalali date picker markup: text input (Jalali) + hidden Gregorian input + calendar popup.
     * $field is the base name; the text input posts as $field, hidden as "{$field}_gregorian"
     * (matching Controller::jalaliDateInput()).
     */
    function jalali_picker(string $field, ?string $gregorianValue, string $label, bool $required = false): string
    {
        $text = '';
        if ($gregorianValue !== null && $gregorianValue !== '') {
            $text = jalali($gregorianValue, 'Y/m/d');
        }
        $req = $required ? ' required' : '';
        return '<label class="field"><span>' . e($label) . '</span>'
            . '<span class="jalali-picker" data-jalali-picker>'
            . '<input type="text" class="jalali-input" name="' . e($field) . '" value="' . e($text) . '" placeholder="۱۴۰۳/۰۱/۰۱" autocomplete="off"' . $req . '>'
            . '<input type="hidden" class="jalali-gregorian" name="' . e($field) . '_gregorian" value="' . e((string)($gregorianValue ?? '')) . '">'
            . '<span class="jalali-calendar" hidden></span>'
            . '</span></label>';
    }
}

if (!function_exists('old_value')) {
    /** Flashed old input value for a field (shared as $oldInput in views). */
    function old_value(array $oldInput, string $field, string $default = ''): string
    {
        $v = $oldInput[$field] ?? $default;
        return is_scalar($v) ? (string)$v : $default;
    }
}
