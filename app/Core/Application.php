<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use Throwable;

/**
 * Front-controller application. Decides installer vs installed mode,
 * builds the per-request context, runs middleware, dispatches.
 */
final class Application
{
    public function __construct(
        private string $corePath,
        private string $publicPath = '',
    ) {
        if ($this->publicPath === '') {
            $this->publicPath = $corePath . DIRECTORY_SEPARATOR . 'public';
        }
    }

    public static function isInstalled(string $corePath): bool
    {
        return is_file($corePath . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'installed.lock');
    }

    public function handleWeb(): Response
    {
        try {
            return $this->handle(Request::fromGlobals());
        } catch (Throwable $e) {
            error_log('[petyar] ' . $e->getMessage());
            return Response::html('خطای داخلی رخ داده است. شناسه پیگیری: ' . e(substr(bin2hex(random_bytes(4)), 0, 8)), 500);
        }
    }

    public function handle(Request $request): Response
    {
        View::setViewsPath($this->corePath . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'views');

        if (!self::isInstalled($this->corePath)) {
            return $this->handleInstaller($request);
        }
        return $this->handleApp($request);
    }

    private function handleInstaller(Request $request): Response
    {
        $definitions = $this->loadRoutes('installer');
        $router = new Router($definitions);
        $match = $router->match($request);
        $ctx = new Context(null, $request, null, null, null, null, $this->corePath, $this->publicPath);
        if ($match === null) {
            return Response::html('یافت نشد.', 404);
        }
        // CSRF for installer POSTs uses the installer token cookie (checked in controller).
        return $this->dispatch($ctx, $match);
    }

    private function handleApp(Request $request): Response
    {
        $cfg = [
            'driver' => Env::get('DB_DRIVER', 'mysql'),
            'host' => Env::get('DB_HOST', '127.0.0.1'),
            'port' => Env::get('DB_PORT', '3306'),
            'name' => Env::get('DB_NAME', 'petyar'),
            'user' => Env::get('DB_USER', 'petyar'),
            'pass' => Env::get('DB_PASS', ''),
            'sqlite_path' => Env::get('DB_SQLITE_PATH', 'storage/app/database.sqlite'),
        ];
        try {
            $pdo = Database::pdoFromConfig($cfg, $this->corePath);
        } catch (Throwable $e) {
            return Response::html('<h1>اتصال به پایگاه داده برقرار نشد</h1><p>لطفاً پیکربندی دیتابیس (.env) را بررسی کنید.</p>', 500);
        }

        $session = new Session($pdo, $request);
        $session->gc();
        $auth = new Auth($pdo, $session);
        $settings = new SettingsService($pdo);
        $logger = new ActivityLogger($pdo, $auth, $request);
        $ctx = new Context($pdo, $request, $session, $auth, $settings, $logger, $this->corePath, $this->publicPath);

        $definitions = $this->loadRoutes('web');
        $router = new Router($definitions);
        $match = $router->match($request);

        if ($match === null) {
            $this->shareForError($ctx);
            $response = Response::html(View::render('shared/error', ['status' => 404, 'message' => 'صفحه موردنظر یافت نشد.'], 'guest'), 404);
            $session->save($response);
            return $response;
        }

        $middleware = $match['middleware'];
        // Authentication + must-change-password gate
        if (in_array('auth', $middleware, true) && !$auth->check()) {
            $response = $request->expectsJson()
                ? Response::json(['ok' => false, 'message' => 'برای ادامه ابتدا وارد شوید.'], 401)
                : Response::redirect('/login');
            $session->save($response);
            return $response;
        }
        if ($auth->check() && $auth->mustChangePassword()) {
            $allowed = ['/change-password', '/logout', '/login'];
            if (!in_array($request->path, $allowed, true)) {
                $response = Response::redirect('/change-password');
                $session->save($response);
                return $response;
            }
        }
        // Permission (Default-Deny)
        foreach ($middleware as $m) {
            if (str_starts_with($m, 'permission:')) {
                $slug = substr($m, strlen('permission:'));
                if (!$auth->can($slug)) {
                    $this->shareForError($ctx);
                    $response = $request->expectsJson()
                        ? Response::json(['ok' => false, 'message' => 'دسترسی شما به این بخش مجاز نیست.'], 403)
                        : Response::html(View::render('shared/error', ['status' => 403, 'message' => 'دسترسی شما به این بخش مجاز نیست.'], 'guest'), 403);
                    $session->save($response);
                    return $response;
                }
            }
        }
        // CSRF
        if (!Csrf::verify($request, $session)) {
            $response = $request->expectsJson()
                ? Response::json(['ok' => false, 'message' => 'نشست منقضی شده است؛ صفحه را تازه‌سازی کنید.'], 419)
                : Response::html('<h1>نشست منقضی شده است</h1><p><a href="/">بازگشت</a></p>', 419);
            $session->save($response);
            return $response;
        }

        $response = $this->dispatch($ctx, $match);
        $session->save($response);
        return $response;
    }

    private function shareForError(Context $ctx): void
    {
        View::share([
            'authUser' => $ctx->auth?->user(),
            'authRoles' => $ctx->auth?->roles() ?? [],
            'csrfToken' => $ctx->session?->csrf ?? '',
            'flashSuccess' => null,
            'flashError' => null,
            'errors' => [],
            'oldInput' => [],
            'unreadNotifications' => 0,
            'clinicName' => $ctx->settings?->string('clinic.name', 'پتیار') ?? 'پتیار',
            'brandName' => $ctx->settings?->string('brand.name', 'پتیار') ?? 'پتیار',
            'primaryColor' => $ctx->settings?->string('brand.primary_color', '#0F766E') ?? '#0F766E',
            'logoUrl' => $ctx->settings?->string('brand.logo_path', '') ?? '',
            'appVersion' => Env::get('APP_VERSION', '0.1.0'),
        ]);
    }

    /** @param array{handler:string, middleware:list<string>, params:array<string,string>} $match */
    private function dispatch(Context $ctx, array $match): Response
    {
        [$class, $method] = explode('@', $match['handler'], 2);
        $fqcn = 'App\\Modules\\' . $class;
        if (!class_exists($fqcn)) {
            // Handler strings may already be fully qualified after App\Modules\
            $fqcn = 'App\\' . $class;
        }
        $controller = new $fqcn($ctx);
        $result = $controller->{$method}($match['params']);
        if (!$result instanceof Response) {
            throw new \RuntimeException('Controller must return Response: ' . $match['handler']);
        }
        return $result;
    }

    /** @return list<array{0:string,1:string,2:string,3?:list<string>}> */
    private function loadRoutes(string $name): array
    {
        $file = $this->corePath . DIRECTORY_SEPARATOR . 'routes' . DIRECTORY_SEPARATOR . $name . '.php';
        $routes = require $file;
        return is_array($routes) ? $routes : [];
    }

    /** PDO from current .env (used by CLI scripts). */
    public static function pdoFromEnv(string $corePath): PDO
    {
        $cfg = [
            'driver' => Env::get('DB_DRIVER', 'mysql'),
            'host' => Env::get('DB_HOST', '127.0.0.1'),
            'port' => Env::get('DB_PORT', '3306'),
            'name' => Env::get('DB_NAME', 'petyar'),
            'user' => Env::get('DB_USER', 'petyar'),
            'pass' => Env::get('DB_PASS', ''),
            'sqlite_path' => Env::get('DB_SQLITE_PATH', 'storage/app/database.sqlite'),
        ];
        return Database::pdoFromConfig($cfg, $corePath);
    }
}
