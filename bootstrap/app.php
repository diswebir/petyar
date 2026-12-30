<?php
use App\Http\Middleware\EnsureInstalled;
use App\Http\Middleware\EnsureNotInstalled;
use App\Modules\Auth\Http\Middleware\AdminIpWhitelistMiddleware;
use App\Modules\Auth\Http\Middleware\EnsurePasswordChanged;
use App\Modules\Auth\Http\Middleware\EnsureUserIsActive;
use App\Modules\Auth\Http\Middleware\RequirePermissionMiddleware;
use App\Modules\Auth\Http\Middleware\RequireRoleMiddleware;
use App\Modules\Core\Exceptions\DomainException;
use App\Modules\Core\Http\Middleware\CorrelationIdMiddleware;
use App\Modules\Core\Http\Middleware\SecurityHeadersMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware(['web', 'auth', 'role:admin', 'admin-ip'])->prefix('admin')->name('admin.')->group(base_path('routes/admin.php'));
            Route::middleware(['web', 'auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(base_path('routes/doctor.php'));
            Route::middleware(['web', 'auth', 'role:customer'])->prefix('customer')->name('customer.')->group(base_path('routes/customer.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'permission' => RequirePermissionMiddleware::class,
            'role' => RequireRoleMiddleware::class,
            'installed' => EnsureInstalled::class,
            'not-installed' => EnsureNotInstalled::class,
            'password.changed' => EnsurePasswordChanged::class,
            'active' => EnsureUserIsActive::class,
            'admin-ip' => AdminIpWhitelistMiddleware::class,
        ]);
        $middleware->web(append: [EnsureInstalled::class, EnsureUserIsActive::class, EnsurePasswordChanged::class, CorrelationIdMiddleware::class, SecurityHeadersMiddleware::class]);
        $middleware->redirectGuestsTo('/login');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (DomainException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->userMessage, 'correlation_id' => $request->attributes->get('correlation_id')], $e->status);
            }
            return response()->view('errors.error', ['exception' => $e, 'status' => $e->status, 'userMessage' => $e->userMessage], $e->status);
        });
    })->create();
