<?php
declare(strict_types=1);

namespace App\Core;

use PDO;

/** Typed access to the `settings` table (key => value, group, typed casts). */
final class SettingsService
{
    /** @var array<string,mixed>|null */
    private ?array $cache = null;

    public function __construct(private PDO $pdo) {}

    private function loadAll(): array
    {
        if ($this->cache !== null) {
            return $this->cache;
        }
        $this->cache = [];
        try {
            $rows = $this->pdo->query('SELECT setting_key, setting_value, value_type FROM settings')->fetchAll();
            foreach ($rows as $row) {
                $this->cache[(string)$row['setting_key']] = self::cast((string)($row['setting_value'] ?? ''), (string)$row['value_type']);
            }
        } catch (\Throwable) {
            $this->cache = [];
        }
        return $this->cache;
    }

    public static function cast(string $value, string $type): mixed
    {
        return match ($type) {
            'integer' => (int)$value,
            'boolean' => in_array(strtolower($value), ['1', 'true', 'yes'], true),
            'json' => json_decode($value, true),
            default => $value,
        };
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $all = $this->loadAll();
        return $all[$key] ?? $default;
    }

    public function int(string $key, int $default = 0): int
    {
        $v = $this->get($key, $default);
        return is_int($v) ? $v : (int)$v;
    }

    public function bool(string $key, bool $default = false): bool
    {
        $v = $this->get($key, $default);
        return is_bool($v) ? $v : (bool)$v;
    }

    public function string(string $key, string $default = ''): string
    {
        $v = $this->get($key, $default);
        return is_string($v) ? $v : (string)$v;
    }

    public function set(string $key, string $group, string $value, string $type = 'string', ?int $updatedBy = null, bool $isPublic = false): void
    {
        $driver = Database::driver($this->pdo);
        $now = date('Y-m-d H:i:s');
        if ($driver === 'mysql') {
            $stmt = $this->pdo->prepare(
                'INSERT INTO settings (setting_group, setting_key, setting_value, value_type, is_public, updated_by, updated_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value), value_type=VALUES(value_type),
                   setting_group=VALUES(setting_group), is_public=VALUES(is_public), updated_by=VALUES(updated_by), updated_at=VALUES(updated_at)'
            );
        } else {
            $stmt = $this->pdo->prepare(
                'INSERT INTO settings (setting_group, setting_key, setting_value, value_type, is_public, updated_by, updated_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?)
                 ON CONFLICT(setting_key) DO UPDATE SET setting_value=excluded.setting_value, value_type=excluded.value_type,
                   setting_group=excluded.setting_group, is_public=excluded.is_public, updated_by=excluded.updated_by, updated_at=excluded.updated_at'
            );
        }
        $stmt->execute([$group, $key, $value, $type, $isPublic ? 1 : 0, $updatedBy, $now]);
        $this->cache = null;
    }

    /** @return list<array<string,mixed>> raw rows (admin screens) */
    public function allRaw(): array
    {
        return $this->pdo->query('SELECT * FROM settings ORDER BY setting_group, setting_key')->fetchAll();
    }

    public function forget(): void
    {
        $this->cache = null;
    }
}
