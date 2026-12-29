<?php
namespace App\Services;

class BackupService
{
    public function __construct(private \PDO $pdo) {}

    public function dumpSql(): string
    {
        $isMysql = \Database::isMysql($this->pdo);
        $out = "-- Petyar MVP database backup\n"
            . "-- Generated: " . date('Y-m-d H:i:s') . " (server local time)\n"
            . "-- Restore (MySQL): import with phpMyAdmin or MySQL client into an EMPTY database.\n";
        if ($isMysql) $out .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
        foreach (InstallerService::TABLES as $table) {
            try {
                $stmt = $this->pdo->query("SELECT * FROM `$table`");
            } catch (\Throwable $e) { continue; }
            $cols = [];
            for ($i = 0; $i < $stmt->columnCount(); $i++) {
                $meta = $stmt->getColumnMeta($i);
                $cols[] = $meta['name'] ?? ('col' . $i);
            }
            $rows = $stmt->fetchAll();
            if (!$rows) continue;
            $out .= "-- Table: $table (" . count($rows) . " rows)\n";
            $colList = implode(',', array_map(fn($c) => "`$c`", $cols));
            foreach ($rows as $row) {
                $vals = [];
                foreach ($cols as $c) {
                    $v = $row[$c] ?? null;
                    $vals[] = $v === null ? 'NULL' : $this->pdo->quote((string)$v);
                }
                $out .= "INSERT INTO `$table` ($colList) VALUES (" . implode(',', $vals) . ");\n";
            }
            $out .= "\n";
        }
        if ($isMysql) $out .= "SET FOREIGN_KEY_CHECKS=1;\n";
        return $out;
    }

    public function createBackup(?int $createdBy): array
    {
        $dir = PETYAR_CORE . '/storage/backups';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $name = 'petyar-backup-' . date('Ymd-His') . '.sql';
        $path = $dir . '/' . $name;
        $i = 1;
        while (is_file($path)) { $name = 'petyar-backup-' . date('Ymd-His') . '-' . ($i++) . '.sql'; $path = $dir . '/' . $name; }
        $sql = $this->dumpSql();
        file_put_contents($path, $sql);
        $s = $this->pdo->prepare("INSERT INTO backup_runs (filename,file_path,file_size,created_by,status) VALUES (?,?,?,?, 'completed')");
        $s->execute([$name, 'storage/backups/' . $name, strlen($sql), $createdBy]);
        $id = (int)$this->pdo->lastInsertId();
        return ['id' => $id, 'filename' => $name, 'file_path' => $path, 'file_size' => strlen($sql)];
    }

    public function listRuns(): array
    {
        $s = $this->pdo->query(
            "SELECT b.*, u.full_name created_by_name FROM backup_runs b LEFT JOIN users u ON u.id=b.created_by ORDER BY b.id DESC LIMIT 50"
        );
        return $s->fetchAll();
    }

    public function findRun(int $id): ?array
    {
        $s = $this->pdo->prepare("SELECT * FROM backup_runs WHERE id=?");
        $s->execute([$id]);
        $r = $s->fetch();
        return $r ?: null;
    }
}
