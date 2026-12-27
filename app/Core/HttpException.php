<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

/**
 * HTTP-aware exception rendered by the kernel.
 */
class HttpException extends RuntimeException
{
    /** @param array<string,string> $headers */
    public function __construct(
        public readonly int $status,
        string $message = '',
        public readonly array $headers = []
    ) {
        parent::__construct($message !== '' ? $message : self::defaultMessage($status));
    }

    public static function notFound(string $message = 'صفحه مورد نظر یافت نشد.'): self
    {
        return new self(404, $message);
    }

    public static function forbidden(string $message = 'دسترسی به این بخش مجاز نیست.'): self
    {
        return new self(403, $message);
    }

    public static function badRequest(string $message = 'درخواست نامعتبر است.'): self
    {
        return new self(400, $message);
    }

    public static function conflict(string $message = 'این زمان قابل رزرو نیست.'): self
    {
        return new self(409, $message);
    }

    public static function unprocessable(string $message = 'داده‌های ارسالی معتبر نیستند.'): self
    {
        return new self(422, $message);
    }

    public static function tooManyRequests(string $message = 'تعداد درخواست‌ها بیش از حد مجاز است.'): self
    {
        return new self(429, $message);
    }

    private static function defaultMessage(int $status): string
    {
        return match ($status) {
            400 => 'درخواست نامعتبر است.',
            401 => 'ابتدا وارد سامانه شوید.',
            403 => 'دسترسی به این بخش مجاز نیست.',
            404 => 'صفحه مورد نظر یافت نشد.',
            409 => 'تداخل در داده‌ها رخ داده است.',
            422 => 'داده‌های ارسالی معتبر نیستند.',
            429 => 'تعداد درخواست‌ها بیش از حد مجاز است.',
            default => 'خطای غیرمنتظره رخ داد.',
        };
    }
}
