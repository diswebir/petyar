<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Immutable-ish HTTP request value object. Usable from tests without a web server.
 */
final class Request
{
    public string $method;
    public string $path;
    /** @var array<string,mixed> */
    public array $query;
    /** @var array<string,mixed> */
    public array $post;
    /** @var array<string,mixed> */
    public array $cookies;
    /** @var array<string,mixed> */
    public array $server;
    /** @var array<string,mixed> */
    public array $files;

    /**
     * @param array<string,mixed> $query
     * @param array<string,mixed> $post
     * @param array<string,mixed> $cookies
     * @param array<string,mixed> $server
     * @param array<string,mixed> $files
     */
    public function __construct(
        string $method,
        string $path,
        array $query = [],
        array $post = [],
        array $cookies = [],
        array $server = [],
        array $files = []
    ) {
        $this->method = strtoupper($method);
        $this->path = '/' . trim(parse_url($path, PHP_URL_PATH) ?: '/', '/');
        if ($this->path === '/') {
            $this->path = '/';
        }
        $this->query = $query;
        $this->post = $post;
        $this->cookies = $cookies;
        $this->server = $server;
        $this->files = $files;
    }

    public static function capture(): self
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = $_SERVER['REQUEST_URI'] ?? '/';

        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $base = rtrim(str_replace('/index.php', '', $scriptName), '/');

        $path = $uri;
        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }

        return new self($method, '/' . ltrim($path, '/'), $_GET, $_POST, $_COOKIE, $_SERVER, $_FILES);
    }

    /**
     * Helper for tests / internal sub-requests.
     *
     * @param array<string,mixed> $data
     */
    public static function create(string $method, string $path, array $data = [], array $cookies = [], array $files = []): self
    {
        $query = [];
        $post = [];

        // Allow tests/controllers to pass either a data array or a path that
        // already contains a query string (both are supported).
        $queryString = parse_url($path, PHP_URL_QUERY);
        if (is_string($queryString) && $queryString !== '') {
            parse_str($queryString, $query);
        }

        if (strtoupper($method) === 'GET') {
            $query = $data + $query;
        } else {
            $post = $data;
        }

        return new self($method, $path, $query, $post, $cookies, [
            'REMOTE_ADDR' => '127.0.0.1',
            'HTTP_HOST' => 'localhost',
            'HTTPS' => 'off',
        ], $files);
    }

    public function isGet(): bool
    {
        return $this->method === 'GET';
    }

    public function isPost(): bool
    {
        return $this->method === 'POST';
    }

    public function isAjax(): bool
    {
        return strtolower((string) ($this->server['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->post[$key] ?? $this->query[$key] ?? $default;
    }

    /**
     * @param array<int,string> $keys
     * @return array<string,mixed>
     */
    public function only(array $keys): array
    {
        $result = [];
        foreach ($keys as $key) {
            $result[$key] = $this->input($key);
        }

        return $result;
    }

    /** @return array<string,mixed> */
    public function file(string $key): array
    {
        $file = $this->files[$key] ?? [];

        return is_array($file) ? $file : [];
    }

    public function string(string $key, string $default = ''): string
    {
        $value = $this->input($key, $default);

        return is_scalar($value) ? trim((string) $value) : $default;
    }

    public function int(string $key, int $default = 0): int
    {
        $value = $this->input($key, $default);

        return is_numeric($value) ? (int) $value : $default;
    }

    public function cookie(string $name, ?string $default = null): ?string
    {
        $value = $this->cookies[$name] ?? $default;

        return is_string($value) ? $value : $default;
    }

    public function ip(): string
    {
        return (string) ($this->server['REMOTE_ADDR'] ?? '0.0.0.0');
    }

    public function isSecure(): bool
    {
        $https = strtolower((string) ($this->server['HTTPS'] ?? ''));

        return $https !== '' && $https !== 'off';
    }

    public function header(string $name): ?string
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));

        return isset($this->server[$key]) ? (string) $this->server[$key] : null;
    }

    public function fullUrl(): string
    {
        $host = (string) ($this->server['HTTP_HOST'] ?? 'localhost');
        $scheme = $this->isSecure() ? 'https' : 'http';

        return $scheme . '://' . $host . $this->path;
    }
}
