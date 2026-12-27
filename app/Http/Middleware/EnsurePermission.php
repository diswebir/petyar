<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class EnsurePermission
{
    public function handle(Request $request, Closure $next, string $permission)
    {
        $user = $request->user();
        if (!$user || !$user->hasPermission($permission)) abort(403, 'دسترسی شما به این بخش مجاز نیست.');
        return $next($request);
    }
}
