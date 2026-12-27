<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use RuntimeException;

/** PDO factory for MySQL/MariaDB (production) and SQLite (local/dev/tests). */
final class Database
{
    public static function pdoFromConfig(array $cfg, ?string $corePath = null): PDO
    {
        $driver = strtolower((string)($cfg['driver'] ?? 'mysql'));
        if ($driver === 'sqlite') {
            $path = (string)($cfg['sqlite_path'] ?? '');
            if ($path === '' || $path === ':memory:') {
                $dsn = 'sqlite::memory:';
            } else {
                $abs = self::absolutePath($path, $corePath);
                $dir = dirname($abs);
                if (!is_dir($dir)) {
                    mkdir($dir, 0775, true);
                }
                $dsn = 'sqlite:' . $abs;
            }
            $pdo = new PDO($dsn, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            $pdo->exec('PRAGMA foreign_keys = ON');
            $pdo->exec('PRAGMA journal_mode = WAL');
            $pdo->exec('PRAGMA busy_timeout = 5000');
            return $pdo;
        }

        $host = (string)($cfg['host'] ?? '127.0.0.1');
        $port = (string)($cfg['port'] ?? '3306');
        $name = (string)($cfg['name'] ?? 'petyar');
        $dsn = 'mysql:host=' . $host . ';port=' . $port . ';dbname=' . $name . ';charset=utf8mb4';
        try {
            return new PDO($dsn, (string)$cfg['user'], (string)$cfg['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            throw new RuntimeException('Database connection failed: ' . $e->getMessage(), 0, $e);
        }
    }

    public static function driver(PDO $pdo): string
    {
        return (string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
    }

    /** Begin an exclusive write transaction (IMMEDIATE on SQLite). */
    public static function beginImmediate(PDO $pdo): void
    {
        if (self::driver($pdo) === 'sqlite') {
            $pdo->exec('BEGIN IMMEDIATE');
        } else {
            $pdo->beginTransaction();
        }
    }

    public static function commit(PDO $pdo): void
    {
        if (self::driver($pdo) === 'sqlite') {
            $pdo->exec('COMMIT');
        } else {
            $pdo->commit();
        }
    }

    public static function rollBack(PDO $pdo): void
    {
        if (self::driver($pdo) === 'sqlite') {
            try { $pdo->exec('ROLLBACK'); } catch (\Throwable) {}
        } else {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
        }
    }

    public static function inTransaction(PDO $pdo): bool
    {
        if (self::driver($pdo) === 'sqlite') {
            return true; // PDO does not track manual BEGIN; callers only call this after beginImmediate
        }
        return $pdo->inTransaction();
    }

    private static function absolutePath(string $path, ?string $corePath): string
    {
        if ($path === ':memory:' || str_starts_with($path, '/')) {
            return $path;
        }
        $base = $corePath ?? dirname(__DIR__, 2);
        return $base . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path);
    }

    /** Quote an identifier (table/column) safely. */
    public static function ident(string $name): string
    {
        return '`' . str_replace('`', '``', $name) . '`';
    }
}
