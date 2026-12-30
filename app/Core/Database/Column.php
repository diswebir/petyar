<?php

declare(strict_types=1);

namespace App\Core\Database;

/**
 * Column definition for the tiny schema builder (MySQL + SQLite).
 */
final class Column
{
    public bool $nullable = false;
    public bool $primary = false;
    public bool $autoIncrement = false;
    public bool $hasDefault = false;
    public mixed $default = null;
    public bool $rawDefault = false;
    public ?string $referencesTable = null;
    public ?string $referencesColumn = null;
    public ?string $onDelete = null;
    public bool $unique = false;

    /** @param array<int,string> $enumValues */
    public function __construct(
        public string $name,
        public string $type,
        public ?int $length = null,
        public ?int $precision = null,
        public int $scale = 0,
        public array $enumValues = []
    ) {
    }

    public function nullable(bool $nullable = true): self
    {
        $this->nullable = $nullable;

        return $this;
    }

    public function primary(): self
    {
        $this->primary = true;

        return $this;
    }

    public function autoIncrement(): self
    {
        $this->autoIncrement = true;

        return $this;
    }

    public function default(mixed $value): self
    {
        $this->hasDefault = true;
        $this->default = $value;

        return $this;
    }

    public function defaultCurrentTimestamp(): self
    {
        $this->hasDefault = true;
        $this->default = 'CURRENT_TIMESTAMP';
        $this->rawDefault = true;

        return $this;
    }

    public function unique(bool $unique = true): self
    {
        $this->unique = $unique;

        return $this;
    }

    public function references(string $table, string $column = 'id', string $onDelete = 'restrict'): self
    {
        $this->referencesTable = $table;
        $this->referencesColumn = $column;
        $this->onDelete = strtoupper($onDelete);

        return $this;
    }

    public function toSql(string $driver): string
    {
        if ($this->type === 'id') {
            if ($driver === 'sqlite') {
                return '"' . $this->name . '" INTEGER PRIMARY KEY AUTOINCREMENT';
            }

            return '`' . $this->name . '` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY';
        }

        $base = $this->typeSql($driver);
        $parts = [$this->quoteName($driver) . ' ' . $base];

        if (!$this->nullable) {
            $parts[] = 'NOT NULL';
        }

        if ($this->hasDefault) {
            $parts[] = 'DEFAULT ' . $this->renderDefault($driver);
        }

        if ($this->primary) {
            $parts[] = 'PRIMARY KEY';
        }

        if ($this->unique) {
            $parts[] = 'UNIQUE';
        }

        if ($this->referencesTable !== null) {
            $parts[] = sprintf(
                'REFERENCES %s(%s) ON DELETE %s ON UPDATE CASCADE',
                $this->quoteNameFor($this->referencesTable, $driver),
                $this->quoteNameFor((string) $this->referencesColumn, $driver),
                $this->onDelete ?? 'RESTRICT'
            );
        }

        if ($driver === 'sqlite' && $this->type === 'enum') {
            $allowed = implode(', ', array_map(fn (string $v): string => "'" . str_replace("'", "''", $v) . "'", $this->enumValues));
            $parts[] = 'CHECK (' . $this->quoteName($driver) . ' IN (' . $allowed . '))';
        }

        return implode(' ', $parts);
    }

    private function quoteName(string $driver): string
    {
        return $this->quoteNameFor($this->name, $driver);
    }

    private function quoteNameFor(string $name, string $driver): string
    {
        return $driver === 'mysql' ? '`' . $name . '`' : '"' . $name . '"';
    }

    private function typeSql(string $driver): string
    {
        return match ($this->type) {
            'string' => $driver === 'mysql' ? 'VARCHAR(' . ($this->length ?? 255) . ')' : 'TEXT',
            'char' => 'CHAR(' . ($this->length ?? 1) . ')',
            'text' => 'TEXT',
            'integer' => $driver === 'mysql' ? 'INT' : 'INTEGER',
            'bigint' => $driver === 'mysql' ? 'BIGINT UNSIGNED' : 'INTEGER',
            'smallint' => 'SMALLINT',
            'boolean' => $driver === 'mysql' ? 'TINYINT(1)' : 'INTEGER',
            'decimal' => $driver === 'mysql'
                ? 'DECIMAL(' . ($this->precision ?? 10) . ',' . $this->scale . ')'
                : 'REAL',
            'date' => 'DATE',
            'time' => 'TIME',
            'datetime' => 'DATETIME',
            'enum' => $driver === 'mysql'
                ? "ENUM('" . implode("','", array_map(fn (string $v): string => str_replace("'", "''", $v), $this->enumValues)) . "')"
                : 'VARCHAR(64)',
            default => $this->type,
        };
    }

    private function renderDefault(string $driver): string
    {
        if ($this->default === null) {
            return 'NULL';
        }

        if ($this->rawDefault) {
            return (string) $this->default;
        }

        return match (true) {
            is_bool($this->default) => $this->default ? '1' : '0',
            is_int($this->default), is_float($this->default) => (string) $this->default,
            default => "'" . str_replace("'", "''", (string) $this->default) . "'",
        };
    }
}
