<?php
use App\Http\Middleware\EnsureInstalled;
use App\Http\Middleware\EnsureNotInstalled;
use App\Http\Middleware\EnsurePermission;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\MustChangePassword;
use App\Modules\Core\Exceptions\DomainException;
use App\Modules\Core\Http\Middleware\CorrelationIdMiddleware;
use App\Modules\Core\Http\Middleware\SecurityHeadersMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'permission' => EnsurePermission::class,
            'role' => EnsureRole::class,
            'installed' => EnsureInstalled::class,
            'password.changed' => MustChangePassword::class,
        ]);
        $middleware->web(append: [EnsureInstalled::class, MustChangePassword::class, CorrelationIdMiddleware::class, SecurityHeadersMiddleware::class]);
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
