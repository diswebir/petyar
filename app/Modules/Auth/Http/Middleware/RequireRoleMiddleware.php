<?php
namespace App\Modules\Auth\Http\Middleware;
use App\Modules\Monitoring\Enums\LogChannel;
use App\Modules\Monitoring\Services\ActivityLogger;
use Closure;
use Illuminate\Http\Request;
class RequireRoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!$request->user() || !$request->user()->hasRole($role)) {
            try { app(ActivityLogger::class)->log(LogChannel::Auth, 'access.denied', 'دسترسی رد شد', null, ['role' => $role], 'denied', 'warning', 'auth'); } catch (\Throwable $ignored) {}
            abort(403, 'دسترسی شما به این بخش مجاز نیست.');
        }
        return $next($request);
    }
}
