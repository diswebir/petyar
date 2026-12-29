<?php
class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(self::token()) . '">';
    }

    public static function validate(): bool
    {
        $sent = $_POST['_token'] ?? '';
        return is_string($sent) && $sent !== '' && isset($_SESSION['_csrf'])
            && hash_equals($_SESSION['_csrf'], $sent);
    }
}
