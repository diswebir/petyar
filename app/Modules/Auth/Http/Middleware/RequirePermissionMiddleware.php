<?php
namespace App\Modules\Auth\Http\Middleware;
use App\Modules\Auth\Services\PermissionService;
use App\Modules\Monitoring\Enums\LogChannel;
use App\Modules\Monitoring\Services\ActivityLogger;
use Closure;
use Illuminate\Http\Request;
class RequirePermissionMiddleware
{
    public function handle(Request $request, Closure $next, string $permission)
    {
        $user = $request->user();
        if (!$user || !app(PermissionService::class)->userHasPermission($user, $permission)) {
            try { app(ActivityLogger::class)->log(LogChannel::Auth, 'access.denied', 'دسترسی رد شد', null, ['permission' => $permission], 'denied', 'warning', 'auth'); } catch (\Throwable $ignored) {}
            abort(403, 'دسترسی شما به این بخش مجاز نیست.');
        }
        return $next($request);
    }
}
