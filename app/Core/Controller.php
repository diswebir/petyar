<?php
declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    public function __construct(protected Context $ctx) {}

    /** @param array<string,mixed> $data */
    protected function view(string $template, array $data = [], ?string $layout = 'app', int $status = 200): Response
    {
        $this->shareCommon();
        return Response::html(View::render($template, $data, $layout), $status);
    }

    protected function shareCommon(): void
    {
        $auth = $this->ctx->auth;
        $session = $this->ctx->session;
        $settings = $this->ctx->settings;
        $unread = 0;
        if ($auth !== null && $auth->check() && $this->ctx->pdo !== null) {
            try {
                $stmt = $this->ctx->pdo->prepare('SELECT COUNT(*) FROM notifications WHERE user_id = ? AND read_at IS NULL');
                $stmt->execute([$auth->id()]);
                $unread = (int)$stmt->fetchColumn();
            } catch (\Throwable) {
            }
        }
        View::share([
            'authUser' => $auth?->user(),
            'authRoles' => $auth?->roles() ?? [],
            'authCan' => static function (string $slug) use ($auth): bool { return $auth !== null && $auth->check() && $auth->can($slug); },
            'csrfToken' => $session?->csrf ?? '',
            'flashSuccess' => $session?->getFlash('success'),
            'flashError' => $session?->getFlash('error'),
            'errors' => $session?->getFlash('errors') ?? [],
            'oldInput' => $session?->getFlash('old') ?? [],
            'unreadNotifications' => $unread,
            'clinicName' => $settings?->string('clinic.name', 'کلینیک دامپزشکی پتیار') ?? 'پتیار',
            'brandName' => $settings?->string('brand.name', 'پتیار') ?? 'پتیار',
            'primaryColor' => $settings?->string('brand.primary_color', '#0F766E') ?? '#0F766E',
            'logoUrl' => $settings?->string('brand.logo_path', '') ?? '',
            'appVersion' => Env::get('APP_VERSION', '0.1.0'),
        ]);
    }

    protected function redirect(string $url): Response
    {
        return Response::redirect($url);
    }

    /** Redirect back with flashed errors + old input (PRG pattern). */
    protected function backWithErrors(Validator $validator, string $fallback = '/'): Response
    {
        $this->ctx->session?->flash('errors', $validator->errors());
        $old = $this->ctx->request->body;
        unset($old['_token'], $old['password'], $old['password_confirmation']);
        $this->ctx->session?->flash('old', $old);
        $referer = (string)($this->ctx->request->server['HTTP_REFERER'] ?? '');
        $target = $referer !== '' ? $referer : $fallback;
        // Only allow same-site relative targets from referer path.
        $path = parse_url($target, PHP_URL_PATH);
        return Response::redirect(is_string($path) && $path !== '' ? $path : $fallback);
    }

    protected function backWithError(string $message, string $fallback = '/'): Response
    {
        $this->ctx->session?->flash('error', $message);
        return $this->redirect($fallback);
    }

    protected function withSuccess(Response $response, string $message): Response
    {
        $this->ctx->session?->flash('success', $message);
        return $response;
    }

    protected function abort(int $status, string $message): Response
    {
        if ($this->ctx->request->expectsJson()) {
            return Response::json(['ok' => false, 'message' => $message], $status);
        }
        $this->shareCommon();
        return Response::html(View::render('shared/error', ['status' => $status, 'message' => $message], 'guest'), $status);
    }

    protected function jsonOk(mixed $data = null, int $status = 200): Response
    {
        return Response::json(['ok' => true, 'data' => $data], $status);
    }

    protected function jsonError(string $message, int $status = 422): Response
    {
        return Response::json(['ok' => false, 'message' => $message], $status);
    }

    /** Pagination params from query (page, per_page limited to 1..100). */
    protected function pagination(): array
    {
        $page = max(1, (int)($this->ctx->request->query['page'] ?? 1));
        $perPage = (int)($this->ctx->request->query['per_page'] ?? 20);
        $perPage = max(1, min(100, $perPage));
        return [$page, $perPage, ($page - 1) * $perPage];
    }

    protected function q(string $key, string $default = ''): string
    {
        $v = $this->ctx->request->query[$key] ?? $default;
        return is_scalar($v) ? trim((string)$v) : $default;
    }

    protected function input(string $key, mixed $default = null): mixed
    {
        return $this->ctx->request->input($key, $default);
    }

    protected function str(string $key, int $max = 0): string
    {
        $v = trim((string)($this->ctx->request->body[$key] ?? ''));
        if ($max > 0) {
            $v = mb_substr($v, 0, $max);
        }
        return $v;
    }

    protected function nullableStr(string $key, int $max = 0): ?string
    {
        $v = $this->str($key, $max);
        return $v === '' ? null : $v;
    }

    protected function intInput(string $key, int $default = 0): int
    {
        $v = $this->ctx->request->body[$key] ?? $default;
        return is_numeric($v) ? (int)$v : $default;
    }

    /** Jalali date input (hidden Gregorian field `{$field}_gregorian` or Jalali text) → Y-m-d|null. */
    protected function jalaliDateInput(string $field): ?string
    {
        $greg = trim((string)($this->ctx->request->body[$field . '_gregorian'] ?? ''));
        if ($greg !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $greg) === 1) {
            return $greg;
        }
        $text = trim((string)($this->ctx->request->body[$field] ?? ''));
        if ($text === '') {
            return null;
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $text) === 1 && (int)substr($text, 0, 4) >= 1900) {
            // Could be Gregorian already when Jalali picker JS is disabled and field type=date used.
            return $text;
        }
        return Jalali::parseJalali($text);
    }

    /** Gregorian ISO date from a Jalali picker GET query field ({$field}_gregorian hidden preferred). */
    protected function jalaliQueryDate(string $field): ?string
    {
        $greg = trim($this->q($field . '_gregorian'));
        if ($greg !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $greg) === 1) {
            return $greg;
        }
        $text = trim($this->q($field));
        if ($text === '') {
            return null;
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $text) === 1 && (int)substr($text, 0, 4) >= 1900) {
            return $text;
        }
        return Jalali::parseJalali($text);
    }
}
