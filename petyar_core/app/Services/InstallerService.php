<?php
namespace App\Services;

class InstallerService
{
    public const TABLES = [
        'notification_logs',
        'schedule_exceptions','doctor_schedules',
        'backup_runs','audit_logs','medical_documents','medical_visits','appointment_status_history',
        'appointments','pets','pet_breeds','pet_types','service_types','settings','login_attempts',
        'doctor_profiles','users','role_permissions','permissions','roles',
    ];

    public const PERMISSIONS = [
        'dashboard.view' => 'مشاهده داشبورد',
        'customers.view' => 'مشاهده مشتریان',
        'customers.create' => 'ایجاد مشتری',
        'customers.edit' => 'ویرایش مشتری',
        'doctors.view' => 'مشاهده پزشکان',
        'doctors.create' => 'ایجاد پزشک',
        'doctors.edit' => 'ویرایش پزشک',
        'pets.view' => 'مشاهده حیوانات',
        'pets.create' => 'ایجاد حیوان',
        'pets.edit' => 'ویرایش حیوان',
        'appointments.view' => 'مشاهده نوبت‌ها',
        'appointments.create' => 'ایجاد نوبت',
        'appointments.edit_status' => 'تغییر وضعیت نوبت',
        'medical.view' => 'مشاهده پرونده پزشکی',
        'medical.create' => 'ثبت ویزیت پزشکی',
        'settings.edit' => 'ویرایش تنظیمات',
        'audit.view' => 'مشاهده لاگ ممیزی',
        'notifications.view' => 'مشاهده لاگ اعلان‌ها',
        'backup.create' => 'ایجاد نسخه پشتیبان',
        'backup.download' => 'دانلود نسخه پشتیبان',
        'schedule.view' => 'مشاهده برنامه کاری',
        'schedule.edit' => 'ویرایش برنامه کاری و مرخصی',
    ];

    public const ROLE_PERMISSIONS = [
        'admin' => '*',
        'doctor' => ['dashboard.view','pets.view','appointments.view','appointments.create','appointments.edit_status','medical.view','medical.create','schedule.view','schedule.edit'],
        'customer' => ['dashboard.view','pets.view','pets.create','pets.edit','appointments.view','appointments.create','medical.view'],
    ];

    public static function environmentChecks(): array
    {
        $checks = [];
        $add = function (string $label, bool $ok, bool $required, string $detail) use (&$checks) {
            $checks[] = ['label' => $label, 'ok' => $ok, 'required' => $required, 'detail' => $detail];
        };
        $add('نسخه PHP', version_compare(PHP_VERSION, '8.2.0', '>='), true, PHP_VERSION . ' (حداقل 8.2)');
        foreach (['pdo' => 'PDO', 'mbstring' => 'mbstring', 'openssl' => 'OpenSSL', 'json' => 'JSON'] as $ext => $label) {
            $add("افزونه $label", extension_loaded($ext), true, extension_loaded($ext) ? 'فعال است' : 'غیرفعال است — در cPanel از Select PHP Version فعال کنید');
        }
        $add('افزونه PDO MySQL', extension_loaded('pdo_mysql'), false, extension_loaded('pdo_mysql') ? 'فعال است (برای MySQL در cPanel لازم است)' : 'غیرفعال — فقط برای MySQL لازم است؛ در cPanel فعال کنید');
        $add('افزونه PDO SQLite', extension_loaded('pdo_sqlite'), false, extension_loaded('pdo_sqlite') ? 'فعال است (برای حالت SQLite/دمو)' : 'غیرفعال — فقط برای SQLite لازم است');
        $add('افزونه Zip', extension_loaded('zip'), false, extension_loaded('zip') ? 'فعال است' : 'اختیاری؛ برای بکاپ‌های آینده پیشنهاد می‌شود');
        $add('افزونه Fileinfo', extension_loaded('fileinfo'), false, extension_loaded('fileinfo') ? 'فعال است' : 'اختیاری؛ بررسی نوع فایل آپلود');

        $dirs = [
            'config/' => PETYAR_CORE . '/config',
            'storage/app/' => PETYAR_CORE . '/storage/app',
            'storage/logs/' => PETYAR_CORE . '/storage/logs',
            'storage/private/' => PETYAR_CORE . '/storage/private',
            'storage/backups/' => PETYAR_CORE . '/storage/backups',
        ];
        foreach ($dirs as $label => $path) {
            $exists = is_dir($path);
            $writable = $exists && is_writable($path);
            $add("پوشه قابل‌نوشتن: $label", $writable, true, $writable ? 'قابل نوشتن است' : ($exists ? 'قابل نوشتن نیست — مجوز 0755 بدهید' : 'وجود ندارد'));
        }
        return $checks;
    }

    public static function ensureInstallToken(): string
    {
        $file = PETYAR_CORE . '/storage/app/install.token';
        $dir = dirname($file);
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        if (is_file($file)) {
            $t = trim((string)file_get_contents($file));
            if ($t !== '') return $t;
        }
        $raw = bin2hex(random_bytes(12));
        $token = implode('-', str_split(strtoupper($raw), 6));
        file_put_contents($file, $token . "\n");
        @chmod($file, 0600);
        return $token;
    }

    public static function installTokenPath(): string
    {
        return PETYAR_CORE . '/storage/app/install.token';
    }

    public static function testConnection(array $dbCfg): \PDO
    {
        if (($dbCfg['driver'] ?? 'mysql') === 'sqlite') {
            $path = (string)($dbCfg['path'] ?? '');
            if ($path === '') throw new \RuntimeException('مسیر فایل SQLite مشخص نشده است.');
            $dir = dirname($path);
            if (!is_dir($dir)) {
                if (!mkdir($dir, 0755, true)) throw new \RuntimeException('پوشه دیتابیس قابل ساخت نیست: ' . $dir);
            }
            if (!is_writable($dir)) throw new \RuntimeException('پوشه دیتابیس قابل‌نوشتن نیست: ' . $dir);
        }
        try {
            $pdo = \Database::connect($dbCfg);
        } catch (\Throwable $e) {
            throw new \RuntimeException('اتصال به دیتابیس برقرار نشد. نام دیتابیس، کاربر، رمز و HOST را بررسی کنید. (جزئیات در لاگ سرور ثبت شد)');
        }
        if (\Database::isMysql($pdo)) {
            $v = $pdo->query("SELECT VERSION() v")->fetch()['v'] ?? '';
            // InnoDB availability check
            $eng = $pdo->query("SHOW ENGINES")->fetchAll();
            $hasInno = false;
            foreach ($eng as $row) { if (($row['Engine'] ?? '') === 'InnoDB') $hasInno = true; }
            if (!$hasInno) throw new \RuntimeException('موتور InnoDB روی این MySQL فعال نیست.');
            if ($v !== '' && version_compare($v, '5.7.0', '<') && stripos($v, 'maria') === false && version_compare($v, '10.6.0', '<')) {
                // MariaDB version strings differ; only hard-fail clearly old MySQL.
                if (stripos($v, 'maria') === false) {
                    throw new \RuntimeException('نسخه MySQL پایین‌تر از حد مطلوب (8.0+) است: ' . $v);
                }
            }
        }
        return $pdo;
    }

    public static function existingTableCount(\PDO $pdo): int
    {
        if (\Database::isMysql($pdo)) {
            $db = $pdo->query("SELECT DATABASE() d")->fetch()['d'] ?? '';
            $s = $pdo->prepare("SELECT COUNT(*) c FROM information_schema.TABLES WHERE TABLE_SCHEMA=?");
            $s->execute([$db]);
            return (int)$s->fetch()['c'];
        }
        return (int)$pdo->query("SELECT COUNT(*) c FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetch()['c'];
    }

    public static function presentTables(\PDO $pdo): array
    {
        if (\Database::isMysql($pdo)) {
            $db = $pdo->query("SELECT DATABASE() d")->fetch()['d'] ?? '';
            $s = $pdo->prepare("SELECT TABLE_NAME t FROM information_schema.TABLES WHERE TABLE_SCHEMA=?");
            $s->execute([$db]);
            $rows = $s->fetchAll();
        } else {
            $rows = $pdo->query("SELECT name t FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetchAll();
        }
        return array_column($rows, 't');
    }

    public static function runSchema(\PDO $pdo, bool $force = false): void
    {
        $isMysql = \Database::isMysql($pdo);
        if ($force) {
            if ($isMysql) $pdo->exec("SET FOREIGN_KEY_CHECKS=0");
            else $pdo->exec("PRAGMA foreign_keys = OFF");
            foreach (self::TABLES as $t) {
                $pdo->exec("DROP TABLE IF EXISTS `$t`");
            }
            if ($isMysql) $pdo->exec("SET FOREIGN_KEY_CHECKS=1");
            else $pdo->exec("PRAGMA foreign_keys = ON");
        }
        $file = PETYAR_CORE . '/database/' . ($isMysql ? 'schema.mysql.sql' : 'schema.sqlite.sql');
        $sql = (string)file_get_contents($file);
        foreach (self::splitStatements($sql) as $stmt) {
            $pdo->exec($stmt);
        }
        self::applyAdditiveMigrations($pdo);
    }

    public static function columnExists(\PDO $pdo, string $table, string $column): bool
    {
        if (\Database::isMysql($pdo)) {
            $db = $pdo->query("SELECT DATABASE() d")->fetch()['d'] ?? '';
            $s = $pdo->prepare("SELECT COUNT(*) c FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=? AND TABLE_NAME=? AND COLUMN_NAME=?");
            $s->execute([$db, $table, $column]);
            return (int)$s->fetch()['c'] > 0;
        }
        $rows = $pdo->query("PRAGMA table_info(`$table`)")->fetchAll();
        foreach ($rows as $r) if (($r['name'] ?? '') === $column) return true;
        return false;
    }

    /**
     * Idempotent additive migrations for installs created by older versions.
     * runSchema() CREATE TABLE IF NOT EXISTS already adds new tables; this
     * adds new columns to pre-existing tables (checked one by one).
     */
    public static function applyAdditiveMigrations(\PDO $pdo): void
    {
        $isMysql = \Database::isMysql($pdo);
        $additions = $isMysql ? [
            'appointments' => [
                'recurrence_group_id' => 'VARCHAR(36) NULL',
                'recurrence_index' => 'INT NULL',
                'recurrence_rule' => 'VARCHAR(255) NULL',
            ],
        ] : [
            'appointments' => [
                'recurrence_group_id' => 'VARCHAR(36)',
                'recurrence_index' => 'INTEGER',
                'recurrence_rule' => 'VARCHAR(255)',
            ],
        ];
        foreach ($additions as $table => $cols) {
            foreach ($cols as $col => $type) {
                if (!self::columnExists($pdo, $table, $col)) {
                    $pdo->exec("ALTER TABLE `$table` ADD COLUMN `$col` $type");
                }
            }
        }
        try {
            $pdo->exec($isMysql
                ? "CREATE INDEX idx_appt_recurrence_group ON appointments (recurrence_group_id)"
                : "CREATE INDEX IF NOT EXISTS idx_appt_recurrence_group ON appointments(recurrence_group_id)");
        } catch (\Throwable $e) {
            // Index may already exist (MySQL duplicate) — additive migration stays idempotent.
        }
    }

    private static function splitStatements(string $sql): array
    {
        $parts = explode(";\n", $sql);
        $out = [];
        foreach ($parts as $p) {
            $p = trim($p);
            // Strip leading comment-only chunks safety: keep statement if it has CREATE/SET/PRAGMA/INSERT
            if ($p === '' || $p === '-' || str_starts_with($p, '--')) {
                // May contain comments + statement in same chunk (first chunk).
                // Remove full-line comments and keep remainder if non-empty.
                $lines = [];
                foreach (explode("\n", $p) as $line) {
                    if (!str_starts_with(trim($line), '--')) $lines[] = $line;
                }
                $p = trim(implode("\n", $lines));
                if ($p === '') continue;
            }
            $out[] = $p;
        }
        return $out;
    }

    public static function seedBase(\PDO $pdo, array $settingsOverrides = []): void
    {
        $isMysql = \Database::isMysql($pdo);
        $ignore = $isMysql ? 'INSERT IGNORE' : 'INSERT OR IGNORE';

        $roles = [['admin', 'مدیر کلینیک'], ['doctor', 'پزشک'], ['customer', 'مشتری']];
        foreach ($roles as [$name, $label]) {
            $pdo->prepare("$ignore INTO roles (name,label) VALUES (?,?)")->execute([$name, $label]);
        }
        $permIds = [];
        foreach (self::PERMISSIONS as $name => $label) {
            $pdo->prepare("$ignore INTO permissions (name,label) VALUES (?,?)")->execute([$name, $label]);
            $s = $pdo->prepare("SELECT id FROM permissions WHERE name=?");
            $s->execute([$name]);
            $permIds[$name] = (int)$s->fetch()['id'];
        }
        $roleIds = [];
        foreach (['admin', 'doctor', 'customer'] as $rn) {
            $s = $pdo->prepare("SELECT id FROM roles WHERE name=?");
            $s->execute([$rn]);
            $roleIds[$rn] = (int)$s->fetch()['id'];
        }
        foreach (self::ROLE_PERMISSIONS as $role => $perms) {
            $list = $perms === '*' ? array_keys(self::PERMISSIONS) : $perms;
            foreach ($list as $pn) {
                if (\Database::isMysql($pdo)) {
                    $pdo->prepare("INSERT IGNORE INTO role_permissions (role_id,permission_id) VALUES (?,?)")
                        ->execute([$roleIds[$role], $permIds[$pn]]);
                } else {
                    $pdo->prepare("INSERT OR IGNORE INTO role_permissions (role_id,permission_id) VALUES (?,?)")
                        ->execute([$roleIds[$role], $permIds[$pn]]);
                }
            }
        }

        $defaults = [
            'clinic_name' => 'کلینیک دامپزشکی پتیار',
            'brand_name' => 'پتیار',
            'clinic_phone' => '',
            'clinic_address' => '',
            'timezone' => 'Asia/Tehran',
            'primary_color' => '#0f766e',
            'max_unvisited_pets' => '3',
            'clinic_open_time' => '09:00',
            'clinic_close_time' => '21:00',
            'notify_telegram_enabled' => '0',
            'notify_telegram_bot_token' => '',
            'notify_telegram_chat_ids' => '',
            'notify_bale_enabled' => '0',
            'notify_bale_bot_token' => '',
            'notify_bale_chat_ids' => '',
            'notify_events' => 'created,confirmed,cancelled,completed',
            'schema_version' => \Config::version(),
        ];
        $stmt = $isMysql
            ? $pdo->prepare("INSERT IGNORE INTO settings (`key`,`value`) VALUES (?,?)")
            : $pdo->prepare("INSERT OR IGNORE INTO settings (`key`,`value`) VALUES (?,?)");
        foreach ($defaults as $k => $v) $stmt->execute([$k, $v]);

        $types = ['سگ', 'گربه', 'پرنده', 'خرگوش', 'همستر', 'ماهی', 'خزنده', 'سایر'];
        $typeIds = [];
        foreach ($types as $tn) {
            $pdo->prepare("$ignore INTO pet_types (name,is_active) VALUES (?,1)")->execute([$tn]);
            $s = $pdo->prepare("SELECT id FROM pet_types WHERE name=?");
            $s->execute([$tn]);
            $typeIds[$tn] = (int)$s->fetch()['id'];
        }
        $breeds = [
            'سگ' => ['ژرمن شپرد', 'لابرادور رتریور', 'گلدن رتریور', 'پودل', 'بولداگ فرانسوی', 'شیتزو', 'دوبرمن', 'مخلوط'],
            'گربه' => ['پرشین', 'اسکاتیش فولد', 'بریتیش شورت‌هیر', 'سیامی', 'مین‌کون', 'راگدال', 'مخلوط'],
            'پرنده' => ['طوطی برزیلی', 'عروس هلندی', 'قناری', 'مرغ عشق', 'کاسکو'],
            'خرگوش' => ['هلندی', 'لوپ', 'انگوره'],
        ];
        foreach ($breeds as $tn => $list) {
            foreach ($list as $bn) {
                $pdo->prepare("$ignore INTO pet_breeds (pet_type_id,name,is_active) VALUES (?,?,1)")
                    ->execute([$typeIds[$tn], $bn]);
            }
        }
        $services = [
            ['معاینه عمومی', 30], ['واکسیناسیون', 15], ['چکاپ و معاینه کامل', 45],
            ['مشاوره تغذیه', 30], ['معاینه چشم', 30], ['جرم‌گیری دندان', 45],
            ['معاینه پوست و مو', 30], ['سایر', 30],
        ];
        $order = 1;
        foreach ($services as [$sn, $dur]) {
            $pdo->prepare("$ignore INTO service_types (name,duration_minutes,is_active,sort_order) VALUES (?,?,1,?)")
                ->execute([$sn, $dur, $order++]);
        }

        if ($settingsOverrides) {
            (new \App\Models\SettingModel($pdo))->setMany($settingsOverrides);
        }
    }

    public static function createAdmin(\PDO $pdo, array $f): int
    {
        $s = $pdo->prepare("SELECT id FROM roles WHERE name='admin'");
        $s->execute();
        $roleId = (int)$s->fetch()['id'];
        $stmt = $pdo->prepare(
            "INSERT INTO users (role_id, full_name, mobile, username, email, password_hash, status) VALUES (?,?,?, ?, ?, ?, 'active')"
        );
        $stmt->execute([$roleId, $f['full_name'], $f['mobile'] ?: null, $f['username'] ?: null, $f['email'] ?: null,
            password_hash($f['password'], PASSWORD_DEFAULT)]);
        return (int)$pdo->lastInsertId();
    }

    public static function verify(\PDO $pdo): array
    {
        $checks = [];
        $present = self::presentTables($pdo);
        $missing = array_values(array_diff(self::TABLES, $present));
        $checks[] = ['label' => 'جداول دیتابیس (' . count(self::TABLES) . ' جدول)', 'ok' => count($missing) === 0,
            'detail' => count($missing) === 0 ? 'همه جداول موجودند' : 'جداول غایب: ' . implode('، ', $missing)];
        $admins = (int)$pdo->query("SELECT COUNT(*) c FROM users u JOIN roles r ON r.id=u.role_id WHERE r.name='admin' AND u.status='active'")->fetch()['c'];
        $checks[] = ['label' => 'حساب مدیر فعال', 'ok' => $admins >= 1, 'detail' => $admins >= 1 ? ($admins . ' مدیر فعال') : 'مدیر فعالی ثبت نشده است'];
        $roles = (int)$pdo->query("SELECT COUNT(*) c FROM roles")->fetch()['c'];
        $checks[] = ['label' => 'نقش‌های کاربری', 'ok' => $roles >= 3, 'detail' => $roles . ' نقش ثبت شده است'];
        foreach (['storage/app', 'storage/logs', 'storage/private', 'storage/backups', 'config'] as $d) {
            $path = PETYAR_CORE . '/' . $d;
            $checks[] = ['label' => "قابل‌نوشتن بودن $d/", 'ok' => is_writable($path), 'detail' => is_writable($path) ? 'OK' : 'مجوز نوشتن ندارد'];
        }
        return $checks;
    }

    /** Subset check compatible with the planned 8-step installer docs (WEB_INSTALLER.md). */
    public static function normalizeDbConfig(array $post): array
    {
        $driver = ($post['driver'] ?? 'mysql') === 'sqlite' ? 'sqlite' : 'mysql';
        if ($driver === 'sqlite') {
            $path = trim((string)($post['sqlite_path'] ?? ''));
            if ($path === '') $path = PETYAR_CORE . '/storage/database.sqlite';
            return ['driver' => 'sqlite', 'host' => '', 'port' => 0, 'dbname' => '', 'username' => '', 'password' => '', 'path' => $path];
        }
        return [
            'driver' => 'mysql',
            'host' => trim((string)($post['db_host'] ?? '127.0.0.1')) ?: '127.0.0.1',
            'port' => (int)($post['db_port'] ?? 3306) ?: 3306,
            'dbname' => trim((string)($post['db_name'] ?? '')),
            'username' => trim((string)($post['db_user'] ?? '')),
            'password' => (string)($post['db_pass'] ?? ''),
            'path' => '',
        ];
    }
}
