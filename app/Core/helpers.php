<?php

declare(strict_types=1);

use App\Core\App;
use App\Core\Session;
use App\Support\Jalali;

if (!function_exists('app')) {
    function app(): App
    {
        return App::instance();
    }
}

if (!function_exists('config')) {
    function config(string $key, mixed $default = null): mixed
    {
        return app()->config($key, $default);
    }
}

if (!function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        $value = app()->settings()->get($key, $default);

        return $value ?? $default;
    }
}

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        return app()->url($path);
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return app()->url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('session')) {
    function session(): Session
    {
        return app()->session();
    }
}

if (!function_exists('current_path')) {
    function current_path(): string
    {
        return app()->currentRequest()?->path ?? '/';
    }
}

if (!function_exists('nav_active')) {
    function nav_active(string $prefix, bool $exact = false): string
    {
        $path = current_path();
        $active = $exact ? $path === $prefix : ($path === $prefix || str_starts_with($path, rtrim($prefix, '/') . '/'));

        return $active ? ' is-active' : '';
    }
}

if (!function_exists('auth_check')) {
    function auth_check(): bool
    {
        return app()->auth()->check();
    }
}

if (!function_exists('auth_user')) {
    /** @return array<string,mixed>|null */
    function auth_user(): ?array
    {
        return app()->auth()->user();
    }
}

if (!function_exists('can')) {
    function can(string $permission): bool
    {
        return app()->auth()->can($permission);
    }
}

if (!function_exists('home_path')) {
    function unread_notifications_count(): int
    {
        $userId = app()->auth()->id();

        if ($userId === null) {
            return 0;
        }

        try {
            return (new \App\Services\NotificationService(app()->db()))->unreadCount((int) $userId);
        } catch (\Throwable) {
            return 0;
        }
    }

    function home_path(): string
    {
        $auth = app()->auth();

        if (!$auth->check()) {
            return '/login';
        }

        if ($auth->isAdmin()) {
            return '/admin';
        }

        if ($auth->isDoctor()) {
            return '/doctor';
        }

        if ($auth->isCustomer()) {
            return '/customer';
        }

        return '/login';
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return session()->csrfToken();
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('method_field')) {
    function method_field(string $method): string
    {
        return '<input type="hidden" name="_method" value="' . e(strtoupper($method)) . '">';
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = ''): mixed
    {
        $old = session()->old();

        return $old[$key] ?? $default;
    }
}

if (!function_exists('errors')) {
    /** @return array<string,string> */
    function errors(): array
    {
        return session()->errors();
    }
}

if (!function_exists('error_for')) {
    function error_for(string $field): ?string
    {
        return errors()[$field] ?? null;
    }
}

if (!function_exists('flashes')) {
    /** @return array<string,mixed> */
    function flashes(): array
    {
        $types = ['success', 'error', 'info', 'warning'];
        $result = [];

        foreach ($types as $type) {
            $message = session()->flashed($type);
            if (is_string($message) && $message !== '') {
                $result[$type] = $message;
            }
        }

        return $result;
    }
}

if (!function_exists('fa_num')) {
    function fa_num(mixed $value): string
    {
        return strtr((string) $value, [
            '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
            '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
        ]);
    }
}

if (!function_exists('en_num')) {
    function en_num(mixed $value): string
    {
        return strtr((string) $value, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]);
    }
}

if (!function_exists('jdate')) {
    function jdate(?string $value, string $format = 'Y/m/d', bool $persian = true): string
    {
        $formatted = Jalali::format($value, $format);

        return $persian ? fa_num($formatted) : $formatted;
    }
}

if (!function_exists('jdatetime')) {
    function jdatetime(?string $value, bool $persian = true): string
    {
        return jdate($value, 'Y/m/d H:i', $persian);
    }
}

if (!function_exists('jdate_long')) {
    function jdate_long(?string $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        $jalali = Jalali::fromIsoDate($value);
        if ($jalali === null) {
            return '';
        }

        $weekday = (int) date('w', strtotime($value));

        return fa_num($jalali[2]) . ' ' . Jalali::monthName($jalali[1]) . ' ' . fa_num($jalali[0])
            . ' — ' . Jalali::weekdayName($weekday);
    }
}

if (!function_exists('jweekday')) {
    function jweekday(?string $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        return Jalali::weekdayName((int) date('w', strtotime($value)));
    }
}

if (!function_exists('jalali_today')) {
    /** @return array{year:int,month:int,day:int} */
    function jalali_today(): array
    {
        $today = local_today();
        $jalali = Jalali::fromIsoDate($today) ?? [1400, 1, 1];

        return ['year' => $jalali[0], 'month' => $jalali[1], 'day' => $jalali[2]];
    }
}

if (!function_exists('now_utc')) {
    function now_utc(): string
    {
        return gmdate('Y-m-d H:i:s');
    }
}

if (!function_exists('local_now')) {
    function local_now(): DateTimeImmutable
    {
        $timezone = (string) setting('timezone', config('app.timezone', 'Asia/Tehran'));

        try {
            return new DateTimeImmutable('now', new DateTimeZone($timezone));
        } catch (Throwable) {
            return new DateTimeImmutable('now', new DateTimeZone('Asia/Tehran'));
        }
    }
}

if (!function_exists('local_today')) {
    function local_today(): string
    {
        return local_now()->format('Y-m-d');
    }
}

if (!function_exists('time_to_minutes')) {
    function time_to_minutes(string $time): int
    {
        $parts = explode(':', $time);

        return ((int) ($parts[0] ?? 0)) * 60 + ((int) ($parts[1] ?? 0));
    }
}

if (!function_exists('minutes_to_time')) {
    function minutes_to_time(int $minutes): string
    {
        $minutes = max(0, min(24 * 60 - 1, $minutes));

        return sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
    }
}

if (!function_exists('local_time')) {
    function local_time(): string
    {
        return local_now()->format('H:i');
    }
}

if (!function_exists('weekday_fa')) {
    /** Saturday = 0 ... Friday = 6 */
    function weekday_fa(int $day): string
    {
        return Jalali::WEEK_HEADER[$day] ?? '';
    }
}

if (!function_exists('appointment_status_label')) {
    function appointment_status_label(string $status): string
    {
        return match ($status) {
            'pending' => 'در انتظار تأیید',
            'confirmed' => 'تأیید شده',
            'in_progress' => 'در حال ویزیت',
            'completed' => 'انجام شده',
            'cancelled' => 'لغو شده',
            'rejected' => 'رد شده',
            'no_show' => 'عدم حضور',
            'expired' => 'منقضی شده',
            default => $status,
        };
    }
}

if (!function_exists('appointment_status_class')) {
    function appointment_status_class(string $status): string
    {
        return 'badge--' . match ($status) {
            'pending' => 'warning',
            'confirmed' => 'info',
            'in_progress' => 'accent',
            'completed' => 'success',
            'cancelled', 'rejected' => 'danger',
            'no_show', 'expired' => 'muted',
            default => 'muted',
        };
    }
}

if (!function_exists('pet_gender_label')) {
    function pet_gender_label(?string $gender): string
    {
        return match ($gender) {
            'male' => 'نر',
            'female' => 'ماده',
            default => 'نامشخص',
        };
    }
}

if (!function_exists('pet_visit_status_label')) {
    function pet_visit_status_label(string $status): string
    {
        return $status === 'visited' ? 'ویزیت‌شده' : 'ویزیت‌نشده';
    }
}

if (!function_exists('val')) {
    /** @param array<string,mixed>|null $row */
    function val(?array $row, string $key, mixed $default = ''): mixed
    {
        if ($row !== null && array_key_exists($key, $row)) {
            return $row[$key];
        }

        $old = session()->old();

        return $old[$key] ?? $default;
    }
}

if (!function_exists('icon')) {
    function icon(string $name, string $class = 'icon'): string
    {
        static $paths = [
            'dashboard' => '<rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/>',
            'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
            'user' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
            'paw' => '<circle cx="11" cy="4" r="2"/><circle cx="18" cy="8" r="2"/><circle cx="20" cy="16" r="2"/><circle cx="9" cy="10" r="2"/><path d="M9 12c-2.5 1.5-4 3.5-4 5.5A3.5 3.5 0 0 0 8.5 21c1.4 0 2.6-.6 3.5-1.5.9.9 2.1 1.5 3.5 1.5a3.5 3.5 0 0 0 3.5-3.5c0-2-1.5-4-4-5.5"/>',
            'stethoscope' => '<path d="M4 3v6a4 4 0 0 0 8 0V3"/><path d="M8 13v3a5 5 0 0 0 10 0v-2"/><circle cx="18" cy="11" r="2"/>',
            'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/>',
            'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
            'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.6-1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.9.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/>',
            'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/>',
            'plus' => '<path d="M12 5v14M5 12h14"/>',
            'edit' => '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4z"/>',
            'trash' => '<path d="M3 6h18"/><path d="M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>',
            'search' => '<circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/>',
            'check' => '<path d="M20 6L9 17l-5-5"/>',
            'check-circle' => '<circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/>',
            'x' => '<path d="M18 6L6 18M6 6l12 12"/>',
            'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
            'arrow-left' => '<path d="M19 12H5M11 18l-6-6 6-6"/>',
            'chevron-right' => '<path d="M9 18l6-6-6-6"/>',
            'chevron-left' => '<path d="M15 18l-6-6 6-6"/>',
            'file' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/>',
            'shield' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
            'activity' => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>',
            'menu' => '<path d="M3 6h18M3 12h18M3 18h18"/>',
            'phone' => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2 4.2 2 2 0 0 1 4 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7A2 2 0 0 1 22 17z"/>',
            'map-pin' => '<path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
            'print' => '<path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>',
            'download' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="M7 10l5 5 5-5"/><path d="M12 15V3"/>',
            'alert' => '<path d="M10.3 3.9L1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/>',
            'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 16v-5M12 8h.01"/>',
            'user-plus' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/>',
            'clipboard' => '<rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M9 12h6M9 16h6"/>',
            'login' => '<path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/>',
            'database' => '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v6c0 1.7 4 3 9 3s9-1.3 9-3V5"/><path d="M3 11v6c0 1.7 4 3 9 3s9-1.3 9-3v-6"/>',
            'save' => '<path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/>',
            'bell' => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/>',
        'message' => '<path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 8.5 8.5 0 0 1-3.9-.9L3 21l2-4.9a8.4 8.4 0 1 1 16-4.6z"/>',
            'lock' => '<rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
            'unlock' => '<rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/>',
            'refresh' => '<path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/>',
            'home' => '<path d="M3 10l9-7 9 7"/><path d="M5 9v11a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V9"/>',
            'eye' => '<path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/>',
            'clip' => '<path d="M21.4 11.6l-8.5 8.5a6 6 0 0 1-8.5-8.5l9-9a4 4 0 0 1 5.7 5.7l-9 9a2 2 0 0 1-2.8-2.8l8-8"/>',
            'sparkles' => '<path d="M12 3l1.9 4.8L19 9.7l-5.1 1.9L12 16.4l-1.9-4.8L5 9.7l5.1-1.9z"/><path d="M19 15l.9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9z"/>',
        ];

        $path = $paths[$name] ?? $paths['info'];

        return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
    }
}

if (!function_exists('parse_date_input')) {
    /**
     * Accepts ISO (2026-12-15) or Jalali (1405/09/24) input and returns an ISO date.
     */
    function parse_date_input(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        $value = en_num(trim($value));

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) === 1) {
            $checked = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
            if ($checked === false || $checked->format('Y-m-d') !== $value) {
                return null;
            }

            return $value;
        }

        return \App\Support\Jalali::parseJalali($value);
    }
}

if (!function_exists('date_input_value')) {
    /**
     * Form value for a date: Jalali when a stored date is present.
     */
    function date_input_value(?string $isoDate): string
    {
        return $isoDate === null || $isoDate === '' ? '' : jdate($isoDate, 'Y/m/d');
    }
}

if (!function_exists('time_input_value')) {
    function time_input_value(?string $time): string
    {
        return $time === null ? '' : substr($time, 0, 5);
    }
}

if (!function_exists('money')) {
    function money(mixed $amount): string
    {
        return fa_num(number_format((float) $amount));
    }
}

if (!function_exists('actor_context')) {
    /**
     * @return array{user_id:int,roles:array<int,string>,permissions:array<int,string>,doctor_id:?int,customer_id:?int}
     */
    function actor_context(): array
    {
        $auth = app()->auth();
        $context = [
            'user_id' => (int) ($auth->id() ?? 0),
            'roles' => $auth->roles(),
            'permissions' => $auth->permissions(),
            'doctor_id' => null,
            'customer_id' => null,
        ];

        if ($auth->check()) {
            if (in_array('doctor', $context['roles'], true)) {
                $row = app()->db()->first(
                    'SELECT id FROM doctors WHERE user_id = ? AND deleted_at IS NULL LIMIT 1',
                    [$context['user_id']]
                );
                $context['doctor_id'] = $row === null ? null : (int) $row['id'];
            }

            if (in_array('customer', $context['roles'], true)) {
                $row = app()->db()->first(
                    'SELECT id, full_name FROM customers WHERE user_id = ? AND deleted_at IS NULL LIMIT 1',
                    [$context['user_id']]
                );
                $context['customer_id'] = $row === null ? null : (int) $row['id'];
            }
        }

        return $context;
    }
}

if (!function_exists('current_customer')) {
    /** @return array<string,mixed> */
    function current_customer(): array
    {
        $context = actor_context();

        if ($context['customer_id'] === null) {
            throw \App\Core\HttpException::forbidden('حساب کاربری شما به پرونده مشتری متصل نیست.');
        }

        $customer = app()->db()->first(
            'SELECT * FROM customers WHERE id = ? AND deleted_at IS NULL',
            [$context['customer_id']]
        );

        if ($customer === null) {
            throw \App\Core\HttpException::forbidden('پرونده مشتری یافت نشد.');
        }

        return $customer;
    }
}

if (!function_exists('current_doctor')) {
    /** @return array<string,mixed> */
    function current_doctor(): array
    {
        $context = actor_context();

        if ($context['doctor_id'] === null) {
            throw \App\Core\HttpException::forbidden('حساب کاربری شما به پرونده پزشک متصل نیست.');
        }

        $doctor = app()->db()->first(
            'SELECT * FROM doctors WHERE id = ? AND deleted_at IS NULL',
            [$context['doctor_id']]
        );

        if ($doctor === null) {
            throw \App\Core\HttpException::forbidden('پرونده پزشک یافت نشد.');
        }

        return $doctor;
    }
}

if (!function_exists('client_ip')) {
    function client_ip(): string
    {
        return app()->currentRequest()?->ip() ?? '0.0.0.0';
    }
}

if (!function_exists('page_title')) {
    /**
     * Page title shared between the view and the layout (views render first).
     */
    function page_title(?string $title = null): string
    {
        static $current = '';

        if ($title !== null) {
            $current = $title;

            return $title;
        }

        return $current;
    }
}
