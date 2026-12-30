<?php
namespace App\Modules\Auth\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class RequireRoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!$request->user() || !$request->user()->hasRole($role)) {
            abort(403, 'دسترسی شما به این بخش مجاز نیست.');
        }
        return $next($request);
    }
}
