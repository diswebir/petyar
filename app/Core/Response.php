<?php
declare(strict_types=1);

namespace App\Core;

/** Response object collected during handling; emitted once at the edge (web SAPI). */
final class Response
{
    /** @param array<string,string> $headers */
    public function __construct(
        public int $status = 200,
        public string $body = '',
        public array $headers = [],
    ) {}

    public static function html(string $body, int $status = 200): self
    {
        return new self($status, $body, ['Content-Type' => 'text/html; charset=UTF-8']);
    }

    public static function redirect(string $url, int $status = 302): self
    {
        return new self($status, '', ['Location' => $url]);
    }

    public static function json(mixed $data, int $status = 200): self
    {
        $body = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return new self($status, $body === false ? '{}' : $body, ['Content-Type' => 'application/json; charset=UTF-8']);
    }

    public function header(string $name, string $value): self
    {
        $this->headers[$name] = $value;
        return $this;
    }

    public function cookie(string $name, string $value, int $maxAge = 0, bool $httpOnly = true): self
    {
        $parts = [$name . '=' . urlencode($value)];
        if ($maxAge > 0) {
            $parts[] = 'Max-Age=' . $maxAge;
            $parts[] = 'Expires=' . gmdate('D, d M Y H:i:s', time() + $maxAge) . ' GMT';
        } else {
            $parts[] = 'Max-Age=0';
        }
        $parts[] = 'Path=/';
        if ($httpOnly) {
            $parts[] = 'HttpOnly';
        }
        $parts[] = 'SameSite=Lax';
        $existing = $this->headers['Set-Cookie'] ?? null;
        $line = implode('; ', $parts);
        $this->headers['Set-Cookie'] = $existing === null ? $line : $existing . "\n" . $line;
        return $this;
    }

    public function send(): void
    {
        if (PHP_SAPI !== 'cli' && !headers_sent()) {
            http_response_code($this->status);
            foreach ($this->headers as $name => $value) {
                if ($name === 'Set-Cookie') {
                    foreach (explode("\n", $value) as $cookieLine) {
                        header('Set-Cookie: ' . $cookieLine, false);
                    }
                } else {
                    header($name . ': ' . $value, true);
                }
            }
        }
        echo $this->body;
    }
}
