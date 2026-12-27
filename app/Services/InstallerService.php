<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\App;
use App\Core\Database;
use App\Core\Migrator;
use App\Core\Settings;
use Database\Seeders\EssentialSeeder;
use RuntimeException;
use Throwable;

/**
 * Web installer backend: environment checks, .env writer, migrations, admin creation.
 */
final class InstallerService
{
    public function __construct(private App $app)
    {
    }

    /** @return array<int,array{label:string,ok:bool,required:bool,hint:string}> */
    public function requirements(): array
    {
        $checks = [];
        $checks[] = $this->check(
            'نسخه PHP (حداقل ۸.۲)',
            version_compare(PHP_VERSION, '8.2.0', '>='),
            true,
            'نسخه فعلی: ' . PHP_VERSION
        );
        $checks[] = $this->check('افزونه PDO', extension_loaded('pdo'), true, 'برای اتصال به MySQL الزامی است.');
        $checks[] = $this->check('درایور pdo_mysql', extension_loaded('pdo_mysql'), true, 'در cPanel از بخش Select PHP Version فعال کنید.');
        $checks[] = $this->check('افزونه mbstring', extension_loaded('mbstring'), true, 'برای پردازش صحیح متن فارسی الزامی است.');
        $checks[] = $this->check('افزونه openssl', extension_loaded('openssl'), true, 'برای رمزنگاری و هش امن.');
        $checks[] = $this->check('افزونه json', extension_loaded('json'), true, 'برای ذخیره‌سازی داده‌ها.');
        $checks[] = $this->check('افزونه zip (اختیاری)', extension_loaded('zip'), false, 'برای پشتیبان‌گیری آسان‌تر مفید است.');
        $checks[] = $this->check(
            'قابل نوشتن بودن storage/app',
            is_writable($this->app->path('storage/app')),
            true,
            'دسترسی پوشه را روی 0755 تنظیم کنید.'
        );
        $checks[] = $this->check(
            'قابل نوشتن بودن storage/logs',
            is_writable($this->app->path('storage/logs')),
            true,
            'دسترسی پوشه را روی 0755 تنظیم کنید.'
        );
        $checks[] = $this->check(
            'قابل نوشتن بودن پوشه ریشه (برای .env)',
            is_writable($this->app->root),
            true,
            'پوشه petyar_core باید قابل نوشتن باشد.'
        );

        return $checks;
    }

    public function requirementsPassed(): bool
    {
        foreach ($this->requirements() as $check) {
            if ($check['required'] && !$check['ok']) {
                return false;
            }
        }

        return true;
    }

    public function tokenPath(): string
    {
        return $this->app->path('storage/app/install.token');
    }

    public function ensureToken(): string
    {
        $path = $this->tokenPath();

        if (is_file($path)) {
            $token = trim((string) file_get_contents($path));
            if ($token !== '') {
                return $token;
            }
        }

        $token = bin2hex(random_bytes(16));
        @mkdir(dirname($path), 0750, true);
        @file_put_contents($path, $token, LOCK_EX);
        @chmod($path, 0600);

        return $token;
    }

    public function verifyToken(string $token): bool
    {
        $expected = trim((string) @file_get_contents($this->tokenPath()));

        return $expected !== '' && hash_equals($expected, trim($token));
    }

    public function testConnection(array $config): ?string
    {
        try {
            $db = Database::connect($config);
            $db->scalar('SELECT 1');

            return null;
        } catch (Throwable $e) {
            return $e->getMessage();
        }
    }

    /**
     * @param array{host:string,port:string,database:string,username:string,password:string} $db
     */
    public function writeEnvironment(array $db, string $appUrl, bool $secure = false): void
    {
        $path = $this->app->path('.env');
        $existing = is_file($path) ? (string) file_get_contents($path) : '';
        $appKey = '';

        if (preg_match('/^APP_KEY=(.*)$/m', $existing, $m) === 1) {
            $appKey = trim($m[1]);
        }

        if ($appKey === '' || strlen($appKey) < 20) {
            $appKey = 'base64:' . base64_encode(random_bytes(32));
        }

        $lines = [
            'APP_NAME="پتیار"',
            'APP_ENV=production',
            'APP_DEBUG=false',
            'APP_URL=' . $this->quote($appUrl),
            'APP_KEY=' . $appKey,
            'APP_TIMEZONE=Asia/Tehran',
            '',
            'DB_CONNECTION=mysql',
            'DB_HOST=' . $this->quote($db['host']),
            'DB_PORT=' . $this->quote($db['port']),
            'DB_DATABASE=' . $this->quote($db['database']),
            'DB_USERNAME=' . $this->quote($db['username']),
            'DB_PASSWORD=' . $this->quote($db['password']),
            '',
            'SESSION_COOKIE=petyar_session',
            'SESSION_LIFETIME=120',
            'SESSION_SECURE=' . ($secure ? 'true' : 'false'),
            'SECURITY_HASH_COST=12',
            '',
            'PET_APP_VERSION=' . $this->app->version(),
            '',
        ];

        if (@file_put_contents($path, implode("\n", $lines), LOCK_EX) === false) {
            throw new RuntimeException('نوشتن فایل .env ممکن نشد. دسترسی پوشه petyar_core را بررسی کنید.');
        }

        @chmod($path, 0600);
    }

    /**
     * @param array<string,mixed> $dbConfig
     * @return array<int,string> executed migrations
     */
    public function migrateAndSeed(array $dbConfig): array
    {
        $db = Database::connect($dbConfig);
        $migrator = new Migrator($db, $this->app->path('database/migrations'));
        $executed = $migrator->migrate();
        EssentialSeeder::run($db);

        return $executed;
    }

    /** @return array<int,string> */
    public function appliedMigrations(?array $dbConfig = null): array
    {
        $dbConfig ??= $this->app->databaseConfig();
        $db = Database::connect($dbConfig);

        return (new Migrator($db, $this->app->path('database/migrations')))->applied();
    }

    /**
     * @param array{full_name:string,mobile:string,password:string} $data
     */
    public function createAdmin(array $data): int
    {
        $db = $this->app->db();

        $existingAdmins = (int) $db->scalar(
            "SELECT COUNT(*) FROM user_role ur INNER JOIN roles r ON r.id = ur.role_id WHERE r.slug = 'admin'"
        );

        if ($existingAdmins > 0) {
            throw new RuntimeException('حساب مدیر قبلاً ایجاد شده است.');
        }

        $mobile = \App\Core\Auth::normalizeMobile($data['mobile'] ?? '');
        if ($mobile === null) {
            throw new RuntimeException('شماره موبایل مدیر معتبر نیست.');
        }

        if (mb_strlen((string) ($data['password'] ?? '')) < 8) {
            throw new RuntimeException('رمز عبور مدیر باید حداقل ۸ کاراکتر باشد.');
        }

        $now = gmdate('Y-m-d H:i:s');
        $userId = $db->insert('users', [
            'full_name' => (string) $data['full_name'],
            'mobile' => $mobile,
            'username' => $mobile,
            'password' => $this->app->auth()->hashPassword((string) $data['password']),
            'is_active' => 1,
            'must_change_password' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $roleId = (int) $db->scalar("SELECT id FROM roles WHERE slug = 'admin'");
        $db->insert('user_role', ['user_id' => $userId, 'role_id' => $roleId, 'assigned_at' => $now]);

        return $userId;
    }

    /** @param array<string,mixed> $values */
    public function saveSettings(array $values): void
    {
        $settings = new Settings($this->app->db(), (array) $this->app->config('settings.defaults', []));

        foreach ($values as $key => $value) {
            $settings->set((string) $key, $value, 'general');
        }

        $settings->set('installer_completed_at', gmdate('Y-m-d H:i:s'), 'system');
    }

    public function finish(): void
    {
        $lock = [
            'installed_at' => gmdate('Y-m-d H:i:s'),
            'version' => $this->app->version(),
        ];

        if (@file_put_contents(
            $this->app->path('storage/app/installed.lock'),
            (string) json_encode($lock, JSON_UNESCAPED_UNICODE),
            LOCK_EX
        ) === false) {
            throw new RuntimeException('نوشتن فایل قفل نصب ممکن نشد.');
        }

        @chmod($this->app->path('storage/app/installed.lock'), 0640);

        if (is_file($this->tokenPath())) {
            @unlink($this->tokenPath());
        }
    }

    public function logInstallError(Throwable $error): void
    {
        $this->app->logger()->error($error, ['stage' => 'installer']);
    }

    public function isInstalled(): bool
    {
        return is_file($this->app->path('storage/app/installed.lock'));
    }

    private function check(string $label, bool $ok, bool $required, string $hint): array
    {
        return ['label' => $label, 'ok' => $ok, 'required' => $required, 'hint' => $hint];
    }

    private function quote(string $value): string
    {
        if ($value === '' || preg_match('/[\s#"\'\\\\]/', $value) === 1) {
            return '"' . addcslashes($value, "\\\"\n\r") . '"';
        }

        return $value;
    }
}
