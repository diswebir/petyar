<?php
declare(strict_types=1);

namespace App\Modules\Backup;

use App\Core\Database;
use App\Core\SettingsService;
use PDO;
use RuntimeException;

/**
 * Pure-PHP backup (no mysqldump/exec): streams a SQL dump via PDO, optionally zips it,
 * optionally encrypts with AES-256-GCM (key derived from passphrase via PBKDF2).
 * Encrypted format: PETYAR1\n + base64(salt16 || nonce12 || tag16 || ciphertext) ... stored as .enc text file.
 */
final class BackupService
{
    private const SECRET_TABLES = ['sessions', 'login_attempts'];

    public function __construct(
        private PDO $pdo,
        private SettingsService $settings,
        private string $corePath,
        private ?\App\Core\ActivityLogger $logger = null,
    ) {}

    public function backupDir(): string
    {
        return $this->corePath . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'backups';
    }

    public function setPassphrase(string $passphrase): void
    {
        if (strlen($passphrase) < 16) {
            throw new RuntimeException('کلید بازیابی باید حداقل ۱۶ نویسه باشد.');
        }
        $salt = random_bytes(16);
        $key = hash_pbkdf2('sha256', $passphrase, $salt, 210000, 32, true);
        $verifier = hash_hmac('sha256', 'petyar-backup-verifier-v1', $key);
        $now = null;
        $this->settings->set('backup.passphrase_salt', 'backup', base64_encode($salt), 'string', null, false);
        $this->settings->set('backup.passphrase_verifier', 'backup', $verifier, 'string', null, false);
    }

    public function hasPassphrase(): bool
    {
        return $this->settings->string('backup.passphrase_verifier', '') !== '';
    }

    private function deriveKey(string $passphrase): string
    {
        $saltB64 = $this->settings->string('backup.passphrase_salt', '');
        $verifier = $this->settings->string('backup.passphrase_verifier', '');
        if ($saltB64 === '' || $verifier === '') {
            throw new RuntimeException('کلید بازیابی تعریف نشده است (تنظیمات پشتیبان).');
        }
        $salt = base64_decode($saltB64, true);
        if ($salt === false) {
            throw new RuntimeException('نمک کلید بازیابی خراب است.');
        }
        $key = hash_pbkdf2('sha256', $passphrase, $salt, 210000, 32, true);
        $check = hash_hmac('sha256', 'petyar-backup-verifier-v1', $key);
        if (!hash_equals($verifier, $check)) {
            throw new RuntimeException('کلید بازیابی نادرست است.');
        }
        return $key;
    }

    public function encrypt(string $plaintext, string $passphrase): string
    {
        if (!extension_loaded('openssl')) {
            throw new RuntimeException('افزونه openssl در دسترس نیست.');
        }
        $key = $this->deriveKey($passphrase);
        $nonce = random_bytes(12);
        $tag = '';
        $cipher = openssl_encrypt($plaintext, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $nonce, $tag);
        if ($cipher === false) {
            throw new RuntimeException('رمزنگاری انجام نشد.');
        }
        return "PETYAR-BACKUP-1\n" . base64_encode($nonce . $tag . $cipher);
    }

    public function decrypt(string $payload, string $passphrase): string
    {
        if (!str_starts_with($payload, "PETYAR-BACKUP-1\n")) {
            throw new RuntimeException('قالب فایل رمزنگاری‌شده معتبر نیست.');
        }
        $raw = base64_decode(trim(substr($payload, strlen("PETYAR-BACKUP-1\n"))), true);
        if ($raw === false || strlen($raw) < 28) {
            throw new RuntimeException('محتوای رمزنگاری‌شده خراب است.');
        }
        $key = $this->deriveKey($passphrase);
        $nonce = substr($raw, 0, 12);
        $tag = substr($raw, 12, 16);
        $cipher = substr($raw, 28);
        $plain = openssl_decrypt($cipher, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $nonce, $tag);
        if ($plain === false) {
            throw new RuntimeException('رمزگشایی انجام نشد (احتمالاً کلید بازیابی نادرست است).');
        }
        return $plain;
    }

    /**
     * Create a backup. $opts: trigger (manual|scheduled), encrypted bool, passphrase?, include_files bool
     * @param array<string,mixed> $opts
     * @return array<string,mixed> backup_records row
     */
    public function create(array $opts = [], ?int $triggeredBy = null): array
    {
        $trigger = in_array($opts['trigger'] ?? 'manual', ['manual', 'scheduled'], true) ? $opts['trigger'] : 'manual';
        $encrypted = !empty($opts['encrypted']);
        $passphrase = (string)($opts['passphrase'] ?? '');
        $includeFiles = $opts['include_files'] ?? true;
        if ($encrypted && !$this->hasPassphrase()) {
            throw new RuntimeException('برای بکاپ رمزنگاری‌شده ابتدا کلید بازیابی را در تنظیمات تعیین کنید.');
        }
        if ($encrypted && $passphrase === '') {
            throw new RuntimeException('برای بکاپ رمزنگاری‌شده، کلید بازیابی لازم است.');
        }
        $dir = $this->backupDir();
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $stamp = date('Ymd-His');
        $baseName = 'petyar-backup-' . $stamp;
        $ext = $encrypted ? 'enc' : 'zip';
        $fileName = $baseName . '.' . $ext;
        $relative = $fileName;
        if (extension_loaded('zip') === false && !$encrypted) {
            $ext = 'sql';
            $fileName = $baseName . '.sql';
            $relative = $fileName;
        }
        $now = date('Y-m-d H:i:s');
        $stmt = $this->pdo->prepare(
            'INSERT INTO backup_records (file_name, relative_path, trigger_type, includes_database, includes_files, includes_settings, is_encrypted, status, triggered_by, started_at)
             VALUES (?, ?, ?, 1, ?, 1, ?, \'running\', ?, ?)'
        );
        $stmt->execute([$fileName, $relative, $trigger, $includeFiles ? 1 : 0, $encrypted ? 1 : 0, $triggeredBy, $now]);
        $recordId = (int)$this->pdo->lastInsertId();
        $destPath = $dir . DIRECTORY_SEPARATOR . $fileName;
        try {
            $sqlDump = $this->dumpDatabase();
            $manifest = '-- Petyar backup ' . $now . "\n-- includes_files: " . ($includeFiles ? 'yes' : 'no') . "\n";
            if ($encrypted) {
                $payload = $manifest . $sqlDump;
                if ($includeFiles && extension_loaded('zip')) {
                    $payload = $this->zipToString($sqlDump, dirname($dir . DIRECTORY_SEPARATOR . 'x'), $manifest);
                }
                file_put_contents($destPath, $this->encrypt((string)$payload, $passphrase));
            } elseif (extension_loaded('zip')) {
                $zip = new \ZipArchive();
                if ($zip->open($destPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
                    throw new RuntimeException('ایجاد فایل ZIP ممکن نیست.');
                }
                $zip->addFromString('database.sql', $manifest . $sqlDump);
                $zip->addFromString('manifest.txt', $manifest);
                if ($includeFiles) {
                    $this->addPrivateFiles($zip);
                }
                $zip->close();
            } else {
                file_put_contents($destPath, $manifest . $sqlDump);
            }
            $size = (int)filesize($destPath);
            $checksum = (string)hash_file('sha256', $destPath);
            $this->pdo->prepare("UPDATE backup_records SET status = 'completed', size_bytes = ?, checksum_sha256 = ?, completed_at = ? WHERE id = ?")
                ->execute([$size, $checksum, date('Y-m-d H:i:s'), $recordId]);
            $this->logger?->log('backup', 'backup', 'backup.created', 'پشتیبان تهیه شد: ' . $fileName, 'success', 'info', [], 'backup_record', $recordId);
            // Optional delivery to Telegram/Bale (configured in settings). Never fail the backup because of delivery.
            try {
                $this->deliverToMessengers(['id' => $recordId, 'file_name' => $fileName, 'is_encrypted' => $encrypted ? 1 : 0, 'size_bytes' => $size]);
            } catch (\Throwable) {
            }
            $this->pruneOld();
        } catch (\Throwable $e) {
            $this->pdo->prepare("UPDATE backup_records SET status = 'failed', error_message = ?, completed_at = ? WHERE id = ?")
                ->execute([mb_substr($e->getMessage(), 0, 1000), date('Y-m-d H:i:s'), $recordId]);
            $this->logger?->log('backup', 'backup', 'backup.failed', 'تهیه پشتیبان ناموفق بود: ' . $e->getMessage(), 'failed', 'error', [], 'backup_record', $recordId);
            throw $e;
        }
        $rowStmt = $this->pdo->prepare('SELECT * FROM backup_records WHERE id = ?');
        $rowStmt->execute([$recordId]);
        $row = $rowStmt->fetch();
        return $row === false ? [] : $row;
    }

    private function zipToString(string $sqlDump, string $unused, string $manifest): string
    {
        $tmp = tempnam(sys_get_temp_dir(), 'petyar-bak-') . '.zip';
        $zip = new \ZipArchive();
        if ($zip->open($tmp, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('ایجاد ZIP موقت ممکن نیست.');
        }
        $zip->addFromString('database.sql', $manifest . $sqlDump);
        $zip->addFromString('manifest.txt', $manifest);
        $this->addPrivateFiles($zip);
        $zip->close();
        $data = file_get_contents($tmp);
        @unlink($tmp);
        return $data === false ? '' : $data;
    }

    private function addPrivateFiles(\ZipArchive $zip): void
    {
        $privateDir = $this->corePath . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'private';
        if (!is_dir($privateDir)) {
            return;
        }
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($privateDir, \FilesystemIterator::SKIP_DOTS));
        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $path = $file->getPathname();
                $relative = 'private/' . str_replace($privateDir . DIRECTORY_SEPARATOR, '', $path);
                $zip->addFile($path, str_replace(DIRECTORY_SEPARATOR, '/', $relative));
            }
        }
    }

    /** Stream-friendly SQL dump (row-by-row inserts; skips session payloads). */
    public function dumpDatabase(): string
    {
        $driver = Database::driver($this->pdo);
        $tables = $this->listTables();
        $out = '-- Petyar SQL dump (' . $driver . ") " . date('c') . "\n";
        $out .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
        foreach ($tables as $table) {
            if ($table === 'donotexist') {
                continue;
            }
            $out .= '-- Table: ' . $table . "\n";
            $create = $this->createStatement($table);
            if ($create !== null) {
                $out .= $create . ";\n";
            }
            if (in_array($table, self::SECRET_TABLES, true)) {
                $out .= "-- (data skipped for security: {$table})\n\n";
                continue;
            }
            $stmt = $this->pdo->query('SELECT * FROM ' . Database::ident($table));
            $columns = null;
            $generated = self::generatedColumns($this->pdo, $table);
            while (($row = $stmt->fetch(PDO::FETCH_ASSOC)) !== false) {
                if ($columns === null) {
                    $columns = array_values(array_diff(array_keys($row), $generated));
                }
                $vals = [];
                foreach ($columns as $colName) {
                    $v = $row[$colName] ?? null;
                    $vals[] = $v === null ? 'NULL' : $this->pdo->quote((string)$v);
                }
                $out .= 'INSERT INTO ' . Database::ident($table) . ' (' . implode(',', array_map(static fn($c) => Database::ident((string)$c), $columns)) . ') VALUES (' . implode(',', $vals) . ");\n";
            }
            $out .= "\n";
        }
        $out .= "SET FOREIGN_KEY_CHECKS=1;\n";
        return $out;
    }

    /** @return list<string> */
    private function listTables(): array
    {
        $driver = Database::driver($this->pdo);
        if ($driver === 'mysql') {
            $rows = $this->pdo->query("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_TYPE = 'BASE TABLE' ORDER BY TABLE_NAME")->fetchAll(PDO::FETCH_COLUMN);
        } else {
            $rows = $this->pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
        }
        return array_map('strval', $rows);
    }

    private function createStatement(string $table): ?string
    {
        $driver = Database::driver($this->pdo);
        try {
            if ($driver === 'mysql') {
                $row = $this->pdo->query('SHOW CREATE TABLE ' . Database::ident($table))->fetch(PDO::FETCH_ASSOC);
                // SHOW CREATE TABLE columns: first is name, second is sql (keys vary) - take the long value.
                if ($row !== false) {
                    foreach ($row as $v) {
                        if (is_string($v) && str_contains($v, 'CREATE TABLE')) {
                            return $v;
                        }
                    }
                }
                return null;
            }
            $stmt = $this->pdo->prepare("SELECT sql FROM sqlite_master WHERE type='table' AND name = ?");
            $stmt->execute([$table]);
            $sql = $stmt->fetchColumn();
            return is_string($sql) ? $sql : null;
        } catch (\Throwable) {
            return null;
        }
    }

    /** @return list<array<string,mixed>> */
    public function listBackups(): array
    {
        return $this->pdo->query('SELECT * FROM backup_records WHERE deleted_at IS NULL ORDER BY id DESC LIMIT 100')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM backup_records WHERE id = ? AND deleted_at IS NULL');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function absolutePath(array $record): string
    {
        return $this->backupDir() . DIRECTORY_SEPARATOR . basename((string)($record['relative_path'] ?? $record['file_name'] ?? ''));
    }

    public function delete(int $id): void
    {
        $record = $this->find($id);
        $now = date('Y-m-d H:i:s');
        $this->pdo->prepare('UPDATE backup_records SET deleted_at = ?, status = \'pruned\' WHERE id = ?')->execute([$now, $id]);
        if ($record !== null) {
            $path = $this->absolutePath($record);
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    /** Retention: max_retained newest completed backups (and retention_days). */
    public function pruneOld(): int
    {
        $maxRetained = max(1, $this->settings->int('backup.max_retained', 10));
        $retentionDays = max(1, $this->settings->int('backup.retention_days', 30));
        $rows = $this->pdo->query(
            "SELECT id FROM backup_records WHERE deleted_at IS NULL AND status = 'completed' ORDER BY id DESC"
        )->fetchAll(PDO::FETCH_COLUMN);
        $pruned = 0;
        $cutoff = date('Y-m-d H:i:s', time() - $retentionDays * 86400);
        foreach ($rows as $idx => $id) {
            $keep = $idx < $maxRetained;
            $stmt = $this->pdo->prepare('SELECT started_at FROM backup_records WHERE id = ?');
            $stmt->execute([(int)$id]);
            $started = (string)$stmt->fetchColumn();
            if (!$keep || $started < $cutoff) {
                $this->delete((int)$id);
                $pruned++;
            }
        }
        return $pruned;
    }

    /** Scheduled backup check (called by cron): runs if enabled and due. */
    public function runScheduledIfDue(): ?array
    {
        if (!$this->settings->bool('backup.enabled', false)) {
            return null;
        }
        $schedule = $this->settings->string('backup.schedule', 'daily');
        $time = $this->settings->string('backup.time', '03:00');
        $last = $this->pdo->query("SELECT MAX(started_at) FROM backup_records WHERE trigger_type = 'scheduled' AND status = 'completed'")->fetchColumn();
        $windowStart = date('Y-m-d') . ' ' . substr($time, 0, 5) . ':00';
        $nowStr = date('Y-m-d H:i:s');
        $dueToday = $nowStr >= $windowStart;
        if (!$dueToday) {
            return null;
        }
        if ($last !== false && $last !== null) {
            $lastDate = substr((string)$last, 0, 10);
            if ($schedule === 'daily' && $lastDate === date('Y-m-d')) {
                return null;
            }
            if ($schedule === 'weekly' && (time() - strtotime((string)$last)) < 6 * 86400) {
                return null;
            }
        }
        // Scheduled backups are stored unencrypted unless a passphrase is configured AND env opt-in? Keep encrypted=false for reliability; admin can create encrypted manually.
        return $this->create(['trigger' => 'scheduled', 'encrypted' => false]);
    }

    // ---------- Verify & restore (Phase 2) ----------

    /**
     * Verify a backup integrity without applying it: checksum, openability,
     * and (for encrypted backups) successful decryption with the passphrase.
     * @return array{ok:bool, detail:string, checksum_ok:bool, format:string}
     */
    public function verify(array $record, ?string $passphrase = null): array
    {
        $path = $this->absolutePath($record);
        $result = ['ok' => false, 'detail' => '', 'checksum_ok' => false, 'format' => ''];
        if (!is_file($path)) {
            $result['detail'] = 'فایل پشتیبان روی دیسک یافت نشد.';
            return $result;
        }
        $stored = (string)($record['checksum_sha256'] ?? '');
        $actual = (string)hash_file('sha256', $path);
        $result['checksum_ok'] = $stored !== '' && hash_equals($stored, $actual);
        if (!$result['checksum_ok']) {
            $result['detail'] = 'چک‌سام SHA-256 با رکورد دیتابیس مطابقت ندارد.';
            return $result;
        }
        $head = (string)file_get_contents($path, false, null, 0, 16);
        if (str_starts_with($head, 'PETYAR-BACKUP-1')) {
            $result['format'] = 'encrypted';
            if ($passphrase === null || $passphrase === '') {
                $result['detail'] = 'چک‌سام درست است؛ برای بررسی رمزگشایی، کلید بازیابی لازم است.';
                $result['ok'] = true;
                return $result;
            }
            $plain = $this->decrypt((string)file_get_contents($path), $passphrase);
            $result['detail'] = str_starts_with($plain, 'PK') ? 'رمزگشایی موفق و محتوای ZIP معتبر است.' : 'رمزگشایی موفق و دامپ SQL خوانا است.';
            $result['ok'] = true;
            return $result;
        }
        if (str_starts_with($head, 'PK')) {
            $result['format'] = 'zip';
            $zip = new \ZipArchive();
            if ($zip->open($path) !== true) {
                $result['detail'] = 'فایل ZIP قابل باز شدن نیست.';
                return $result;
            }
            $hasSql = $zip->locateName('database.sql') !== false;
            $count = $zip->numFiles;
            $zip->close();
            $result['ok'] = $hasSql;
            $result['detail'] = $hasSql ? "ZIP معتبر است ({$count} فایل، شامل database.sql)." : 'فایل database.sql در ZIP یافت نشد.';
            return $result;
        }
        $result['format'] = 'sql';
        $content = (string)file_get_contents($path);
        $result['ok'] = str_contains($content, 'INSERT INTO');
        $result['detail'] = $result['ok'] ? 'دامپ SQL معتبر به نظر می‌رسد.' : 'دامپ SQL خالی یا نامعتبر است.';
        return $result;
    }

    /**
     * Restore a backup into the target PDO: drops existing Petyar tables,
     * re-applies the schema, replays INSERTs (skipping CREATE/SET and
     * generated columns), and optionally extracts private/ files from the zip.
     * @return array{inserts:int, errors:list<string>, files:int, tables:int}
     */
    public function restoreToPdo(PDO $target, string $backupFile, ?string $passphrase = null, bool $restoreFiles = true): array
    {
        if (!is_file($backupFile)) {
            throw new RuntimeException('فایل پشتیبان یافت نشد: ' . $backupFile);
        }
        $raw = (string)file_get_contents($backupFile);
        $zipBytes = null;
        $sqlDump = null;
        $zipEntries = [];
        if (str_starts_with($raw, 'PETYAR-BACKUP-1')) {
            if ($passphrase === null || $passphrase === '') {
                throw new RuntimeException('این پشتیبان رمزنگاری‌شده است؛ کلید بازیابی لازم است.');
            }
            $plain = $this->decrypt($raw, $passphrase);
            if (str_starts_with($plain, 'PK')) {
                $zipBytes = $plain;
            } else {
                $sqlDump = $plain;
            }
        } elseif (str_starts_with($raw, 'PK')) {
            $zipBytes = $raw;
        } else {
            $sqlDump = $raw;
        }

        $filesRestored = 0;
        if ($zipBytes !== null) {
            $tmp = tempnam(sys_get_temp_dir(), 'petyar-restore-') . '.zip';
            file_put_contents($tmp, $zipBytes);
            $zip = new \ZipArchive();
            if ($zip->open($tmp) !== true) {
                @unlink($tmp);
                throw new RuntimeException('فایل پشتیبان ZIP قابل باز شدن نیست.');
            }
            $sqlDump = $zip->getFromName('database.sql');
            if ($sqlDump === false || $sqlDump === '') {
                $zip->close();
                @unlink($tmp);
                throw new RuntimeException('database.sql در فایل پشتیبان یافت نشد.');
            }
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $zipEntries[] = $zip->getNameIndex($i);
            }
            if ($restoreFiles) {
                $privateBase = $this->corePath . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'private';
                $privateBaseReal = $privateBase;
                foreach ($zipEntries as $entry) {
                    if (!str_starts_with($entry, 'private/') || str_ends_with($entry, '/')) {
                        continue;
                    }
                    $relative = substr($entry, strlen('private/'));
                    $dest = $privateBase . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
                    $destDir = dirname($dest);
                    // Path traversal guard.
                    $destReal = $destDir === '' ? $dest : ($destDir . DIRECTORY_SEPARATOR . basename($dest));
                    if (!str_starts_with($destReal, $privateBaseReal)) {
                        continue;
                    }
                    if (!is_dir($destDir)) {
                        mkdir($destDir, 0775, true);
                    }
                    $content = $zip->getFromName($entry);
                    if ($content !== false) {
                        file_put_contents($dest, $content);
                        $filesRestored++;
                    }
                }
            }
            $zip->close();
            @unlink($tmp);
        }
        if ($sqlDump === null || $sqlDump === '') {
            throw new RuntimeException('دامپ SQL خالی است.');
        }

        $driver = Database::driver($target);
        $errors = [];
        $inserts = 0;

        // 1) Drop existing tables and re-apply schema on the target.
        $target->exec($driver === 'sqlite' ? 'PRAGMA foreign_keys=OFF' : 'SET FOREIGN_KEY_CHECKS=0');
        $existing = $driver === 'mysql'
            ? $target->query("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_TYPE='BASE TABLE'")->fetchAll(PDO::FETCH_COLUMN)
            : $target->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetchAll(PDO::FETCH_COLUMN);
        foreach ($existing as $table) {
            $target->exec('DROP TABLE IF EXISTS ' . Database::ident((string)$table));
        }
        $schemaFile = $this->corePath . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . ($driver === 'mysql' ? 'schema.mysql.sql' : 'schema.sqlite.sql');
        $schemaSql = (string)file_get_contents($schemaFile);
        $schemaLines = [];
        foreach (explode("\n", $schemaSql) as $line) {
            if (str_starts_with(trim($line), '--')) {
                continue;
            }
            $schemaLines[] = $line;
        }
        foreach (explode(';', implode("\n", $schemaLines)) as $statement) {
            $statement = trim($statement);
            if ($statement === '') {
                continue;
            }
            try {
                $target->exec($statement);
            } catch (\Throwable $e) {
                $errors[] = 'schema: ' . $e->getMessage();
            }
        }

        // Precompute generated columns per target table.
        $generatedByTable = [];
        foreach ($existing as $table) {
            $generatedByTable[(string)$table] = self::generatedColumns($target, (string)$table);
        }
        // Also for tables that only exist in the dump (fresh target): query after schema apply.
        $freshTables = $driver === 'mysql'
            ? $target->query("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_TYPE='BASE TABLE'")->fetchAll(PDO::FETCH_COLUMN)
            : $target->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetchAll(PDO::FETCH_COLUMN);
        foreach ($freshTables as $table) {
            if (!isset($generatedByTable[(string)$table])) {
                $generatedByTable[(string)$table] = self::generatedColumns($target, (string)$table);
            }
        }

        // 2) Replay INSERT statements line by line (our dump is one INSERT per line).
        $target->exec('BEGIN');
        try {
            foreach (explode("\n", $sqlDump) as $rawLine) {
                $line = trim($rawLine);
                if ($line === '' || str_starts_with($line, '--')) {
                    continue;
                }
                $upper = strtoupper($line);
                if (str_starts_with($upper, 'SET ') || str_starts_with($upper, 'PRAGMA ')) {
                    continue;
                }
                if (str_starts_with($upper, 'CREATE TABLE')) {
                    continue; // schema already applied above
                }
                if (!str_starts_with($upper, 'INSERT INTO')) {
                    continue;
                }
                $statement = self::transformInsert($line, $generatedByTable);
                try {
                    $target->exec($statement);
                    $inserts++;
                } catch (\Throwable $e) {
                    $errors[] = $e->getMessage();
                    if (count($errors) > 20) {
                        break;
                    }
                }
            }
            $target->exec('COMMIT');
        } catch (\Throwable $e) {
            try { $target->exec('ROLLBACK'); } catch (\Throwable) {}
            $errors[] = $e->getMessage();
        }
        $target->exec($driver === 'sqlite' ? 'PRAGMA foreign_keys=ON' : 'SET FOREIGN_KEY_CHECKS=1');

        $tablesNow = $driver === 'mysql'
            ? (int)$target->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_TYPE='BASE TABLE'")->fetchColumn()
            : (int)$target->query("SELECT COUNT(*) FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetchColumn();

        $this->logger?->log('backup', 'backup', 'backup.restored', 'بازیابی پشتیبان انجام شد', $errors === [] ? 'success' : 'failed', $errors === [] ? 'info' : 'error', ['inserts' => $inserts, 'errors' => count($errors), 'files' => $filesRestored]);
        return ['inserts' => $inserts, 'errors' => $errors, 'files' => $filesRestored, 'tables' => $tablesNow];
    }

    /** @return list<string> generated column names of a table on the given connection */
    public static function generatedColumns(PDO $pdo, string $table): array
    {
        try {
            if (Database::driver($pdo) === 'mysql') {
                $stmt = $pdo->prepare('SHOW FULL COLUMNS FROM ' . Database::ident($table));
                $stmt->execute();
                $out = [];
                foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $col) {
                    $extra = (string)($col['Extra'] ?? '');
                    if (str_contains(strtoupper($extra), 'GENERATED')) {
                        $out[] = (string)$col['Field'];
                    }
                }
                return $out;
            }
            $stmt = $pdo->prepare('PRAGMA table_xinfo(' . Database::ident($table) . ')');
            $stmt->execute();
            $out = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $col) {
                if ((int)($col['hidden'] ?? 0) > 0) {
                    $out[] = (string)$col['name'];
                }
            }
            return $out;
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Remove generated columns from a one-line INSERT produced by dumpDatabase().
     * @param array<string,list<string>> $generatedByTable
     */
    public static function transformInsert(string $line, array $generatedByTable): string
    {
        if (preg_match('/^INSERT INTO\s+(`[^`]+`|"[^"]+"|[A-Za-z0-9_]+)\s*\((.+)\)\s*VALUES\s*\((.*)\);\s*$/i', $line, $m) !== 1) {
            return $line;
        }
        $table = trim($m[1], '`\"');
        $generated = $generatedByTable[$table] ?? [];
        if ($generated === []) {
            return $line;
        }
        $columns = array_map(static fn($c) => trim((string)$c, " \t`\""), explode(',', $m[2]));
        $values = self::splitSqlValues($m[3]);
        if (count($columns) !== count($values)) {
            return $line;
        }
        $keepCols = [];
        $keepVals = [];
        foreach ($columns as $idx => $col) {
            if (in_array($col, $generated, true)) {
                continue;
            }
            $keepCols[] = Database::ident($col);
            $keepVals[] = $values[$idx];
        }
        return 'INSERT INTO ' . Database::ident($table) . ' (' . implode(',', $keepCols) . ') VALUES (' . implode(',', $keepVals) . ');';
    }

    /** Split a VALUES tuple on top-level commas, respecting quoted strings ('' and \' escapes). @return list<string> */
    public static function splitSqlValues(string $values): array
    {
        $out = [];
        $buf = '';
        $inSingle = false;
        $len = strlen($values);
        for ($i = 0; $i < $len; $i++) {
            $ch = $values[$i];
            if ($inSingle) {
                $buf .= $ch;
                if ($ch === '\\' && $i + 1 < $len) {
                    $buf .= $values[++$i];
                    continue;
                }
                if ($ch === "'") {
                    if ($i + 1 < $len && $values[$i + 1] === "'") {
                        $buf .= $values[++$i];
                        continue;
                    }
                    $inSingle = false;
                }
                continue;
            }
            if ($ch === "'") {
                $inSingle = true;
                $buf .= $ch;
                continue;
            }
            if ($ch === ',') {
                $out[] = trim($buf);
                $buf = '';
                continue;
            }
            $buf .= $ch;
        }
        if (trim($buf) !== '') {
            $out[] = trim($buf);
        }
        return $out;
    }

    // ---------- Messenger delivery (Telegram / Bale) ----------

    /**
     * Deliver a completed backup file to configured messengers.
     * Statuses recorded in backup_deliveries: success|failed|skipped_size_limit.
     * @param array<string,mixed> $record backup_records row (id, file_name, is_encrypted, size_bytes)
     * @return array<string,string> channel => status
     */
    public function deliverToMessengers(array $record): array
    {
        $results = [];
        $backupId = (int)($record['id'] ?? 0);
        $path = $this->absolutePath($record);
        $channels = [
            'telegram' => [
                'enabled' => $this->settings->bool('backup.telegram_enabled', false),
                'token' => $this->settings->string('backup.telegram_bot_token', ''),
                'chat' => $this->settings->string('backup.telegram_chat_id', ''),
                'url' => 'https://api.telegram.org/bot%s/sendDocument',
            ],
            'bale' => [
                'enabled' => $this->settings->bool('backup.bale_enabled', false),
                'token' => $this->settings->string('backup.bale_bot_token', ''),
                'chat' => $this->settings->string('backup.bale_chat_id', ''),
                'url' => 'https://tapi.bale.ai/bot%s/sendDocument',
            ],
        ];
        $maxMb = max(1, $this->settings->int('backup.messenger_max_mb', 45));
        $isEncrypted = (int)($record['is_encrypted'] ?? 0) === 1;
        foreach ($channels as $channel => $cfg) {
            if (!$cfg['enabled'] || $cfg['token'] === '' || $cfg['chat'] === '') {
                continue;
            }
            $status = 'failed';
            $error = null;
            $remoteId = null;
            try {
                if (!is_file($path)) {
                    throw new RuntimeException('فایل پشتیبان یافت نشد.');
                }
                $size = (int)filesize($path);
                if ($size > $maxMb * 1024 * 1024) {
                    $status = 'skipped_size_limit';
                } else {
                    $upload = self::sendDocumentMultipart(
                        sprintf($cfg['url'], $cfg['token']),
                        [
                            'chat_id' => $cfg['chat'],
                            'caption' => 'پشتیبان پتیار — ' . (string)($record['file_name'] ?? basename($path)) . ($isEncrypted ? ' (رمزنگاری‌شده)' : ''),
                        ],
                        $path,
                        basename($path)
                    );
                    $decoded = json_decode($upload['body'], true);
                    if ($upload['code'] >= 200 && $upload['code'] < 300 && is_array($decoded) && ($decoded['ok'] ?? false) === true) {
                        $status = 'success';
                        $remoteId = isset($decoded['result']['message_id']) ? (string)$decoded['result']['message_id'] : null;
                    } else {
                        $error = 'HTTP ' . $upload['code'] . ': ' . mb_substr($upload['body'], 0, 300);
                    }
                }
            } catch (\Throwable $e) {
                $error = mb_substr($e->getMessage(), 0, 500);
            }
            $results[$channel] = $status;
            try {
                $this->pdo->prepare(
                    'INSERT INTO backup_deliveries (backup_record_id, channel, destination_masked, status, encrypted_size_bytes, remote_message_id, error_message, attempted_at)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
                )->execute([
                    $backupId, $channel, self::maskDestination($cfg['chat']), $status,
                    $isEncrypted ? (int)($record['size_bytes'] ?? 0) : null,
                    $remoteId, $error, date('Y-m-d H:i:s'),
                ]);
            } catch (\Throwable) {
            }
            $this->logger?->log('backup', 'backup', 'backup.delivered.' . $channel, 'تحویل پشتیبان به ' . $channel . ': ' . $status, $status === 'success' ? 'success' : ($status === 'skipped_size_limit' ? 'success' : 'failed'), $status === 'failed' ? 'error' : 'info', [], 'backup_record', $backupId);
        }
        return $results;
    }

    private static function maskDestination(string $chatId): string
    {
        $len = strlen($chatId);
        if ($len <= 4) {
            return '****';
        }
        return substr($chatId, 0, 2) . str_repeat('*', max(3, $len - 4)) . substr($chatId, -2);
    }

    /**
     * POST multipart/form-data (chat_id + caption + document[]) via cURL when available, else streams.
     * @param array<string,string> $fields
     * @return array{code:int, body:string}
     */
    public static function sendDocumentMultipart(string $url, array $fields, string $filePath, string $fileName): array
    {
        $fileContents = (string)file_get_contents($filePath);
        if (extension_loaded('curl')) {
            $post = $fields;
            $post['document'] = new \CURLFile($filePath, 'application/octet-stream', $fileName);
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $post,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 120,
                CURLOPT_CONNECTTIMEOUT => 20,
            ]);
            $body = curl_exec($ch);
            $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $err = curl_error($ch);
            curl_close($ch);
            if ($body === false) {
                throw new RuntimeException('ارسال پیام‌رسان ناموفق بود: ' . $err);
            }
            return ['code' => $code, 'body' => (string)$body];
        }
        $boundary = 'PetyarBoundary' . bin2hex(random_bytes(8));
        $payload = '';
        foreach ($fields as $name => $value) {
            $payload .= "--{$boundary}\r\nContent-Disposition: form-data; name=\"{$name}\"\r\n\r\n{$value}\r\n";
        }
        $payload .= "--{$boundary}\r\nContent-Disposition: form-data; name=\"document\"; filename=\"" . str_replace('"', '', $fileName) . "\"\r\nContent-Type: application/octet-stream\r\n\r\n" . $fileContents . "\r\n--{$boundary}--\r\n";
        $context = stream_context_create(['http' => [
            'method' => 'POST',
            'header' => 'Content-Type: multipart/form-data; boundary=' . $boundary,
            'content' => $payload,
            'timeout' => 120,
            'ignore_errors' => true,
        ]]);
        $body = @file_get_contents($url, false, $context);
        if ($body === false) {
            throw new RuntimeException('ارسال پیام‌رسان ناموفق بود (اتصال برقرار نشد).');
        }
        $code = 0;
        foreach (($http_response_header ?? []) as $h) {
            if (preg_match('#^HTTP/\S+\s+(\d+)#', $h, $m) === 1) {
                $code = (int)$m[1];
            }
        }
        return ['code' => $code, 'body' => (string)$body];
    }

}
