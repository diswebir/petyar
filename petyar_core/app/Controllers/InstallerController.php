<?php
namespace App\Controllers;

use App\Services\InstallerService;
use App\Models\SettingModel;

class InstallerController
{
    private function &wizard(): array
    {
        if (!isset($_SESSION['wizard']) || !is_array($_SESSION['wizard'])) {
            $_SESSION['wizard'] = ['token_ok' => false, 'db' => null, 'migrated' => false, 'admin_created' => false, 'verified' => false];
        }
        return $_SESSION['wizard'];
    }

    private function requireToken(): void
    {
        $w = &$this->wizard();
        if (empty($w['token_ok'])) {
            if ($this->currentStep() !== 1) {
                flash_set('error', 'ابتدا توکن نصب را وارد کنید.');
                redirect('/install');
            }
        }
    }

    private function currentStep(): int
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '';
        return str_contains($path, 'install') && !str_contains($path, 'install/') ? 1 : 2;
    }

    private function requireDb(): array
    {
        $w = &$this->wizard();
        $this->requireToken();
        if (empty($w['db'])) {
            flash_set('error', 'ابتدا تنظیمات دیتابیس را کامل کنید.');
            redirect('/install/database');
        }
        return $w['db'];
    }

    private function wizardPdo(array $dbCfg): \PDO
    {
        return InstallerService::testConnection($dbCfg);
    }

    private function failOld(string $msg, string $path, array $exclude = []): void
    {
        flash_set('error', $msg);
        $old = $_POST;
        unset($old['_token'], $old['password'], $old['password_confirmation'], $old['db_pass']);
        foreach ($exclude as $k) unset($old[$k]);
        $_SESSION['_old'] = $old;
        redirect($path);
    }

    public function step1(): void
    {
        $token = InstallerService::ensureInstallToken();
        $coreName = basename(PETYAR_CORE);
        view('installer/wizard', [
            'title' => 'نصب پتیار — خوشامد',
            'step' => 1,
            'tokenPathDisplay' => $coreName . '/storage/app/install.token',
        ], 'installer');
    }

    public function verifyToken(): void
    {
        $w = &$this->wizard();
        $attempts = (int)($_SESSION['_install_token_attempts'] ?? 0);
        if ($attempts >= 5) {
            fail_with('تعداد تلاش برای توکن نصب بیش از حد مجاز است. چند دقیقه دیگر تلاش کنید.', '/install');
        }
        $stored = trim((string)file_get_contents(InstallerService::installTokenPath()));
        $sent = strtoupper(trim(post('install_token')));
        if ($sent !== '' && hash_equals($stored, $sent)) {
            $w['token_ok'] = true;
            unset($_SESSION['_install_token_attempts']);
            flash_set('success', 'توکن تأیید شد.');
            redirect('/install/environment');
        }
        $_SESSION['_install_token_attempts'] = $attempts + 1;
        fail_with('توکن نصب نادرست است. مقدار فایل install.token را دقیقاً کپی کنید.', '/install');
    }

    public function step2(): void
    {
        $this->requireToken();
        view('installer/wizard', [
            'title' => 'نصب پتیار — بررسی محیط',
            'step' => 2,
            'checks' => InstallerService::environmentChecks(),
        ], 'installer');
    }

    public function step3(): void
    {
        $this->requireToken();
        $w = &$this->wizard();
        view('installer/wizard', [
            'title' => 'نصب پتیار — دیتابیس',
            'step' => 3,
            'db' => $w['db'],
        ], 'installer');
    }

    public function saveDatabase(): void
    {
        $this->requireToken();
        $cfg = InstallerService::normalizeDbConfig($_POST);
        if ($cfg['driver'] === 'mysql' && ($cfg['dbname'] === '' || $cfg['username'] === '')) {
            $this->failOld('نام دیتابیس و کاربر دیتابیس را در cPanel ساخته و وارد کنید.', '/install/database');
        }
        try {
            InstallerService::testConnection($cfg);
        } catch (\Throwable $e) {
            $this->failOld($e->getMessage(), '/install/database');
        }
        $w = &$this->wizard();
        $w['db'] = $cfg;
        $w['migrated'] = false;
        $w['admin_created'] = false;
        flash_set('success', 'اتصال به دیتابیس موفق بود.');
        redirect('/install/migrate');
    }

    public function step4(): void
    {
        $cfg = $this->requireDb();
        $count = 0;
        try { $count = InstallerService::existingTableCount($this->wizardPdo($cfg)); } catch (\Throwable $e) {}
        view('installer/wizard', [
            'title' => 'نصب پتیار — ایجاد جداول',
            'step' => 4,
            'existingTables' => $count,
            'dbSummary' => $cfg,
        ], 'installer');
    }

    public function doMigrate(): void
    {
        $cfg = $this->requireDb();
        try {
            $pdo = $this->wizardPdo($cfg);
            $count = InstallerService::existingTableCount($pdo);
            $force = post('force') === '1';
            if ($count > 0 && !$force) {
                fail_with('این دیتابیس از قبل جدول دارد. برای نصب تازه گزینه پاک‌سازی را تیک بزنید؛ در غیر این صورت نصب متوقف شد.', '/install/migrate');
            }
            InstallerService::runSchema($pdo, $force);
            InstallerService::seedBase($pdo);
        } catch (\Throwable $e) {
            fail_with('خطا در ایجاد جداول: ' . $e->getMessage(), '/install/migrate');
        }
        $w = &$this->wizard();
        $w['migrated'] = true;
        flash_set('success', 'جداول و داده‌های پایه ایجاد شدند.');
        redirect('/install/admin');
    }

    public function step5(): void
    {
        $this->requireToken();
        $w = &$this->wizard();
        if (empty($w['migrated'])) redirect('/install/migrate');
        view('installer/wizard', ['title' => 'نصب پتیار — حساب مدیر', 'step' => 5], 'installer');
    }

    public function saveAdmin(): void
    {
        $cfg = $this->requireDb();
        $fullName = post('full_name');
        $mobile = normalize_digits(post('mobile'));
        $username = trim(post('username'));
        $email = trim(post('email'));
        $password = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['password_confirmation'] ?? '');

        if ($fullName === '' || $mobile === '') $this->failOld('نام و موبایل مدیر الزامی است.', '/install/admin');
        if (!preg_match('/^(\+98|0)?9\d{9}$/', $mobile)) $this->failOld('شماره موبایل معتبر نیست.', '/install/admin');
        if (strlen($password) < 10 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', normalize_digits($password))) {
            $this->failOld('رمز عبور باید حداقل ۱۰ کاراکتر و شامل حرف و عدد باشد.', '/install/admin');
        }
        if ($password !== $confirm) $this->failOld('تکرار رمز عبور مطابقت ندارد.', '/install/admin');
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $this->failOld('ایمیل معتبر نیست.', '/install/admin');

        try {
            $pdo = $this->wizardPdo($cfg);
            $chk = $pdo->prepare("SELECT COUNT(*) c FROM users WHERE mobile=? OR (username<>'' AND username IS NOT NULL AND username=?)");
            $chk->execute([$mobile, $username]);
            if ((int)$chk->fetch()['c'] > 0) $this->failOld('این موبایل یا نام کاربری قبلاً ثبت شده است.', '/install/admin');
            InstallerService::createAdmin($pdo, ['full_name' => $fullName, 'mobile' => $mobile, 'username' => $username, 'email' => $email, 'password' => $password]);
        } catch (\Throwable $e) {
            $this->failOld('خطا در ساخت حساب مدیر: ' . $e->getMessage(), '/install/admin');
        }
        $w = &$this->wizard();
        $w['admin_created'] = true;
        flash_set('success', 'حساب مدیر ساخته شد.');
        redirect('/install/settings');
    }

    public function step6(): void
    {
        $this->requireToken();
        $w = &$this->wizard();
        if (empty($w['admin_created'])) redirect('/install/admin');
        $current = [];
        try {
            $pdo = $this->wizardPdo($w['db']);
            $current = (new SettingModel($pdo))->all();
        } catch (\Throwable $e) {}
        view('installer/wizard', [
            'title' => 'نصب پتیار — تنظیمات کلینیک',
            'step' => 6,
            'current' => $current,
        ], 'installer');
    }

    public function saveSettings(): void
    {
        $cfg = $this->requireDb();
        $clinicName = post('clinic_name');
        $brand = post('brand_name');
        if ($clinicName === '' || $brand === '') $this->failOld('نام کلینیک و نام برند را وارد کنید.', '/install/settings');
        $tz = post('timezone', 'Asia/Tehran');
        $allowedTz = ['Asia/Tehran', 'UTC'];
        if (!in_array($tz, $allowedTz, true)) $tz = 'Asia/Tehran';
        $color = post('primary_color', '#0f766e');
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $color)) $color = '#0f766e';
        $maxUnvisited = (int)post('max_unvisited_pets', '3');
        if ($maxUnvisited < 0 || $maxUnvisited > 20) $maxUnvisited = 3;
        $open = post('clinic_open_time', '09:00');
        $close = post('clinic_close_time', '21:00');
        if (!preg_match('/^\d{2}:\d{2}$/', $open)) $open = '09:00';
        if (!preg_match('/^\d{2}:\d{2}$/', $close)) $close = '21:00';

        try {
            $pdo = $this->wizardPdo($cfg);
            (new SettingModel($pdo))->setMany([
                'clinic_name' => $clinicName, 'brand_name' => $brand,
                'clinic_phone' => post('clinic_phone'), 'clinic_address' => post('clinic_address'),
                'timezone' => $tz, 'primary_color' => $color,
                'max_unvisited_pets' => (string)$maxUnvisited,
                'clinic_open_time' => $open, 'clinic_close_time' => $close,
            ]);
        } catch (\Throwable $e) {
            $this->failOld('خطا در ذخیره تنظیمات: ' . $e->getMessage(), '/install/settings');
        }
        $w = &$this->wizard();
        $w['settings_done'] = true;
        $w['timezone'] = $tz;
        flash_set('success', 'تنظیمات کلینیک ذخیره شد.');
        redirect('/install/verify');
    }

    public function step7(): void
    {
        $this->requireToken();
        $w = &$this->wizard();
        if (empty($w['settings_done']) && empty($w['admin_created'])) redirect('/install/settings');
        view('installer/wizard', ['title' => 'نصب پتیار — بررسی نهایی', 'step' => 7, 'checks' => $w['verify_checks'] ?? null], 'installer');
    }

    public function doVerify(): void
    {
        $cfg = $this->requireDb();
        $w = &$this->wizard();
        $existing = \Config::load();
        $final = [
            'debug' => false,
            'timezone' => $w['timezone'] ?? 'Asia/Tehran',
            'app_key' => ($existing['app_key'] ?? '') !== '' ? $existing['app_key'] : bin2hex(random_bytes(32)),
            'db' => $cfg,
        ];
        try {
            if (!\Config::save($final)) throw new \RuntimeException('نوشتن فایل تنظیمات (config/config.php) ممکن نشد. مجوز پوشه config را بررسی کنید.');
            $pdo = \Database::connect($final['db']);
            $checks = InstallerService::verify($pdo);
            $w['verify_checks'] = $checks;
            foreach ($checks as $c) {
                if (!$c['ok']) {
                    fail_with('بررسی نهایی کامل سبز نیست: ' . $c['label'] . ' — ' . $c['detail'], '/install/verify');
                }
            }
        } catch (\Throwable $e) {
            fail_with($e->getMessage(), '/install/verify');
        }
        $w['verified'] = true;
        flash_set('success', 'همه بررسی‌ها موفق بود.');
        redirect('/install/finish');
    }

    public function step8(): void
    {
        $this->requireToken();
        $w = &$this->wizard();
        if (empty($w['verified'])) redirect('/install/verify');
        $coreName = basename(PETYAR_CORE);
        view('installer/wizard', [
            'title' => 'نصب پتیار — پایان',
            'step' => 8,
            'coreName' => $coreName,
        ], 'installer');
    }

    public function doFinish(): void
    {
        $w = &$this->wizard();
        if (empty($w['verified'])) redirect('/install/verify');
        $lockFile = PETYAR_CORE . '/storage/app/installed.lock';
        $content = json_encode(['installed_at' => gmdate('c'), 'version' => \Config::version()], JSON_UNESCAPED_SLASHES) . "\n";
        if (file_put_contents($lockFile, $content) === false) {
            fail_with('ساخت فایل قفل نصب ممکن نشد. مجوز پوشه storage/app را بررسی کنید.', '/install/finish');
        }
        @unlink(InstallerService::installTokenPath());
        unset($_SESSION['wizard'], $_SESSION['_install_token_attempts']);
        flash_set('success', 'نصب پتیار با موفقیت کامل شد. با حساب مدیر وارد شوید.');
        redirect('/login');
    }
}
