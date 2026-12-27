<?php
declare(strict_types=1);

namespace App\Core;

/** Immutable-ish HTTP request abstraction (also used by the CLI test harness). */
final class Request
{
    /**
     * @param array<string,mixed> $query
     * @param array<string,mixed> $body
     * @param array<string,mixed> $cookies
     * @param array<string,mixed> $files
     * @param array<string,mixed> $server
     */
    public function __construct(
        public string $method,
        public string $path,
        public array $query = [],
        public array $body = [],
        public array $cookies = [],
        public array $files = [],
        public array $server = [],
    ) {
        $this->method = strtoupper($this->method);
        $this->path = '/' . trim($this->path, '/');
        if ($this->path !== '/') {
            // strip query string if present in path
            $q = strpos($this->path, '?');
            if ($q !== false) {
                $this->path = substr($this->path, 0, $q);
            }
        }
    }

    public static function fromGlobals(): self
    {
        $method = (string)($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $uri = (string)($_SERVER['REQUEST_URI'] ?? '/');
        $path = parse_url($uri, PHP_URL_PATH);
        if (!is_string($path) || $path === '') {
            $path = '/';
        }
        // When the router script is index.php, REQUEST_URI still holds the real path.
        return new self($method, urldecode($path), $_GET, $_POST, $_COOKIE, $_FILES, $_SERVER);
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->body[$key] ?? $this->query[$key] ?? $default;
    }

    /** @return array<string,mixed> */
    public function all(): array
    {
        return array_merge($this->query, $this->body);
    }

    public function ip(): string
    {
        $ip = (string)($this->server['REMOTE_ADDR'] ?? '127.0.0.1');
        return $ip !== '' ? $ip : '127.0.0.1';
    }

    public function userAgent(): string
    {
        return mb_substr((string)($this->server['HTTP_USER_AGENT'] ?? ''), 0, 255);
    }

    public function cookie(string $name, string $default = ''): string
    {
        $v = $this->cookies[$name] ?? $default;
        return is_string($v) ? $v : $default;
    }

    public function expectsJson(): bool
    {
        $accept = (string)($this->server['HTTP_ACCEPT'] ?? '');
        return str_contains($accept, 'application/json')
            || str_contains((string)($this->server['HTTP_X_REQUESTED_WITH'] ?? ''), 'XMLHttpRequest');
    }
}
