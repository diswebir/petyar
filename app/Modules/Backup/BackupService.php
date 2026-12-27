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
        $this->settings->set('backup', 'backup.passphrase_salt', base64_encode($salt), 'string', null, false);
        $this->settings->set('backup', 'backup.passphrase_verifier', $verifier, 'string', null, false);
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
            while (($row = $stmt->fetch(PDO::FETCH_ASSOC)) !== false) {
                if ($columns === null) {
                    $columns = array_keys($row);
                }
                $vals = [];
                foreach ($row as $v) {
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
        return $this->backupDir() . DIRECTORY_SEPARATOR . basename((string)$record['relative_path']);
    }

    public function delete(int $id): void
    {
        $record = $this->find($id);
        $now = date('Y-m-d H:i:s');
        $this->pdo->prepare('UPDATE backup_records SET deleted_at = ?, status = \'pruned\', updated_at = NULL WHERE id = ?')->execute([$now, $id]);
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
}
