<?php
declare(strict_types=1);

namespace App\Core;

use PDO;

/**
 * Database-backed session (cookie holds only the opaque id).
 * Payload is JSON: {user_id, csrf, flash:{...}, data:{...}}
 */
final class Session
{
    public const COOKIE = 'petyar_session';

    public string $id = '';
    public ?int $userId = null;
    public string $csrf = '';

    /** @var array<string,mixed> */
    public array $data = [];

    /** @var array<string,mixed> flashes readable in this request (from previous request) */
    public array $flash = [];

    /** @var array<string,mixed> flashes written now, persisted for next request */
    private array $flashNew = [];

    private bool $destroyed = false;

    public function __construct(private PDO $pdo, private Request $request)
    {
        $this->load();
    }

    private function load(): void
    {
        $cookieId = $this->request->cookie(self::COOKIE);
        if ($cookieId !== '' && preg_match('/^[a-f0-9]{64}$/', $cookieId) === 1) {
            $stmt = $this->pdo->prepare('SELECT payload, last_activity FROM sessions WHERE id = ?');
            $stmt->execute([$cookieId]);
            $row = $stmt->fetch();
            if ($row !== false) {
                $payload = base64_decode((string)$row['payload'], true) ?: '';
                $arr = json_decode($payload, true);
                if (is_array($arr)) {
                    $this->id = $cookieId;
                    $this->userId = isset($arr['user_id']) ? (int)$arr['user_id'] : null;
                    $this->csrf = (string)($arr['csrf'] ?? '');
                    $this->data = is_array($arr['data'] ?? null) ? $arr['data'] : [];
                    $this->flash = is_array($arr['flash'] ?? null) ? $arr['flash'] : [];
                    return;
                }
            }
        }
        $this->id = bin2hex(random_bytes(32));
        $this->csrf = bin2hex(random_bytes(32));
    }

    public function flash(string $key, mixed $value): void
    {
        $this->flashNew[$key] = $value;
    }

    public function getFlash(string $key, mixed $default = null): mixed
    {
        return $this->flash[$key] ?? $default;
    }

    public function setData(string $key, mixed $value): void
    {
        $this->data[$key] = $value;
    }

    public function getData(string $key, mixed $default = null): mixed
    {
        return $this->data[$key] ?? $default;
    }

    public function login(int $userId): void
    {
        // Regenerate id on privilege change.
        $this->id = bin2hex(random_bytes(32));
        $this->csrf = bin2hex(random_bytes(32));
        $this->userId = $userId;
        $this->destroyed = false;
    }

    public function destroy(): void
    {
        $this->destroyed = true;
        $this->userId = null;
        $this->data = [];
        $this->flashNew = [];
    }

    public function save(Response $response): void
    {
        if ($this->destroyed) {
            $stmt = $this->pdo->prepare('DELETE FROM sessions WHERE id = ?');
            $stmt->execute([$this->id]);
            $response->cookie(self::COOKIE, '', 1);
            return;
        }
        $payload = base64_encode((string)json_encode([
            'user_id' => $this->userId,
            'csrf' => $this->csrf,
            'data' => $this->data,
            'flash' => $this->flashNew,
        ]));
        $now = time();
        $values = [$this->id, $this->userId, $this->request->ip(), $this->request->userAgent(), $payload, $now];
        if (Database::driver($this->pdo) === 'mysql') {
            $stmt = $this->pdo->prepare(
                'INSERT INTO sessions (id, user_id, ip_address, user_agent, payload, last_activity)
                 VALUES (?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE user_id=VALUES(user_id), ip_address=VALUES(ip_address),
                   user_agent=VALUES(user_agent), payload=VALUES(payload), last_activity=VALUES(last_activity)'
            );
        } else {
            $stmt = $this->pdo->prepare(
                'INSERT INTO sessions (id, user_id, ip_address, user_agent, payload, last_activity)
                 VALUES (?, ?, ?, ?, ?, ?)
                 ON CONFLICT(id) DO UPDATE SET user_id=excluded.user_id, ip_address=excluded.ip_address,
                   user_agent=excluded.user_agent, payload=excluded.payload, last_activity=excluded.last_activity'
            );
        }
        $stmt->execute($values);
        $response->cookie(self::COOKIE, $this->id, 60 * 60 * 24 * 7);
    }

    /** Invalidate all sessions of a user except the current one (password reset). */
    public function destroyOtherSessions(int $userId): void
    {
        try {
            $stmt = $this->pdo->prepare('DELETE FROM sessions WHERE user_id = ? AND id <> ?');
            $stmt->execute([$userId, $this->id]);
        } catch (\Throwable) {
        }
    }

    public function gc(int $maxAgeSeconds = 604800): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM sessions WHERE last_activity < ?');
        $stmt->execute([time() - $maxAgeSeconds]);
    }
}
