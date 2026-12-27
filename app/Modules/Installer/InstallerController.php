<?php
declare(strict_types=1);

namespace App\Modules\Installer;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Response;
use App\Core\Validator;
use PDO;
use RuntimeException;

/**
 * 8-step web installer (token-protected, state in storage/app/installer/state.json).
 * Only reachable while storage/app/installed.lock is absent.
 */
final class InstallerController extends Controller
{
    public const COOKIE = 'petyar_install';

    private function version(): string
    {
        $v = @file_get_contents($this->ctx->corePath . DIRECTORY_SEPARATOR . 'VERSION');
        $v = $v === false ? '' : trim($v);
        return $v !== '' ? $v : ('0.1.0');
    }

    private function service(): InstallerService
    {
        return new InstallerService();
    }

    private function tokenPath(): string
    {
        return $this->ctx->corePath . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'install.token';
    }

    private function statePath(): string
    {
        return $this->ctx->corePath . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'installer' . DIRECTORY_SEPARATOR . 'state.json';
    }

    private function ensureTokenFile(): string
    {
        $path = $this->tokenPath();
        if (is_file($path)) {
            $token = trim((string)file_get_contents($path));
            if ($token !== '') {
                return $token;
            }
        }
        $token = bin2hex(random_bytes(16));
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        file_put_contents($path, $token . "\n");
        @chmod($path, 0600);
        return $token;
    }

    /** @return array<string,mixed> */
    private function state(): array
    {
        $path = $this->statePath();
        if (!is_file($path)) {
            return ['step' => 1];
        }
        $data = json_decode((string)file_get_contents($path), true);
        return is_array($data) ? $data : ['step' => 1];
    }

    /** @param array<string,mixed> $state */
    private function saveState(array $state): void
    {
        $dir = dirname($this->statePath());
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        file_put_contents($this->statePath(), (string)json_encode($state, JSON_UNESCAPED_UNICODE));
        @chmod($this->statePath(), 0600);
    }

    private function validToken(): bool
    {
        $expected = '';
        if (is_file($this->tokenPath())) {
            $expected = trim((string)file_get_contents($this->tokenPath()));
        }
        $given = $this->ctx->request->cookie(self::COOKIE);
        if ($given === '') {
            $given = (string)($this->ctx->request->body['_install_token'] ?? '');
        }
        return $expected !== '' && $given !== '' && hash_equals($expected, $given);
    }

    /** @param array<string,mixed> $extra */
    private function renderStep(int $step, Response|string $flash = '', array $extra = []): Response
    {
        $data = array_merge([
            'step' => $step,
            'version' => $this->version(),
            'state' => $this->state(),
            'checks' => [],
            'error' => is_string($flash) ? $flash : '',
            'notice' => '',
        ], $extra);
        if ($data['error'] !== '') {
            $data['notice'] = $data['error'];
        }
        $body = \App\Core\View::render('installer/wizard', $data, 'installer');
        $response = Response::html($body);
        if (is_file($this->tokenPath())) {
            $token = trim((string)file_get_contents($this->tokenPath()));
            if ($token !== '') {
                $response->cookie(self::COOKIE, $token, 60 * 60 * 2);
            }
        }
        return $response;
    }

    private function requireStep(int $minStep): ?Response
    {
        if (!$this->validToken()) {
            return $this->renderStep(1, 'برای ادامه نصب، توکن نصب معتبر لازم است.');
        }
        $state = $this->state();
        if ((int)($state['step'] ?? 1) < $minStep) {
            return $this->redirect('/install');
        }
        return null;
    }

    private function pdoFromState(): PDO
    {
        $state = $this->state();
        $db = (array)($state['db'] ?? []);
        return Database::pdoFromConfig($db + ['sqlite_path' => 'storage/app/database.sqlite'], $this->ctx->corePath);
    }

    public function root(array $params): Response
    {
        return $this->redirect('/install');
    }

    // Step 1: welcome + token
    public function welcome(array $params): Response
    {
        $tokenExists = is_file($this->tokenPath());
        $generatedNow = false;
        if (!$tokenExists) {
            $this->ensureTokenFile();
            $generatedNow = true;
        }
        $state = $this->state();
        $step = (int)($state['step'] ?? 1);
        if ($step > 1 && $this->validToken()) {
            return $this->redirect(match ($step) {
                2 => '/install/environment',
                3 => '/install/database',
                4 => '/install/migrate',
                5 => '/install/admin',
                6 => '/install/settings',
                7 => '/install/verify',
                default => '/install',
            });
        }
        return $this->renderStep(1, '', ['tokenGeneratedNow' => $generatedNow]);
    }

    public function submitToken(array $params): Response
    {
        $expected = $this->ensureTokenFile();
        $given = trim($this->str('_install_token', 100) !== '' ? $this->str('_install_token', 100) : $this->str('token', 100));
        if ($given === '' || !hash_equals($expected, $given)) {
            $state = $this->state();
            $attempts = (int)($state['attempts'] ?? 0) + 1;
            $state['attempts'] = $attempts;
            $this->saveState($state);
            return $this->renderStep(1, 'توکن نصب نادرست است. (تلاش ' . $attempts . ') فایل install.token را در پوشه storage/app (خارج از public_html) باز کنید.');
        }
        $state = $this->state();
        $state['step'] = max((int)($state['step'] ?? 1), 2);
        $state['attempts'] = 0;
        $this->saveState($state);
        $response = $this->redirect('/install/environment');
        $response->cookie(self::COOKIE, $expected, 60 * 60 * 2);
        return $response;
    }

    // Step 2: environment
    public function environment(array $params): Response
    {
        if ($blocked = $this->requireStep(2)) {
            return $blocked;
        }
        $checks = $this->service()->environmentChecks($this->ctx->corePath, $this->ctx->publicPath);
        $allRequiredOk = true;
        foreach ($checks as $c) {
            if ($c['required'] && !$c['ok']) {
                $allRequiredOk = false;
            }
        }
        return $this->renderStep(2, '', ['checks' => $checks, 'allRequiredOk' => $allRequiredOk]);
    }

    public function environmentContinue(array $params): Response
    {
        if ($blocked = $this->requireStep(2)) {
            return $blocked;
        }
        $checks = $this->service()->environmentChecks($this->ctx->corePath, $this->ctx->publicPath);
        foreach ($checks as $c) {
            if ($c['required'] && !$c['ok']) {
                return $this->renderStep(2, 'بررسی محیط کامل نیست: «' . $c['label'] . '» (' . ($c['detail'] ?: 'ناموفق') . ').', ['checks' => $checks, 'allRequiredOk' => false]);
            }
        }
        $state = $this->state();
        $state['step'] = max((int)$state['step'], 3);
        $this->saveState($state);
        return $this->redirect('/install/database');
    }

    // Step 3: database
    public function databaseForm(array $params): Response
    {
        if ($blocked = $this->requireStep(3)) {
            return $blocked;
        }
        $state = $this->state();
        return $this->renderStep(3, '', ['db' => $state['db'] ?? []]);
    }

    public function databaseSubmit(array $params): Response
    {
        if ($blocked = $this->requireStep(3)) {
            return $blocked;
        }
        $driver = $this->str('driver', 20) === 'sqlite' ? 'sqlite' : 'mysql';
        $db = [
            'driver' => $driver,
            'host' => $this->str('host', 120) ?: '127.0.0.1',
            'port' => $this->str('port', 10) ?: '3306',
            'name' => $this->str('name', 100),
            'user' => $this->str('user', 100),
            'pass' => (string)($this->ctx->request->body['pass'] ?? ''),
            'sqlite_path' => $this->str('sqlite_path', 200) ?: 'storage/app/database.sqlite',
            'timezone' => $this->str('timezone', 60) ?: 'Asia/Tehran',
        ];
        $v = new Validator([]);
        if ($driver === 'mysql' && ($db['name'] === '' || $db['user'] === '')) {
            $v->fail('name', 'نام دیتابیس و کاربر دیتابیس الزامی است.');
        }
        if ($v->fails()) {
            return $this->renderStep(3, $v->first() ?? '', ['db' => $db]);
        }
        try {
            $pdo = $this->service()->testConnection($db);
            unset($pdo);
        } catch (\Throwable $e) {
            return $this->renderStep(3, 'اتصال به دیتابیس برقرار نشد: ' . $e->getMessage(), ['db' => $db]);
        }
        $state = $this->state();
        $state['db'] = $db;
        $state['step'] = max((int)$state['step'], 4);
        $this->saveState($state);
        // Write .env now (docs step 3), APP_INSTALLED stays managed by lock file.
        $this->service()->writeEnv($this->ctx->corePath, $db, $this->version());
        return $this->redirect('/install/migrate');
    }

    // Step 4: migrate + seed
    public function migrateForm(array $params): Response
    {
        if ($blocked = $this->requireStep(4)) {
            return $blocked;
        }
        $count = 0;
        try {
            $count = $this->service()->existingTableCount($this->pdoFromState());
        } catch (\Throwable) {
        }
        return $this->renderStep(4, '', ['existingTables' => $count]);
    }

    public function migrateSubmit(array $params): Response
    {
        if ($blocked = $this->requireStep(4)) {
            return $blocked;
        }
        try {
            $pdo = $this->pdoFromState();
            $existing = $this->service()->existingTableCount($pdo);
            if ($existing > 0) {
                $confirm = $this->str('confirm_clear', 100);
                if ($confirm !== 'نصب مجدد') {
                    return $this->renderStep(4, 'تعداد ' . $existing . ' جدول پتیار از قبل وجود دارد. برای نصب مجدد و حذف آن‌ها عبارت «نصب مجدد» را وارد کنید.', ['existingTables' => $existing]);
                }
                $this->service()->dropAll($pdo);
            }
            $this->service()->migrate($pdo, $this->ctx->corePath);
            \App\Modules\Core\Seeder::run($pdo);
        } catch (\Throwable $e) {
            return $this->renderStep(4, 'خطا در نصب دیتابیس: ' . $e->getMessage());
        }
        $state = $this->state();
        $state['migrated'] = true;
        $state['step'] = max((int)$state['step'], 5);
        $this->saveState($state);
        return $this->redirect('/install/admin');
    }

    // Step 5: admin account
    public function adminForm(array $params): Response
    {
        if ($blocked = $this->requireStep(5)) {
            return $blocked;
        }
        return $this->renderStep(5);
    }

    public function adminSubmit(array $params): Response
    {
        if ($blocked = $this->requireStep(5)) {
            return $blocked;
        }
        $body = $this->ctx->request->body;
        $v = (new Validator($body))->required('full_name', 'نام مدیر')->required('mobile', 'موبایل')->mobile('mobile')
            ->minLength('password', 10, 'رمز عبور');
        if ((string)($body['password'] ?? '') !== (string)($body['password_confirmation'] ?? '')) {
            $v->fail('password_confirmation', 'تکرار رمز مطابقت ندارد.');
        }
        if ($v->fails()) {
            return $this->renderStep(5, $v->first() ?? '');
        }
        try {
            $this->service()->createAdmin($this->pdoFromState(), $body);
        } catch (\Throwable $e) {
            return $this->renderStep(5, $e->getMessage());
        }
        $state = $this->state();
        $state['step'] = max((int)$state['step'], 6);
        $this->saveState($state);
        return $this->redirect('/install/settings');
    }

    // Step 6: initial settings
    public function settingsForm(array $params): Response
    {
        if ($blocked = $this->requireStep(6)) {
            return $blocked;
        }
        return $this->renderStep(6);
    }

    public function settingsSubmit(array $params): Response
    {
        if ($blocked = $this->requireStep(6)) {
            return $blocked;
        }
        $name = $this->str('clinic_name', 150) ?: 'کلینیک دامپزشکی پتیار';
        $brand = $this->str('brand_name', 100) ?: 'پتیار';
        $color = $this->str('primary_color', 10) ?: '#0F766E';
        if (preg_match('/^#[0-9A-Fa-f]{6}$/', $color) !== 1) {
            $color = '#0F766E';
        }
        try {
            $pdo = $this->pdoFromState();
            $settings = new \App\Core\SettingsService($pdo);
            $settings->set('clinic.name', 'clinic', $name, 'string', null, true);
            $settings->set('clinic.phone', 'clinic', $this->str('phone', 30), 'string', null, true);
            $settings->set('clinic.address', 'clinic', $this->str('address', 500), 'string', null, true);
            $settings->set('brand.name', 'brand', $brand, 'string', null, true);
            $settings->set('brand.primary_color', 'brand', $color, 'color', null, true);
            // Optional logo (public branding, stored directly without DB row requirement at install time)
            $file = $this->ctx->request->files['logo'] ?? null;
            if (is_array($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $ext = strtolower((string)pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION));
                if (in_array($ext, ['png', 'jpg', 'jpeg', 'svg', 'webp', 'ico'], true)) {
                    $tmp = (string)($file['tmp_name'] ?? '');
                    if ($tmp !== '' && is_file($tmp)) {
                        $destName = 'logo.' . ($ext === 'jpeg' ? 'jpg' : $ext);
                        $dir = $this->ctx->publicPath . DIRECTORY_SEPARATOR . 'branding';
                        if (!is_dir($dir)) {
                            mkdir($dir, 0775, true);
                        }
                        if (@rename($tmp, $dir . DIRECTORY_SEPARATOR . $destName)) {
                            $settings->set('brand.logo_path', 'brand', 'branding/' . $destName, 'file', null, true);
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            return $this->renderStep(6, $e->getMessage());
        }
        $state = $this->state();
        $state['settings_done'] = true;
        $state['step'] = max((int)$state['step'], 7);
        $this->saveState($state);
        return $this->redirect('/install/verify');
    }

    // Step 7: verify
    public function verifyForm(array $params): Response
    {
        if ($blocked = $this->requireStep(7)) {
            return $blocked;
        }
        $checks = $this->verifyChecks();
        $allOk = true;
        foreach ($checks as $c) {
            if (!$c['ok']) {
                $allOk = false;
            }
        }
        return $this->renderStep(7, '', ['checks' => $checks, 'allOk' => $allOk]);
    }

    /** @return list<array{key:string,label:string,ok:bool,detail:string}> */
    private function verifyChecks(): array
    {
        $checks = [];
        $add = static function (string $key, string $label, bool $ok, string $detail = '') use (&$checks): void {
            $checks[] = ['key' => $key, 'label' => $label, 'ok' => $ok, 'detail' => $detail];
        };
        try {
            $pdo = $this->pdoFromState();
            $add('db', 'اتصال دیتابیس', true);
            $count = $this->service()->existingTableCount($pdo);
            $add('tables', 'وجود جدول‌های پتیار', $count >= 39, $count . ' جدول');
            $adminExists = (int)$pdo->query("SELECT COUNT(*) FROM users u JOIN user_role ur ON ur.user_id = u.id JOIN roles r ON r.id = ur.role_id WHERE r.slug = 'admin' AND u.deleted_at IS NULL")->fetchColumn() > 0;
            $add('admin', 'حساب مدیر', $adminExists);
            $probeDir = $this->ctx->corePath . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'private';
            $probeFile = $probeDir . DIRECTORY_SEPARATOR . '.install-probe';
            $writeOk = @file_put_contents($probeFile, 'ok') !== false;
            if ($writeOk) {
                @unlink($probeFile);
            }
            $add('write_private', 'نوشتن در حافظه خصوصی', $writeOk);
            $probeDir2 = $this->ctx->corePath . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'backups';
            $probeFile2 = $probeDir2 . DIRECTORY_SEPARATOR . '.install-probe';
            $writeOk2 = @file_put_contents($probeFile2, 'ok') !== false;
            if ($writeOk2) {
                @unlink($probeFile2);
            }
            $add('write_backups', 'نوشتن در پوشه بکاپ', $writeOk2);
        } catch (\Throwable $e) {
            $add('db', 'اتصال دیتابیس', false, $e->getMessage());
        }
        $add('env_debug', 'APP_DEBUG خاموش در .env', \App\Core\Env::get('APP_DEBUG', 'false') !== 'true');
        return $checks;
    }

    // Step 8: finish
    public function finish(array $params): Response
    {
        if ($blocked = $this->requireStep(7)) {
            return $blocked;
        }
        foreach ($this->verifyChecks() as $c) {
            if (!$c['ok']) {
                return $this->renderStep(7, 'بررسی نهایی کامل نیست: ' . $c['label'], ['checks' => $this->verifyChecks(), 'allOk' => false]);
            }
        }
        $this->service()->finish($this->ctx->corePath, $this->version());
        $response = $this->renderStep(8, '', ['finished' => true]);
        $response->header('Set-Cookie', self::COOKIE . '=; Max-Age=0; Path=/; HttpOnly; SameSite=Lax');
        return $response;
    }
}
