<?php
declare(strict_types=1);

namespace App\Modules\Installer;

use App\Core\Database;
use PDO;
use RuntimeException;

/** Web-installer domain logic: environment checks, migration, seed, admin creation, lock. */
final class InstallerService
{
    /** @var list<string> */
    public const TABLES = [
        'users', 'roles', 'permissions', 'role_permission', 'user_role', 'sessions', 'login_attempts',
        'customers', 'customer_notes', 'doctors', 'doctor_customer_assignments',
        'pet_types', 'pet_breeds', 'uploaded_files', 'pets', 'pet_documents', 'pet_passports', 'insurance_records',
        'clinic_schedules', 'holidays_and_exceptions', 'doctor_schedules', 'doctor_leaves_and_exceptions',
        'doctor_booking_locks', 'visit_types', 'recurring_appointment_series', 'appointments',
        'appointment_status_history', 'visits', 'medical_records', 'medical_record_entries',
        'pet_diseases', 'pet_allergies', 'vaccination_records', 'settings', 'activity_logs', 'audit_logs',
        'backup_records', 'backup_deliveries', 'notifications',
    ];

    /** @return list<array{key:string,label:string,ok:bool,required:bool,detail:string}> */
    public function environmentChecks(string $corePath, string $publicPath): array
    {
        $checks = [];
        $add = static function (string $key, string $label, bool $ok, bool $required, string $detail = '') use (&$checks): void {
            $checks[] = ['key' => $key, 'label' => $label, 'ok' => $ok, 'required' => $required, 'detail' => $detail];
        };
        $add('php_version', 'نسخه PHP حداقل 8.2', version_compare(PHP_VERSION, '8.2.0', '>='), true, PHP_VERSION);
        foreach (['mbstring' => 'mbstring', 'openssl' => 'openssl', 'json' => 'json (داخلی PHP 8)', 'filter' => 'filter', 'hash' => 'hash'] as $ext => $label) {
            $add('ext_' . $ext, 'افزونه ' . $label, extension_loaded($ext), true);
        }
        $add('ext_pdo', 'افزونه PDO', extension_loaded('pdo'), true);
        $add('ext_pdo_mysql', 'درایور pdo_mysql (تولید)', extension_loaded('pdo_mysql'), false, 'برای cPanel/MySQL لازم است؛ در این محیط ممکن است فعال نباشد');
        $add('ext_pdo_sqlite', 'درایور pdo_sqlite (تست محلی)', extension_loaded('pdo_sqlite'), false);
        foreach (['zip' => 'zip (بکاپ ZIP)', 'gd' => 'gd (تصویر)', 'fileinfo' => 'fileinfo (تشخیص MIME)', 'curl' => 'curl'] as $ext => $label) {
            $add('ext_' . $ext, 'افزونه توصیه‌شده ' . $label, extension_loaded($ext), false);
        }
        $add('ext_intl', 'افزونه توصیه‌شده intl', extension_loaded('intl'), false);
        $dirs = [
            'storage' => $corePath . DIRECTORY_SEPARATOR . 'storage',
            'storage_app_private' => $corePath . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'private',
            'storage_backups' => $corePath . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'backups',
            'framework_views' => $corePath . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'framework' . DIRECTORY_SEPARATOR . 'views',
            'branding' => $publicPath . DIRECTORY_SEPARATOR . 'branding',
            'core_writable' => $corePath,
        ];
        foreach ($dirs as $key => $dir) {
            $writable = is_dir($dir) && is_writable($dir);
            $add('dir_' . $key, 'قابل نوشتن: ' . $key, $writable, true, $dir);
        }
        $free = @disk_free_space($corePath);
        $add('disk', 'فضای دیسک آزاد حداقل 200MB', $free === false || $free > 200 * 1024 * 1024, false, $free === false ? '' : round($free / 1048576) . ' MB');
        $add('memory', 'memory_limit حداقل 128M', $this->iniBytes('memory_limit') >= 128 * 1024 * 1024, false, (string)ini_get('memory_limit'));
        $add('execution', 'max_execution_time حداقل 60', (int)ini_get('max_execution_time') >= 60 || (int)ini_get('max_execution_time') === 0, false, (string)ini_get('max_execution_time'));
        return $checks;
    }

    private function iniBytes(string $key): int
    {
        $v = trim((string)ini_get($key));
        if ($v === '' || $v === '-1') {
            return PHP_INT_MAX;
        }
        $num = (int)$v;
        return match (strtoupper(substr($v, -1))) {
            'G' => $num * 1024 * 1024 * 1024,
            'M' => $num * 1024 * 1024,
            'K' => $num * 1024,
            default => $num,
        };
    }

    /** @return array<string,mixed> db config */
    public function testConnection(array $db): PDO
    {
        $pdo = Database::pdoFromConfig($db + ['sqlite_path' => 'storage/app/database.sqlite'], null);
        if (Database::driver($pdo) === 'mysql') {
            $versionStmt = $pdo->query('SELECT VERSION() AS v');
            $version = (string)$versionStmt->fetchColumn();
            $engineStmt = $pdo->query("SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'innodb_probe'");
            $engineStmt->fetch();
            // InnoDB is the default engine on modern MySQL/MariaDB; verify via a probe table.
            $pdo->exec('CREATE TABLE IF NOT EXISTS innodb_probe (id INT PRIMARY KEY) ENGINE=InnoDB');
            $probe = $pdo->query("SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'innodb_probe'")->fetchColumn();
            $pdo->exec('DROP TABLE IF EXISTS innodb_probe');
            if (strtolower((string)$probe) !== 'innodb') {
                throw new RuntimeException('موتور InnoDB در دسترس نیست (ENGINe=' . (string)$probe . ').');
            }
            if (preg_match('/^(\d+)\.(\d+)/', $version, $m) === 1) {
                $major = (int)$m[1];
                $minor = (int)$m[2];
                $isMaria = stripos($version, 'maria') !== false;
                if ((!$isMaria && ($major < 8 || ($major === 8 && $minor < 0))) || ($isMaria && $major < 10)) {
                    throw new RuntimeException('نسخه MySQL/MariaDB کافی نیست: ' . $version . ' (حداقل MySQL 8.0 یا MariaDB 10.6)');
                }
            }
        }
        return $pdo;
    }

    public function existingTableCount(PDO $pdo): int
    {
        $count = 0;
        foreach (self::TABLES as $table) {
            try {
                $stmt = $pdo->prepare(Database::driver($pdo) === 'mysql'
                    ? "SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?"
                    : "SELECT COUNT(*) FROM sqlite_master WHERE type='table' AND name = ?");
                $stmt->execute([$table]);
                if ((int)$stmt->fetchColumn() > 0) {
                    $count++;
                }
            } catch (\Throwable) {
            }
        }
        return $count;
    }

    public function dropAll(PDO $pdo): void
    {
        if (Database::driver($pdo) === 'sqlite') {
            $pdo->exec('PRAGMA foreign_keys = OFF');
        }
        foreach (array_reverse(self::TABLES) as $table) {
            $pdo->exec('DROP TABLE IF EXISTS ' . Database::ident($table));
        }
        if (Database::driver($pdo) === 'sqlite') {
            $pdo->exec('PRAGMA foreign_keys = ON');
        }
    }

    public function migrate(PDO $pdo, string $corePath): void
    {
        $driver = Database::driver($pdo);
        $file = $corePath . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR
            . ($driver === 'mysql' ? 'schema.mysql.sql' : 'schema.sqlite.sql');
        $sql = file_get_contents($file);
        if ($sql === false) {
            throw new RuntimeException('فایل اسکیما یافت نشد.');
        }
        // Strip full-line comments, then split statements on semicolons (schema has no ';' inside strings).
        $lines = [];
        foreach (explode("\n", $sql) as $line) {
            $t = trim($line);
            if (str_starts_with($t, '--')) {
                continue;
            }
            $lines[] = $line;
        }
        $clean = implode("\n", $lines);
        foreach (explode(';', $clean) as $statement) {
            $statement = trim($statement);
            if ($statement === '') {
                continue;
            }
            $pdo->exec($statement);
        }
    }

    public function writeEnv(string $corePath, array $db, string $version, ?string $existingAppKey = null): string
    {
        $appKey = $existingAppKey ?: ('base64:' . base64_encode(random_bytes(32)));
        $lines = [
            '# Petyar environment (generated by installer - keep private)',
            'APP_NAME=Petyar',
            'APP_ENV=production',
            'APP_DEBUG=false',
            'APP_VERSION=' . $version,
            'APP_KEY=' . $appKey,
            'APP_INSTALLED=true',
            'APP_TIMEZONE=' . ($db['timezone'] ?? 'Asia/Tehran'),
            'DB_DRIVER=' . ($db['driver'] ?? 'mysql'),
            'DB_HOST=' . ($db['host'] ?? '127.0.0.1'),
            'DB_PORT=' . ($db['port'] ?? '3306'),
            'DB_NAME=' . ($db['name'] ?? 'petyar'),
            'DB_USER=' . ($db['user'] ?? 'petyar'),
            'DB_PASS=' . ($db['pass'] ?? ''),
            'DB_SQLITE_PATH=' . ($db['sqlite_path'] ?? 'storage/app/database.sqlite'),
            'PETYAR_CORE_PATH=',
        ];
        $path = $corePath . DIRECTORY_SEPARATOR . '.env';
        file_put_contents($path, implode("\n", $lines) . "\n");
        @chmod($path, 0600);
        return $appKey;
    }

    /** @return array<string,mixed> created admin user row */
    public function createAdmin(PDO $pdo, array $data): array
    {
        $mobile = normalize_mobile((string)($data['mobile'] ?? ''));
        if ($mobile === null) {
            throw new RuntimeException('شماره موبایل معتبر نیست.');
        }
        $username = trim((string)($data['username'] ?? ''));
        if ($username !== '' && preg_match('/^[A-Za-z0-9_\.\-]{3,80}$/', $username) !== 1) {
            throw new RuntimeException('نام کاربری معتبر نیست.');
        }
        $password = (string)($data['password'] ?? '');
        if (strlen($password) < 10 || preg_match('/[A-Za-z]/', $password) !== 1 || preg_match('/\d/', $password) !== 1) {
            throw new RuntimeException('رمز عبور باید حداقل ۱۰ نویسه و شامل حرف و عدد باشد.');
        }
        foreach ([['mobile', $mobile], ['username', $username !== '' ? $username : null]] as [$col, $val]) {
            if ($val === null) {
                continue;
            }
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE {$col} = ? AND deleted_at IS NULL");
            $stmt->execute([$val]);
            if ((int)$stmt->fetchColumn() > 0) {
                throw new RuntimeException('این ' . ($col === 'mobile' ? 'شماره موبایل' : 'نام کاربری') . ' قبلاً ثبت شده است.');
            }
        }
        $now = date('Y-m-d H:i:s');
        $stmt = $pdo->prepare('INSERT INTO users (full_name, mobile, username, email, password, is_active, must_change_password, created_at, updated_at) VALUES (?, ?, ?, ?, ?, 1, 0, ?, ?)');
        $stmt->execute([
            trim((string)$data['full_name']), $mobile, $username !== '' ? $username : null,
            trim((string)($data['email'] ?? '')) ?: null,
            password_hash($password, PASSWORD_DEFAULT), $now, $now,
        ]);
        $userId = (int)$pdo->lastInsertId();
        $roleStmt = $pdo->prepare("SELECT id FROM roles WHERE slug = 'admin'");
        $roleStmt->execute();
        $roleId = $roleStmt->fetchColumn();
        if ($roleId === false) {
            throw new RuntimeException('نقش admin یافت نشد؛ ابتدا Seed اجرا شود.');
        }
        $u = $pdo->prepare('INSERT INTO user_role (user_id, role_id, assigned_at) VALUES (?, ?, ?)');
        $u->execute([$userId, (int)$roleId, $now]);
        return ['id' => $userId, 'full_name' => trim((string)$data['full_name']), 'mobile' => $mobile, 'username' => $username];
    }

    public function finish(string $corePath, string $version): void
    {
        $dir = $corePath . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        file_put_contents($dir . DIRECTORY_SEPARATOR . 'installed.lock', (string)json_encode([
            'version' => $version,
            'installed_at' => gmdate('c'),
        ], JSON_UNESCAPED_SLASHES));
        @unlink($dir . DIRECTORY_SEPARATOR . 'install.token');
        $stateDir = $dir . DIRECTORY_SEPARATOR . 'installer';
        if (is_file($stateDir . DIRECTORY_SEPARATOR . 'state.json')) {
            @unlink($stateDir . DIRECTORY_SEPARATOR . 'state.json');
        }
    }
}
