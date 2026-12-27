<?php

declare(strict_types=1);

namespace App\Core;

use App\Core\Database\Schema;

/**
 * Simple ordered migration runner (database/migrations/*.php).
 */
final class Migrator
{
    public function __construct(
        private Database $db,
        private string $directory
    ) {
    }

    public function ensureTable(): void
    {
        $schema = new Schema($this->db);

        if ($schema->hasTable('migrations')) {
            return;
        }

        $schema->create('migrations', static function ($table): void {
            $table->id();
            $table->string('migration', 190)->unique();
            $table->integer('batch')->default(1);
            $table->dateTime('applied_at')->nullable()->defaultCurrentTimestamp();
        });
    }

    /** @return array<int,string> */
    public function applied(): array
    {
        $this->ensureTable();

        /** @var array<int,string> $names */
        $names = array_map(
            static fn (array $row): string => (string) $row['migration'],
            $this->db->select('SELECT migration FROM migrations ORDER BY migration ASC')
        );

        return $names;
    }

    /** @return array<int,string> */
    public function pending(): array
    {
        $applied = $this->applied();
        $files = $this->files();

        return array_values(array_filter(
            $files,
            static fn (string $file): bool => !in_array(basename($file), $applied, true)
        ));
    }

    /**
     * @return array<int,string> list of executed migration file names
     */
    public function migrate(): array
    {
        $this->ensureTable();
        $pending = $this->pending();
        $executed = [];

        if ($pending === []) {
            return [];
        }

        $batch = (int) $this->db->scalar('SELECT COALESCE(MAX(batch), 0) FROM migrations') + 1;
        $schema = new Schema($this->db);

        foreach ($pending as $file) {
            $migration = require $file;

            if (!is_callable($migration)) {
                throw new \RuntimeException('Migration must return a callable: ' . basename($file));
            }

            $migration($schema);

            $this->db->insert('migrations', [
                'migration' => basename($file),
                'batch' => $batch,
                'applied_at' => gmdate('Y-m-d H:i:s'),
            ]);

            $executed[] = basename($file);
        }

        return $executed;
    }

    /** @return array<int,string> */
    private function files(): array
    {
        $files = glob(rtrim($this->directory, '/') . '/*.php') ?: [];
        sort($files, SORT_STRING);

        return $files;
    }
}
