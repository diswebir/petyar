<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Services\InstallerService;
use Throwable;

final class InstallerController extends Controller
{
    private const STEPS = [1, 2, 3, 4];

    public function index(Request $request): Response
    {
        $installer = new InstallerService($this->app);
        $installer->ensureToken();

        $step = $this->currentStep($request);

        return $this->view('installer/index', [
            'step' => $step,
            'steps' => self::STEPS,
            'requirements' => $installer->requirements(),
            'requirementsPassed' => $installer->requirementsPassed(),
            'environment' => [
                'php' => PHP_VERSION,
                'driver_ready' => extension_loaded('pdo_mysql'),
                'token_file' => 'storage/app/install.token',
            ],
            'old' => $this->app->session()->old(),
            'errors' => $this->app->session()->errors(),
        ], 'layouts/plain');
    }

    public function postRequirements(Request $request): Response
    {
        $installer = new InstallerService($this->app);

        if (!$installer->requirementsPassed()) {
            return $this->redirectWithErrors('/install', [], 'پیش‌نیازهای اجباری سرور برقرار نیست.');
        }

        if (!$installer->verifyToken($request->string('token'))) {
            return $this->redirectWithErrors('/install', ['token' => 'توکن نصب نادرست است.'], 'توکن نصب نادرست است.');
        }

        $this->app->session()->set('install_token_ok', true);
        $this->app->session()->set('install_step', 2);

        return $this->redirect('/install');
    }

    public function postDatabase(Request $request): Response
    {
        $installer = new InstallerService($this->app);

        if ($this->app->session()->get('install_token_ok') !== true) {
            return $this->redirect('/install');
        }

        $data = $this->validate($request, [
            'db_host' => 'required|string|max:190',
            'db_port' => 'required|integer',
            'db_name' => 'required|string|max:190',
            'db_user' => 'required|string|max:190',
            'db_pass' => 'nullable|string|max:190',
        ], '/install');

        if ($data instanceof Response) {
            return $data;
        }

        $dbConfig = [
            'driver' => 'mysql',
            'host' => (string) $data['db_host'],
            'port' => (string) $data['db_port'],
            'database' => (string) $data['db_name'],
            'username' => (string) $data['db_user'],
            'password' => (string) ($data['db_pass'] ?? ''),
        ];

        $error = $installer->testConnection($dbConfig);
        if ($error !== null) {
            return $this->redirectWithErrors('/install', ['db_host' => 'اتصال برقرار نشد: ' . $error], 'اتصال به پایگاه داده برقرار نشد.');
        }

        try {
            $appUrl = rtrim($request->fullUrl(), '/');
            $appUrl = preg_replace('#/install.*$#', '', $appUrl) ?: $appUrl;
            $installer->writeEnvironment($dbConfig, $appUrl, $request->isSecure());
            $installer->migrateAndSeed($dbConfig);
        } catch (Throwable $e) {
            $installer->logInstallError($e);

            return $this->redirectWithErrors('/install', ['db_user' => $e->getMessage()], 'اجرای ساختار پایگاه داده انجام نشد.');
        }

        $this->app->session()->set('install_db_done', true);
        $this->app->session()->set('install_step', 3);

        return $this->redirect('/install');
    }

    public function postAdmin(Request $request): Response
    {
        if ($this->app->session()->get('install_db_done') !== true) {
            return $this->redirect('/install');
        }

        $data = $this->validate($request, [
            'full_name' => 'required|string|max:150',
            'mobile' => 'required|mobile',
            'password' => 'required|password:8|confirmed',
            'clinic_name' => 'required|string|max:150',
        ], '/install');

        if ($data instanceof Response) {
            return $data;
        }

        $installer = new InstallerService($this->app);

        try {
            $installer->createAdmin([
                'full_name' => (string) $data['full_name'],
                'mobile' => (string) $data['mobile'],
                'password' => (string) $data['password'],
            ]);

            $installer->saveSettings([
                'clinic_name' => (string) $data['clinic_name'],
                'brand_name' => (string) ($request->string('brand_name') ?: 'پتیار'),
                'clinic_phone' => (string) $request->string('clinic_phone'),
                'clinic_address' => (string) $request->string('clinic_address'),
                'primary_color' => (string) ($request->string('primary_color') ?: '#0f766e'),
            ]);
        } catch (Throwable $e) {
            $installer->logInstallError($e);

            return $this->redirectWithErrors('/install', ['full_name' => $e->getMessage()], 'ایجاد حساب مدیر انجام نشد.');
        }

        $this->app->session()->set('install_admin_done', true);
        $this->app->session()->set('install_step', 4);

        return $this->redirect('/install');
    }

    public function postFinish(Request $request): Response
    {
        if ($this->app->session()->get('install_admin_done') !== true) {
            return $this->redirect('/install');
        }

        $installer = new InstallerService($this->app);

        try {
            $installer->finish();
        } catch (Throwable $e) {
            $installer->logInstallError($e);

            return $this->redirectWithErrors('/install', [], 'نهایی‌سازی نصب انجام نشد.');
        }

        $this->app->session()->destroy();

        return $this->redirect('/login?installed=1');
    }

    private function currentStep(Request $request): int
    {
        $session = $this->app->session();

        if ($session->get('install_admin_done') === true) {
            return 4;
        }

        if ($session->get('install_db_done') === true) {
            return 3;
        }

        if ($session->get('install_token_ok') === true) {
            return 2;
        }

        return 1;
    }
}
