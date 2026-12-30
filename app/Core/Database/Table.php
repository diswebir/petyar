<?php

declare(strict_types=1);

namespace App\Core\Database;

/**
 * Table definition builder. Emits CREATE TABLE + CREATE INDEX statements.
 */
final class Table
{
    /** @var array<int,Column> */
    private array $columns = [];
    /** @var array<int,array{columns:array<int,string>,unique:bool,name?:string}> */
    private array $indexes = [];

    public function __construct(public string $name, private string $driver)
    {
    }

    public function id(string $name = 'id'): Column
    {
        return $this->add(new Column($name, 'id'));
    }

    public function string(string $name, int $length = 255): Column
    {
        return $this->add(new Column($name, 'string', $length));
    }

    public function text(string $name): Column
    {
        return $this->add(new Column($name, 'text'));
    }

    public function integer(string $name): Column
    {
        return $this->add(new Column($name, 'integer'));
    }

    public function bigInteger(string $name): Column
    {
        return $this->add(new Column($name, 'bigint'));
    }

    public function smallInteger(string $name): Column
    {
        return $this->add(new Column($name, 'smallint'));
    }

    public function boolean(string $name): Column
    {
        return $this->add(new Column($name, 'boolean'));
    }

    public function decimal(string $name, int $precision = 10, int $scale = 2): Column
    {
        return $this->add(new Column($name, 'decimal', null, $precision, $scale));
    }

    public function date(string $name): Column
    {
        return $this->add(new Column($name, 'date'));
    }

    public function time(string $name): Column
    {
        return $this->add(new Column($name, 'time'));
    }

    public function dateTime(string $name): Column
    {
        return $this->add(new Column($name, 'datetime'));
    }

    /** @param array<int,string> $values */
    public function enum(string $name, array $values): Column
    {
        return $this->add(new Column($name, 'enum', null, null, 0, $values));
    }

    public function foreignId(string $name, string $table, string $onDelete = 'restrict'): Column
    {
        return $this->bigInteger($name)->references($table, 'id', $onDelete);
    }

    public function timestamps(): void
    {
        $this->dateTime('created_at')->nullable()->defaultCurrentTimestamp();
        $this->dateTime('updated_at')->nullable();
    }

    public function softDeletes(): void
    {
        $this->dateTime('deleted_at')->nullable();
    }

    /** @param array<int,string> $columns */
    public function unique(array $columns, ?string $name = null): void
    {
        $this->indexes[] = ['columns' => $columns, 'unique' => true, 'name' => $name];
    }

    /** @param array<int,string> $columns */
    public function index(array $columns, ?string $name = null): void
    {
        $this->indexes[] = ['columns' => $columns, 'unique' => false, 'name' => $name];
    }

    private function add(Column $column): Column
    {
        $this->columns[] = $column;

        return $column;
    }

    public function toCreateSql(): string
    {
        $definitions = array_map(fn (Column $c): string => $c->toSql($this->driver), $this->columns);

        return sprintf(
            'CREATE TABLE IF NOT EXISTS %s (%s)',
            $this->quote($this->name),
            implode(', ', $definitions)
        );
    }

    /** @return array<int,string> */
    public function indexStatements(): array
    {
        $statements = [];

        foreach ($this->indexes as $index) {
            $prefix = $index['unique'] ? 'uq' : 'idx';
            $columns = array_map(fn (string $c): string => $this->quote($c), $index['columns']);
            $name = $index['name'] ?? $prefix . '_' . $this->name . '_' . implode('_', $index['columns']);
            $name = $this->quote($name);

            // MySQL 8 does not support "CREATE INDEX IF NOT EXISTS"; the
            // schema builder only runs on a fresh table, so plain CREATE is safe.
            $statements[] = sprintf(
                'CREATE %sINDEX %s%s ON %s (%s)',
                $index['unique'] ? 'UNIQUE ' : '',
                $this->driver === 'mysql' ? '' : 'IF NOT EXISTS ',
                $name,
                $this->quote($this->name),
                implode(', ', $columns)
            );
        }

        return $statements;
    }

    private function quote(string $identifier): string
    {
        return $this->driver === 'mysql' ? '`' . $identifier . '`' : '"' . $identifier . '"';
    }
}
