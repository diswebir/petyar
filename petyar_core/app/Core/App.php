<?php
class HttpNotFound extends Exception {}
class HttpForbidden extends Exception {}

class App
{
    // [method, pattern, Controller@method]
    private static function routes(): array
    {
        return [
            ['GET',  '/', 'App\\Controllers\\AuthController@home'],
            ['GET',  '/login', 'App\\Controllers\\AuthController@loginForm'],
            ['POST', '/login', 'App\\Controllers\\AuthController@login'],
            ['POST', '/logout', 'App\\Controllers\\AuthController@logout'],

            // Installer wizard
            ['GET',  '/install', 'App\\Controllers\\InstallerController@step1'],
            ['POST', '/install/token', 'App\\Controllers\\InstallerController@verifyToken'],
            ['GET',  '/install/environment', 'App\\Controllers\\InstallerController@step2'],
            ['GET',  '/install/database', 'App\\Controllers\\InstallerController@step3'],
            ['POST', '/install/database', 'App\\Controllers\\InstallerController@saveDatabase'],
            ['GET',  '/install/migrate', 'App\\Controllers\\InstallerController@step4'],
            ['POST', '/install/migrate', 'App\\Controllers\\InstallerController@doMigrate'],
            ['GET',  '/install/admin', 'App\\Controllers\\InstallerController@step5'],
            ['POST', '/install/admin', 'App\\Controllers\\InstallerController@saveAdmin'],
            ['GET',  '/install/settings', 'App\\Controllers\\InstallerController@step6'],
            ['POST', '/install/settings', 'App\\Controllers\\InstallerController@saveSettings'],
            ['GET',  '/install/verify', 'App\\Controllers\\InstallerController@step7'],
            ['POST', '/install/verify', 'App\\Controllers\\InstallerController@doVerify'],
            ['GET',  '/install/finish', 'App\\Controllers\\InstallerController@step8'],
            ['POST', '/install/finish', 'App\\Controllers\\InstallerController@doFinish'],

            // Role landing
            ['GET', '/panel', 'App\\Controllers\\DashboardController@landing'],
            ['GET', '/admin', 'App\\Controllers\\DashboardController@admin'],
            ['GET', '/doctor', 'App\\Controllers\\DashboardController@doctor'],
            ['GET', '/customer', 'App\\Controllers\\DashboardController@customer'],

            // Admin: users (customers & doctors)
            ['GET',  '/admin/customers', 'App\\Controllers\\AdminUsersController@customers'],
            ['GET',  '/admin/customers/create', 'App\\Controllers\\AdminUsersController@customerCreate'],
            ['POST', '/admin/customers', 'App\\Controllers\\AdminUsersController@customerStore'],
            ['GET',  '/admin/customers/{id}', 'App\\Controllers\\AdminUsersController@customerShow'],
            ['GET',  '/admin/customers/{id}/edit', 'App\\Controllers\\AdminUsersController@customerEdit'],
            ['POST', '/admin/customers/{id}/update', 'App\\Controllers\\AdminUsersController@customerUpdate'],
            ['GET',  '/admin/doctors', 'App\\Controllers\\AdminUsersController@doctors'],
            ['GET',  '/admin/doctors/create', 'App\\Controllers\\AdminUsersController@doctorCreate'],
            ['POST', '/admin/doctors', 'App\\Controllers\\AdminUsersController@doctorStore'],
            ['GET',  '/admin/doctors/{id}/edit', 'App\\Controllers\\AdminUsersController@doctorEdit'],
            ['POST', '/admin/doctors/{id}/update', 'App\\Controllers\\AdminUsersController@doctorUpdate'],

            // Doctor schedules, leaves/holidays and extra shifts (v0.2)
            ['GET',  '/doctor/schedule', 'App\\Controllers\\ScheduleController@doctorManage'],
            ['POST', '/doctor/schedule', 'App\\Controllers\\ScheduleController@doctorSaveWeekly'],
            ['GET',  '/admin/doctors/{id}/schedule', 'App\\Controllers\\ScheduleController@adminManage'],
            ['POST', '/admin/doctors/{id}/schedule', 'App\\Controllers\\ScheduleController@adminSaveWeekly'],
            ['POST', '/schedule-exceptions', 'App\\Controllers\\ScheduleController@createException'],
            ['POST', '/schedule-exceptions/{id}/delete', 'App\\Controllers\\ScheduleController@deleteException'],
            ['POST', '/appointments/{id}/cancel-series', 'App\\Controllers\\AppointmentController@cancelSeries'],
            ['POST', '/admin/system/migrate', 'App\\Controllers\\AdminSettingsController@runMigrations'],

            // Pets (role-aware)
            ['GET',  '/admin/pets', 'App\\Controllers\\PetController@indexAdmin'],
            ['GET',  '/admin/pets/create', 'App\\Controllers\\PetController@createAdmin'],
            ['POST', '/admin/pets', 'App\\Controllers\\PetController@storeAdmin'],
            ['GET',  '/doctor/pets', 'App\\Controllers\\PetController@indexDoctor'],
            ['GET',  '/customer/pets', 'App\\Controllers\\PetController@indexCustomer'],
            ['GET',  '/customer/pets/create', 'App\\Controllers\\PetController@createCustomer'],
            ['POST', '/customer/pets', 'App\\Controllers\\PetController@storeCustomer'],
            ['GET',  '/admin/pets/{id}', 'App\\Controllers\\PetController@show'],
            ['GET',  '/doctor/pets/{id}', 'App\\Controllers\\PetController@show'],
            ['GET',  '/customer/pets/{id}', 'App\\Controllers\\PetController@show'],
            ['GET',  '/admin/pets/{id}/edit', 'App\\Controllers\\PetController@editAdmin'],
            ['POST', '/admin/pets/{id}/update', 'App\\Controllers\\PetController@updateAdmin'],
            ['GET',  '/customer/pets/{id}/edit', 'App\\Controllers\\PetController@editCustomer'],
            ['POST', '/customer/pets/{id}/update', 'App\\Controllers\\PetController@updateCustomer'],
            ['GET',  '/pets/{id}/photo', 'App\\Controllers\\PetController@photo'],
            ['GET',  '/pets/{id}/documents/{docId}/download', 'App\\Controllers\\MedicalController@download'],

            // Medical records (append-only)
            ['POST', '/pets/{id}/medical-visits', 'App\\Controllers\\MedicalController@storeVisit'],
            ['POST', '/pets/{id}/medical-documents', 'App\\Controllers\\MedicalController@storeDocument'],

            // Appointments & booking
            ['GET',  '/admin/appointments', 'App\\Controllers\\AppointmentController@indexAdmin'],
            ['GET',  '/admin/appointments/create', 'App\\Controllers\\AppointmentController@createAdmin'],
            ['POST', '/admin/appointments', 'App\\Controllers\\AppointmentController@store'],
            ['GET',  '/doctor/appointments', 'App\\Controllers\\AppointmentController@indexDoctor'],
            ['GET',  '/doctor/appointments/create', 'App\\Controllers\\AppointmentController@createDoctor'],
            ['POST', '/doctor/appointments', 'App\\Controllers\\AppointmentController@store'],
            ['GET',  '/customer/appointments', 'App\\Controllers\\AppointmentController@indexCustomer'],
            ['GET',  '/customer/appointments/create', 'App\\Controllers\\AppointmentController@createCustomer'],
            ['POST', '/customer/appointments', 'App\\Controllers\\AppointmentController@store'],
            ['POST', '/appointments/{id}/status', 'App\\Controllers\\AppointmentController@updateStatus'],
            ['GET',  '/admin/calendar', 'App\\Controllers\\AppointmentController@calendar'],
            ['GET',  '/doctor/calendar', 'App\\Controllers\\AppointmentController@calendar'],
            ['GET',  '/admin/day', 'App\\Controllers\\AppointmentController@day'],
            ['GET',  '/doctor/day', 'App\\Controllers\\AppointmentController@day'],

            // Admin settings / audit / backup
            ['GET',  '/admin/settings', 'App\\Controllers\\AdminSettingsController@index'],
            ['POST', '/admin/settings', 'App\\Controllers\\AdminSettingsController@update'],
            ['GET',  '/admin/audit', 'App\\Controllers\\AdminSettingsController@audit'],
            ['POST', '/admin/settings/notifications', 'App\\Controllers\\AdminSettingsController@updateNotifications'],
            ['POST', '/admin/settings/notifications/test', 'App\\Controllers\\AdminSettingsController@testNotification'],
            ['GET',  '/admin/notifications', 'App\\Controllers\\AdminSettingsController@notificationLogs'],
            ['GET',  '/admin/backup', 'App\\Controllers\\AdminSettingsController@backupIndex'],
            ['POST', '/admin/backup/create', 'App\\Controllers\\AdminSettingsController@backupCreate'],
            ['GET',  '/admin/backup/{id}/download', 'App\\Controllers\\AdminSettingsController@backupDownload'],
        ];
    }

    public static function run(): void
    {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: same-origin');

        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
        $uri = urldecode($uri);
        $bp = base_path();
        if ($bp !== '' && str_starts_with($uri, $bp)) {
            $uri = substr($uri, strlen($bp)) ?: '/';
        }
        $path = '/' . trim($uri, '/');
        if ($path !== '/') $path = rtrim($path, '/');
        if ($path === '') $path = '/';

        $installed = Config::isInstalled();
        $debug = (getenv('PETYAR_DEBUG') === '1') || (($c = Config::load()) && !empty($c['debug']));

        try {
            if (!$installed) {
                if (!str_starts_with($path, '/install')) {
                    redirect('/install');
                }
            } else {
                if (str_starts_with($path, '/install')) {
                    throw new HttpNotFound('صفحه یافت نشد.');
                }
            }

            if ($method === 'POST' && !Csrf::validate()) {
                http_response_code(419);
                view('errors/error', ['title' => 'نشست منقضی شده', 'message' => 'توکن امنیتی فرم معتبر نیست. صفحه را تازه‌سازی کنید و دوباره تلاش کنید.'], 'plain');
                return;
            }

            $matched = false;
            foreach (self::routes() as [$m, $pattern, $handler]) {
                if ($m !== $method) continue;
                $regex = '#^' . preg_replace('/\{(\w+)\}/', '(?P<$1>[0-9]+)', $pattern) . '$#';
                if (preg_match($regex, $path, $mm)) {
                    $matched = true;
                    [$class, $action] = explode('@', $handler);
                    $params = array_filter($mm, 'is_string', ARRAY_FILTER_USE_KEY);
                    $controller = new $class();
                    $controller->$action(...array_values($params));
                    return;
                }
            }
            if (!$matched) throw new HttpNotFound('صفحه مورد نظر پیدا نشد.');
        } catch (HttpNotFound $e) {
            http_response_code(404);
            view('errors/error', ['title' => 'یافت نشد', 'message' => $e->getMessage() ?: 'صفحه مورد نظر پیدا نشد.'], 'plain');
        } catch (HttpForbidden $e) {
            http_response_code(403);
            view('errors/error', ['title' => 'دسترسی ندارید', 'message' => $e->getMessage() ?: 'مجوز دسترسی ندارید.'], 'plain');
        } catch (Throwable $e) {
            http_response_code(500);
            if ($debug) {
                view('errors/error', ['title' => 'خطای سرور', 'message' => $e->getMessage() . ' (' . $e->getFile() . ':' . $e->getLine() . ')'], 'plain');
            } else {
                error_log('[Petyar] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
                view('errors/error', ['title' => 'خطای سرور', 'message' => 'خطایی رخ داده است. لطفاً چند دقیقه دیگر دوباره تلاش کنید.'], 'plain');
            }
        }
    }
}
