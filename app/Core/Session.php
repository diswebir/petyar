<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Session storage with database driver (installed app) and file fallback (installer).
 */
final class Session
{
    private ?string $token = null;
    private ?string $sessionId = null;
    /** @var array<string,mixed> */
    private array $data = [];
    private bool $started = false;
    private bool $destroyed = false;
    private bool $regenerated = false;
    private ?int $userId = null;
    private bool $usingDatabase = false;

    public function __construct(
        private ?Database $db,
        private array $config,
        private string $filePath
    ) {
    }

    public function start(Request $request): void
    {
        if ($this->started) {
            return;
        }
        $this->started = true;

        $token = $request->cookie((string) $this->config['cookie']);
        $lifetime = (int) $this->config['lifetime_minutes'] * 60;

        if (is_string($token) && preg_match('/^[a-f0-9]{64}$/', $token) === 1) {
            $payload = $this->readPayload($token);

            if ($payload !== null && ($payload['expires_at'] ?? 0) > time()) {
                $this->token = $token;
                $this->sessionId = hash('sha256', $token);
                $this->data = is_array($payload['data'] ?? null) ? $payload['data'] : [];
                $this->userId = isset($payload['user_id']) ? (int) $payload['user_id'] : null;

                // Remove one-shot values served during the previous request.
                if (($this->data['_old_served'] ?? false) === true) {
                    unset($this->data['_old'], $this->data['_old_served']);
                }
                if (($this->data['_flash_served'] ?? false) === true) {
                    unset($this->data['_flash'], $this->data['_flash_served']);
                }

                return;
            }
        }

        $this->regenerate();
    }

    public function token(): ?string
    {
        return $this->token;
    }

    public function regenerate(): void
    {
        $this->token = bin2hex(random_bytes(32));
        $this->sessionId = hash('sha256', $this->token);
        $this->regenerated = true;
        $this->destroyed = false;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->data[$key] ?? $default;
    }

    public function set(string $key, mixed $value): void
    {
        $this->data[$key] = $value;
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->data);
    }

    public function forget(string $key): void
    {
        unset($this->data[$key]);
    }

    public function pull(string $key, mixed $default = null): mixed
    {
        $value = $this->get($key, $default);
        $this->forget($key);

        return $value;
    }

    public function loginUser(int $userId): void
    {
        $this->userId = $userId;
        $this->set('user_id', $userId);
    }

    public function userId(): ?int
    {
        if ($this->userId !== null) {
            return $this->userId;
        }

        $value = $this->get('user_id');

        return is_numeric($value) ? (int) $value : null;
    }

    public function logoutUser(): void
    {
        $this->userId = null;
        $this->forget('user_id');
        $this->regenerate();
    }

    public function flash(string $key, mixed $value): void
    {
        $flash = is_array($this->data['_flash'] ?? null) ? $this->data['_flash'] : [];
        $flash[$key] = $value;
        $this->data['_flash'] = $flash;
        $this->data['_flash_served'] = false;
    }

    public function flashed(string $key, mixed $default = null): mixed
    {
        $flash = $this->data['_flash'] ?? null;
        if (!is_array($flash) || !array_key_exists($key, $flash)) {
            return $default;
        }

        $this->data['_flash_served'] = true;

        return $flash[$key];
    }

    /** @param array<string,string> $errors */
    public function flashErrors(array $errors): void
    {
        $this->flash('errors', $errors);
    }

    /** @return array<string,string> */
    public function errors(): array
    {
        $errors = $this->flashed('errors', []);

        return is_array($errors) ? $errors : [];
    }

    /** @param array<string,mixed> $values */
    public function setOld(array $values): void
    {
        $this->data['_old'] = $values;
        $this->data['_old_served'] = false;
    }

    /** @return array<string,mixed> */
    public function old(): array
    {
        $old = $this->data['_old'] ?? [];
        if (is_array($old) && $old !== []) {
            $this->data['_old_served'] = true;
        }

        return is_array($old) ? $old : [];
    }

    public function csrfToken(): string
    {
        $token = $this->get('_csrf');
        if (!is_string($token) || strlen($token) < 32) {
            $token = bin2hex(random_bytes(32));
            $this->set('_csrf', $token);
        }

        return $token;
    }

    public function validCsrf(?string $token): bool
    {
        $expected = $this->get('_csrf');

        return is_string($expected) && is_string($token) && hash_equals($expected, $token);
    }

    public function destroy(): void
    {
        $this->destroyed = true;
        $this->data = [];
        $this->userId = null;
    }

    public function persist(Response $response, Request $request): Response
    {
        if (!$this->started) {
            return $response;
        }

        if ($this->destroyed) {
            $this->deleteStored();
            $response = $response->withHeader(
                'Set-Cookie',
                $this->cookieHeader('', time() - 3600, $request)
            );

            return $response;
        }

        if ($this->token === null) {
            return $response;
        }

        $this->store();

        if ($this->regenerated || $request->cookie((string) $this->config['cookie']) !== $this->token) {
            $maxAge = (int) $this->config['lifetime_minutes'] * 60;
            $response = $response->withHeader('Set-Cookie', $this->cookieHeader($this->token, time() + $maxAge, $request));
        }

        return $response;
    }

    private function cookieHeader(string $value, int $expires, Request $request): string
    {
        $secure = (bool) ($this->config['secure'] ?? false) || $request->isSecure();

        return sprintf(
            '%s=%s; Path=/; Expires=%s; Max-Age=%d; HttpOnly; SameSite=%s%s',
            (string) $this->config['cookie'],
            $value,
            gmdate('D, d M Y H:i:s', $expires) . ' GMT',
            max(0, $expires - time()),
            (string) ($this->config['same_site'] ?? 'Lax'),
            $secure ? '; Secure' : ''
        );
    }

    /** @return array{data:array<string,mixed>,user_id:?int,expires_at:int}|null */
    private function readPayload(string $token): ?array
    {
        $lifetime = (int) $this->config['lifetime_minutes'] * 60;

        if ($this->hasSessionsTable()) {
            $this->usingDatabase = true;
            $row = $this->db?->first('SELECT * FROM sessions WHERE id = ?', [hash('sha256', $token)]);
            if ($row === null) {
                return null;
            }

            $data = json_decode((string) $row['payload'], true);

            return [
                'data' => is_array($data) ? $data : [],
                'user_id' => isset($row['user_id']) ? (int) $row['user_id'] : null,
                'expires_at' => (int) $row['last_activity'] + $lifetime,
            ];
        }

        $file = $this->filePath . '/' . hash('sha256', $token) . '.json';
        if (!is_file($file)) {
            return null;
        }

        $payload = json_decode((string) file_get_contents($file), true);

        return is_array($payload) ? $payload : null;
    }

    private function store(): void
    {
        $lifetime = (int) $this->config['lifetime_minutes'] * 60;
        $expires = time() + $lifetime;

        if ($this->hasSessionsTable() && $this->db !== null) {
            $id = (string) $this->sessionId;
            $this->cleanupExpired($lifetime);
            $payload = json_encode($this->data, JSON_UNESCAPED_UNICODE);

            $existing = $this->db->scalar('SELECT COUNT(*) FROM sessions WHERE id = ?', [$id]);
            $row = [
                'user_id' => $this->userId ?? $this->userId(),
                'payload' => $payload,
                'last_activity' => time(),
            ];

            if ((int) $existing > 0) {
                $this->db->update('sessions', $row, ['id' => $id]);
            } else {
                $this->db->insert('sessions', array_merge(['id' => $id], $row));
            }

            return;
        }

        if (!is_dir($this->filePath)) {
            @mkdir($this->filePath, 0750, true);
        }

        $file = $this->filePath . '/' . (string) $this->sessionId . '.json';
        @file_put_contents($file, (string) json_encode([
            'data' => $this->data,
            'user_id' => $this->userId,
            'expires_at' => $expires,
        ], JSON_UNESCAPED_UNICODE), LOCK_EX);
        @chmod($file, 0600);
    }

    private function deleteStored(): void
    {
        if ($this->sessionId === null) {
            return;
        }

        if ($this->hasSessionsTable() && $this->db !== null) {
            $this->db->delete('sessions', ['id' => $this->sessionId]);
        }

        $file = $this->filePath . '/' . $this->sessionId . '.json';
        if (is_file($file)) {
            @unlink($file);
        }
    }

    private function cleanupExpired(int $lifetime): void
    {
        if ($this->db === null || random_int(1, 50) !== 1) {
            return;
        }

        try {
            $this->db->execute('DELETE FROM sessions WHERE last_activity < ?', [time() - $lifetime]);
        } catch (\Throwable) {
            // Cleanup is best-effort only.
        }
    }

    private function hasSessionsTable(): bool
    {
        static $cache = [];

        if ($this->db === null) {
            return false;
        }

        $key = spl_object_id($this->db);
        if (array_key_exists($key, $cache)) {
            return $cache[$key];
        }

        try {
            $result = $this->db->driver() === 'mysql'
                ? (int) $this->db->scalar(
                    'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?',
                    ['sessions']
                ) > 0
                : $this->db->scalar("SELECT name FROM sqlite_master WHERE type='table' AND name = ?", ['sessions']) !== null;
        } catch (\Throwable) {
            $result = false;
        }

        return $cache[$key] = $result;
    }
}
