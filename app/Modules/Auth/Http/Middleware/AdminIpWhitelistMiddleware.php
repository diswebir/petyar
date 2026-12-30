<?php
namespace App\Modules\Auth\Http\Middleware;
use App\Modules\Auth\Services\IpWhitelistService;
use Closure;
use Illuminate\Http\Request;
class AdminIpWhitelistMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!app(IpWhitelistService::class)->allows($request->ip())) {
            abort(403, 'دسترسی از این نشانی اینترنتی (IP) به پنل مدیریت مجاز نیست.');
        }
        return $next($request);
    }
}
