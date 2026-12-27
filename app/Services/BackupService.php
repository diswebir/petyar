<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\App;
use App\Core\Database;
use RuntimeException;

/**
 * Pure-PHP database backup (no mysqldump / exec), gzip compressed.
 */
final class BackupService
{
    /** Tables whose contents are intentionally excluded from backups. */
    private const EXCLUDED_TABLES = ['sessions', 'login_attempts'];

    public function __construct(private App $app)
    {
    }

    public function directory(): string
    {
        return $this->app->path('storage/backups');
    }

    /** @return array<string,mixed> */
    public function create(string $mode = 'manual', ?int $userId = null): array
    {
        $db = $this->app->db();
        $tables = $this->tables($db);
        $sql = "-- Petyar database backup\n-- Generated: " . gmdate('Y-m-d H:i:s') . " UTC\n";
        $sql .= "-- Engine: " . $db->driver() . "\nSET NAMES utf8mb4;\n\n";

        foreach ($tables as $table) {
            if (in_array($table, self::EXCLUDED_TABLES, true)) {
                continue;
            }

            $create = $this->createStatement($db, $table);
            if ($create !== '') {
                $sql .= 'DROP TABLE IF EXISTS ' . $this->quoteIdentifier($db, $table) . ";\n" . $create . ";\n\n";
            }

            $rows = $db->select('SELECT * FROM ' . $this->quoteIdentifier($db, $table));
            foreach ($rows as $row) {
                $columns = array_map(fn (string $column): string => $this->quoteIdentifier($db, $column), array_keys($row));
                $values = array_map(fn ($value): string => $this->quoteValue($db, $value), array_values($row));
                $sql .= 'INSERT INTO ' . $this->quoteIdentifier($db, $table)
                    . ' (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $values) . ");\n";
            }

            $sql .= "\n";
        }

        if (!is_dir($this->directory())) {
            @mkdir($this->directory(), 0750, true);
        }

        $filename = 'petyar-backup-' . local_now()->format('Ymd-His') . '.sql.gz';
        $path = $this->directory() . '/' . $filename;
        $compressed = function_exists('gzencode') ? gzencode($sql, 9) : $sql;

        if ($compressed === false || @file_put_contents($path, $compressed, LOCK_EX) === false) {
            throw new RuntimeException('نوشتن فایل پشتیبان ممکن نشد. دسترسی پوشه storage/backups را بررسی کنید.');
        }

        @chmod($path, 0600);

        $id = $db->insert('backup_records', [
            'filename' => $filename,
            'size_bytes' => (int) filesize($path),
            'checksum' => hash_file('sha256', $path) ?: null,
            'status' => 'completed',
            'mode' => $mode,
            'created_by' => $userId,
            'created_at' => gmdate('Y-m-d H:i:s'),
        ]);

        return (array) $db->first('SELECT * FROM backup_records WHERE id = ?', [$id]);
    }

    /** @return array<int,array<string,mixed>> */
    public function list(): array
    {
        return $this->app->db()->select('SELECT * FROM backup_records ORDER BY id DESC LIMIT 50');
    }

    /** @return array<string,mixed>|null */
    public function find(int $id): ?array
    {
        return $this->app->db()->first('SELECT * FROM backup_records WHERE id = ?', [$id]);
    }

    public function filePath(array $record): string
    {
        return $this->directory() . '/' . basename((string) $record['filename']);
    }

    /** @return array<int,string> */
    private function tables(Database $db): array
    {
        if ($db->isSqlite()) {
            $rows = $db->select(
                "SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name"
            );

            return array_map(static fn (array $row): string => (string) $row['name'], $rows);
        }

        $rows = $db->select('SHOW TABLES');

        return array_map(static fn (array $row): string => (string) array_values($row)[0], $rows);
    }

    private function createStatement(Database $db, string $table): string
    {
        if ($db->isSqlite()) {
            $sql = $db->scalar("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ?", [$table]);

            return is_string($sql) ? $sql : '';
        }

        $row = $db->first('SHOW CREATE TABLE ' . $this->quoteIdentifier($db, $table));

        return is_array($row) ? (string) array_values($row)[1] : '';
    }

    private function quoteIdentifier(Database $db, string $identifier): string
    {
        $identifier = str_replace(['`', '"'], '', $identifier);

        return $db->isSqlite() ? '"' . $identifier . '"' : '`' . $identifier . '`';
    }

    private function quoteValue(Database $db, mixed $value): string
    {
        if ($value === null) {
            return 'NULL';
        }

        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        return (string) $db->pdo()->quote((string) $value);
    }
}
