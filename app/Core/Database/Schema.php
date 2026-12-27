<?php

declare(strict_types=1);

namespace App\Core\Database;

use App\Core\Database;

/**
 * Tiny schema builder with MySQL/SQLite dialect support.
 */
final class Schema
{
    public function __construct(private Database $db)
    {
    }

    public function create(string $table, callable $definition): void
    {
        $blueprint = new Table($table, $this->db->driver());
        $definition($blueprint);

        $this->db->execute($blueprint->toCreateSql());

        foreach ($blueprint->indexStatements() as $statement) {
            $this->db->execute($statement);
        }
    }

    public function dropIfExists(string $table): void
    {
        $quoted = $this->db->driver() === 'mysql' ? '`' . $table . '`' : '"' . $table . '"';
        $this->db->execute('DROP TABLE IF EXISTS ' . $quoted);
    }

    public function hasTable(string $table): bool
    {
        try {
            if ($this->db->driver() === 'mysql') {
                return $this->db->scalar('SHOW TABLES LIKE ?', [$table]) !== null;
            }

            return $this->db->scalar(
                "SELECT name FROM sqlite_master WHERE type = 'table' AND name = ?",
                [$table]
            ) !== null;
        } catch (\Throwable) {
            return false;
        }
    }
}
