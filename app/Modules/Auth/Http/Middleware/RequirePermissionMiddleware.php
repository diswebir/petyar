<?php
namespace App\Modules\Auth\Http\Middleware;
use App\Modules\Auth\Services\PermissionService;
use Closure;
use Illuminate\Http\Request;
class RequirePermissionMiddleware
{
    public function handle(Request $request, Closure $next, string $permission)
    {
        $user = $request->user();
        if (!$user || !app(PermissionService::class)->userHasPermission($user, $permission)) {
            abort(403, 'دسترسی شما به این بخش مجاز نیست.');
        }
        return $next($request);
    }
}
