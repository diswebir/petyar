<?php

declare(strict_types=1);

namespace App\Core;

use App\Http\Middleware\Authenticate;
use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\GuestOnly;
use RuntimeException;
use Throwable;

/**
 * Application container / kernel.
 */
final class App
{
    private static ?App $instance = null;

    private ?Database $db = null;
    private bool $dbResolved = false;
    private ?Session $session = null;
    private ?Auth $auth = null;
    private ?View $view = null;
    private ?Router $router = null;
    private ?Settings $settings = null;
    private ?Logger $logger = null;
    private ?Request $request = null;
    private ?bool $installedOverride = null;

    public function __construct(
        public readonly string $root,
        public array $config
    ) {
        self::$instance = $this;
    }

    /**
     * Drops the global app reference so the container (and its PDO handle) can
     * be garbage collected. Used by the test harness to release the SQLite file
     * before it is deleted.
     */
    public static function forgetInstance(): void
    {
        self::$instance = null;
    }

    public static function instance(): self
    {
        if (self::$instance === null) {
            throw new RuntimeException('Application has not been bootstrapped.');
        }

        return self::$instance;
    }

    public function path(string $relative = ''): string
    {
        $relative = ltrim($relative, '/');

        return $relative === '' ? $this->root : $this->root . '/' . $relative;
    }

    public function config(string $key, mixed $default = null): mixed
    {
        $segments = explode('.', $key);
        $value = $this->config;

        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }

    public function setConfig(string $key, mixed $newValue): void
    {
        $segments = explode('.', $key);
        $value = &$this->config;

        foreach ($segments as $segment) {
            if (!isset($value[$segment]) || !is_array($value[$segment])) {
                $value[$segment] = [];
            }
            $value = &$value[$segment];
        }

        $value = $newValue;
    }

    public function version(): string
    {
        return (string) $this->config('app.version', '0.0.0');
    }

    public function installed(): bool
    {
        if ($this->installedOverride !== null) {
            return $this->installedOverride;
        }

        return is_file($this->path('storage/app/installed.lock'));
    }

    /** Test helper: force installed state without touching the filesystem. */
    public function setInstalled(?bool $installed): void
    {
        $this->installedOverride = $installed;
    }

    /** @return array<string,mixed> */
    public function databaseConfig(): array
    {
        $config = $this->config('db', []);
        $config['driver'] = getenv('DB_CONNECTION') ?: ($config['driver'] ?? 'mysql');

        if (getenv('DB_PATH')) {
            $config['path'] = (string) getenv('DB_PATH');
        }

        return $config;
    }

    public function db(): Database
    {
        if ($this->dbResolved) {
            if ($this->db === null) {
                throw new RuntimeException('اتصال پایگاه داده در دسترس نیست.');
            }

            return $this->db;
        }

        $this->dbResolved = true;

        try {
            $this->db = Database::connect($this->databaseConfig());
        } catch (Throwable $e) {
            $this->logger()->error($e);
            $this->db = null;
        }

        if ($this->db === null) {
            throw new RuntimeException('اتصال پایگاه داده برقرار نشد.');
        }

        return $this->db;
    }

    public function tryDb(): ?Database
    {
        try {
            return $this->db();
        } catch (Throwable) {
            return null;
        }
    }

    public function session(): Session
    {
        if ($this->session !== null) {
            return $this->session;
        }

        $db = $this->installed() ? $this->tryDb() : null;

        return $this->session = new Session(
            $db,
            $this->config('session', []),
            $this->path('storage/app/sessions')
        );
    }

    public function auth(): Auth
    {
        if ($this->auth !== null) {
            return $this->auth;
        }

        $db = $this->tryDb() ?? Database::connect(['driver' => 'sqlite', 'path' => ':memory:']);

        return $this->auth = new Auth($db, $this->session(), $this->config('security', []));
    }

    public function view(): View
    {
        return $this->view ??= new View($this);
    }

    public function settings(): Settings
    {
        return $this->settings ??= new Settings($this->tryDb(), (array) $this->config('settings.defaults', []));
    }

    public function logger(): Logger
    {
        return $this->logger ??= new Logger($this->path('storage/logs'), (bool) $this->config('app.log', true));
    }

    public function router(): Router
    {
        if ($this->router !== null) {
            return $this->router;
        }

        $this->router = new Router();
        $routes = $this->path('routes/web.php');

        if (!is_file($routes)) {
            throw new RuntimeException('Routes file is missing.');
        }

        $loader = require $routes;
        $loader($this->router);

        return $this->router;
    }

    public function url(string $path = ''): string
    {
        if (preg_match('#^https?://#i', $path) === 1) {
            return $path;
        }

        $base = rtrim((string) $this->config('app.url', ''), '/');
        $path = ltrim($path, '/');

        if ($path === '') {
            return $base === '' ? '/' : $base . '/';
        }

        return ($base === '' ? '' : $base) . '/' . $path;
    }

    public function currentRequest(): ?Request
    {
        return $this->request;
    }

    public function handle(Request $request): Response
    {
        $this->request = $request;

        try {
            $this->session()->start($request);
            $this->auth()->flush();

            if (!$this->installed() && !$this->isInstallPath($request->path)) {
                return Response::redirect($this->url('/install'));
            }

            if ($this->installed() && $this->isInstallPath($request->path)) {
                throw HttpException::notFound('نصب‌کننده پس از نصب غیرفعال می‌شود.');
            }

            if (!$request->isGet() && !$this->csrfIsValid($request)) {
                throw new HttpException(419, 'نشست شما منقضی شده است. صفحه را دوباره بارگذاری و مجدداً تلاش کنید.');
            }

            $match = $this->router()->match($request);
            $response = $this->pipeline(
                $request,
                $match['middleware'],
                fn (Request $req): Response => $this->dispatch($match['handler'], $req, $match['params'])
            );
        } catch (HttpException $e) {
            $response = $this->renderError($request, $e);
        } catch (Throwable $e) {
            $this->logger()->error($e);
            $response = $this->renderError(
                $request,
                new HttpException(500, $this->config('app.debug', false) ? $e->getMessage() : '')
            );
        }

        return $this->session()->persist($response, $request);
    }

    /**
     * @param array<int,string> $middleware
     */
    private function pipeline(Request $request, array $middleware, callable $destination): Response
    {
        $next = $destination;

        foreach (array_reverse($middleware) as $definition) {
            $current = $next;
            $next = fn (Request $req): Response => $this->resolveMiddleware($definition)->handle($req, $current);
        }

        return $next($request);
    }

    private function resolveMiddleware(string $definition): object
    {
        [$name, $argument] = array_pad(explode(':', $definition, 2), 2, null);

        return match ($name) {
            'auth' => new Authenticate($this),
            'guest' => new GuestOnly($this),
            'role' => new CheckRole($this, array_values(array_filter(explode(',', (string) $argument)))),
            'perm' => new CheckPermission($this, (string) $argument),
            default => throw new RuntimeException('Unknown middleware: ' . $definition),
        };
    }

    /**
     * @param array<string,string> $params
     */
    private function dispatch(mixed $handler, Request $request, array $params): Response
    {
        if (is_array($handler)) {
            [$class, $method] = $handler;

            if (!class_exists($class)) {
                throw new RuntimeException('Controller not found: ' . $class);
            }

            $controller = new $class($this);
            /** @var Response|string $result */
            $result = $controller->{$method}($request, ...array_values($params));
        } else {
            /** @var Response|string $result */
            $result = $handler($request, ...array_values($params));
        }

        if ($result instanceof Response) {
            return $result;
        }

        return Response::html((string) $result);
    }

    private function csrfIsValid(Request $request): bool
    {
        $token = $request->string('_token') ?: $request->header('X-CSRF-Token');

        return $this->session()->validCsrf($token);
    }

    private function isInstallPath(string $path): bool
    {
        return $path === '/install' || str_starts_with($path, '/install/');
    }

    private function renderError(Request $request, HttpException $e): Response
    {
        if ($request->isAjax()) {
            return Response::json(['message' => $e->getMessage()], $e->status);
        }

        try {
            $html = $this->view()->render(
                'errors/error',
                [
                    'status' => $e->status,
                    'message' => $e->getMessage(),
                ],
                'layouts/plain'
            );

            return Response::html($html, $e->status);
        } catch (Throwable) {
            return Response::text($e->status . ' — ' . $e->getMessage(), $e->status);
        }
    }
}
