<?php

declare(strict_types=1);

namespace App\Core;

use Throwable;

/**
 * Database-backed key/value settings with config defaults.
 */
final class Settings
{
    /** @var array<string,mixed>|null */
    private ?array $cache = null;

    public function __construct(
        private ?Database $db,
        private array $defaults
    ) {
    }

    /** @return array<string,mixed> */
    public function all(): array
    {
        if ($this->cache !== null) {
            return $this->cache;
        }

        $values = $this->defaults;

        if ($this->db !== null) {
            try {
                foreach ($this->db->select('SELECT setting_key, setting_value FROM settings') as $row) {
                    $values[(string) $row['setting_key']] = (string) $row['setting_value'];
                }
            } catch (Throwable) {
                // Settings table is not available before installation.
            }
        }

        return $this->cache = $values;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $all = $this->all();

        return $all[$key] ?? $default ?? ($this->defaults[$key] ?? null);
    }

    public function int(string $key, int $default = 0): int
    {
        $value = $this->get($key, $default);

        return is_numeric($value) ? (int) $value : $default;
    }

    public function bool(string $key, bool $default = false): bool
    {
        $value = $this->get($key, $default);

        return in_array((string) $value, ['1', 'true', 'yes', 'on'], true);
    }

    public function set(string $key, mixed $value, string $group = 'general'): void
    {
        if ($this->db === null) {
            throw new \RuntimeException('Settings storage is unavailable.');
        }

        $existing = $this->db->first('SELECT id FROM settings WHERE setting_key = ?', [$key]);
        $data = [
            'setting_value' => is_bool($value) ? ($value ? '1' : '0') : (string) $value,
            'updated_at' => gmdate('Y-m-d H:i:s'),
        ];

        if ($existing !== null) {
            $this->db->update('settings', $data, ['id' => (int) $existing['id']]);
        } else {
            $this->db->insert('settings', array_merge([
                'setting_key' => $key,
                'setting_group' => $group,
                'created_at' => gmdate('Y-m-d H:i:s'),
            ], $data));
        }

        $this->cache = null;
    }

    public function flush(): void
    {
        $this->cache = null;
    }
}
