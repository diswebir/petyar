<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use RuntimeException;
use Throwable;

/**
 * Thin PDO wrapper with MySQL/SQLite support and transaction retries.
 */
final class Database
{
    private bool $transactionActive = false;

    private PDO $pdo;
    private string $driver;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $this->driver = (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);

        if ($this->driver === 'sqlite') {
            $this->pdo->exec('PRAGMA foreign_keys = ON');
            $this->pdo->exec('PRAGMA busy_timeout = 5000');
        }
    }

    /**
     * @param array{driver?:string,host?:string,port?:int|string,database?:string,username?:string,password?:string,path?:string} $config
     */
    public static function connect(array $config): self
    {
        $driver = $config['driver'] ?? 'mysql';

        try {
            if ($driver === 'sqlite') {
                $path = $config['path'] ?? ':memory:';
                $pdo = new PDO('sqlite:' . $path);
            } else {
                $host = $config['host'] ?? '127.0.0.1';
                $port = (int) ($config['port'] ?? 3306);
                $database = $config['database'] ?? '';
                $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, $port, $database);
                $pdo = new PDO($dsn, (string) ($config['username'] ?? ''), (string) ($config['password'] ?? ''), [
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            }
        } catch (PDOException $e) {
            throw new RuntimeException('اتصال به پایگاه داده برقرار نشد: ' . $e->getMessage(), 0, $e);
        }

        return new self($pdo);
    }

    public function pdo(): PDO
    {
        return $this->pdo;
    }

    public function driver(): string
    {
        return $this->driver;
    }

    public function isSqlite(): bool
    {
        return $this->driver === 'sqlite';
    }

    /**
     * @param array<int|string,mixed> $bindings
     * @return array<int,array<string,mixed>>
     */
    public function select(string $sql, array $bindings = []): array
    {
        $statement = $this->pdo->prepare($sql);
        $statement->execute($bindings);

        /** @var array<int,array<string,mixed>> $rows */
        $rows = $statement->fetchAll();

        return $rows;
    }

    /**
     * @param array<int|string,mixed> $bindings
     * @return array<string,mixed>|null
     */
    public function first(string $sql, array $bindings = []): ?array
    {
        $statement = $this->pdo->prepare($sql);
        $statement->execute($bindings);
        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    /**
     * @param array<int|string,mixed> $bindings
     */
    public function scalar(string $sql, array $bindings = []): mixed
    {
        $statement = $this->pdo->prepare($sql);
        $statement->execute($bindings);
        $value = $statement->fetchColumn();

        return $value === false ? null : $value;
    }

    /**
     * @param array<int|string,mixed> $bindings
     */
    public function execute(string $sql, array $bindings = []): int
    {
        $statement = $this->pdo->prepare($sql);
        $statement->execute($bindings);

        return $statement->rowCount();
    }

    /**
     * @param array<string,mixed> $data
     */
    public function insert(string $table, array $data): int
    {
        $columns = array_keys($data);
        $placeholders = implode(', ', array_fill(0, count($columns), '?'));
        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            $this->wrap($table),
            implode(', ', array_map([$this, 'wrap'], $columns)),
            $placeholders
        );

        $this->execute($sql, array_values($data));

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * @param array<string,mixed> $data
     * @param array<string,mixed> $where
     */
    public function update(string $table, array $data, array $where): int
    {
        $set = implode(', ', array_map(fn (string $c): string => $this->wrap($c) . ' = ?', array_keys($data)));
        $conditions = implode(' AND ', array_map(fn (string $c): string => $this->wrap($c) . ' = ?', array_keys($where)));

        return $this->execute(
            sprintf('UPDATE %s SET %s WHERE %s', $this->wrap($table), $set, $conditions),
            array_merge(array_values($data), array_values($where))
        );
    }

    /**
     * @param array<string,mixed> $where
     */
    public function delete(string $table, array $where): int
    {
        $conditions = implode(' AND ', array_map(fn (string $c): string => $this->wrap($c) . ' = ?', array_keys($where)));

        return $this->execute(
            sprintf('DELETE FROM %s WHERE %s', $this->wrap($table), $conditions),
            array_values($where)
        );
    }

    /**
     * Runs the callback inside a transaction and retries on deadlock/serialization failures.
     *
     * @template T
     * @param callable(self):T $callback
     * @return T
     */
    public function transaction(callable $callback, int $attempts = 3): mixed
    {
        $tries = 0;

        beginning:
        $tries++;
        $this->begin();

        try {
            $result = $callback($this);
            $this->commit();

            return $result;
        } catch (Throwable $e) {
            $this->rollback();

            if ($tries < $attempts && $this->isRetryable($e)) {
                usleep(50000 * $tries);
                goto beginning;
            }

            throw $e;
        }
    }

    public function begin(): void
    {
        if ($this->inTransaction()) {
            return;
        }

        // SQLite: acquire the write lock immediately to avoid upgrade deadlocks.
        // PDO does not track transactions started with a raw BEGIN, so the state
        // is kept here as well; otherwise commit()/rollback() would silently do
        // nothing and leave the write lock (and journal file) behind.
        if ($this->isSqlite()) {
            $this->pdo->exec('BEGIN IMMEDIATE');
            $this->transactionActive = true;
        } else {
            $this->pdo->beginTransaction();
        }
    }

    public function commit(): void
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->commit();

            return;
        }

        if ($this->transactionActive) {
            $this->transactionActive = false;
            $this->pdo->exec('COMMIT');
        }
    }

    public function rollback(): void
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();

            return;
        }

        if ($this->transactionActive) {
            $this->transactionActive = false;

            try {
                $this->pdo->exec('ROLLBACK');
            } catch (Throwable) {
                // The connection may already have rolled back (e.g. after a
                // fatal SQLite error); nothing left to do.
            }
        }
    }

    public function inTransaction(): bool
    {
        return $this->transactionActive || $this->pdo->inTransaction();
    }

    private function isRetryable(Throwable $e): bool
    {
        $message = $e->getMessage();

        return str_contains($message, 'database is locked')
            || str_contains($message, 'Deadlock')
            || str_contains($message, '40001')
            || str_contains($message, '1213');
    }

    private function wrap(string $identifier): string
    {
        $identifier = str_replace('"', '', $identifier);

        return $this->driver === 'mysql' ? '`' . $identifier . '`' : '"' . $identifier . '"';
    }
}
