<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class MustChangePassword
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if ($user && $user->must_change_password && !$request->is('change-password*','logout')) {
            return redirect('/change-password')->with('warning','برای ادامه، رمز عبور اولیه را تغییر دهید.');
        }
        return $next($request);
    }
}
