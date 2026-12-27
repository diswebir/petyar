<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class EnsureInstalled
{
    public function handle(Request $request, Closure $next)
    {
        if (!config('petyar.installed') && !$request->is('up')) {
            if ($request->expectsJson()) abort(503, 'سامانه هنوز نصب نشده است.');
            return redirect('/install.php');
        }
        return $next($request);
    }
}
