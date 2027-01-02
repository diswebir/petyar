<?php
declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    public static function token(Session $session): string
    {
        return $session->csrf;
    }

    public static function field(Session $session): string
    {
        return '<input type="hidden" name="_token" value="' . e($session->csrf) . '">';
    }

    public static function verify(Request $request, Session $session): bool
    {
        if ($request->method === 'GET' || $request->method === 'HEAD') {
            return true;
        }
        $token = (string)($request->body['_token'] ?? $request->server['HTTP_X_CSRF_TOKEN'] ?? '');
        return $token !== '' && hash_equals($session->csrf, $token);
    }
}
