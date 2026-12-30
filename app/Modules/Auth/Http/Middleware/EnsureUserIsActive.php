<?php
namespace App\Modules\Auth\Http\Middleware;
use App\Modules\Auth\Services\AuthService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
/** Deactivated/archived users are kicked out on the very next request; all their sessions are destroyed. */
class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if ($user && $user->is_active === false) {
            app(AuthService::class)->invalidateUserSessions($user);
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect('/login')->with('warning', 'حساب کاربری شما غیرفعال شده است. برای راهنمایی با مدیریت در تماس باشید.');
        }
        return $next($request);
    }
}
