<?php
namespace App\Modules\Auth\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
/** Users with must_change_password may only reach the security page (and logout) until they change it. */
class EnsurePasswordChanged
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if ($user && $user->must_change_password && !$request->is('change-password*', 'account/security*', 'logout')) {
            return redirect('/change-password')->with('warning', 'برای ادامه، رمز عبور اولیه را تغییر دهید.');
        }
        return $next($request);
    }
}
