<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class EnsureNotInstalled
{
    public function handle(Request $request, Closure $next)
    {
        if ((bool) config('petyar.installed')) {
            return redirect('/');
        }
        return $next($request);
    }
}
