<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use App\Support\Fa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
class LoginController extends Controller
{
    public function show()
    {
        if (Auth::check()) return redirect(Auth::user()->dashboardPath());
        return view('auth.login');
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'identifier' => ['required','string','max:80'],
            'password' => ['required','string'],
        ], ['identifier.required' => 'شماره موبایل یا نام کاربری را وارد کنید.', 'password.required' => 'رمز عبور را وارد کنید.']);
        $identifier = trim(Fa::toEnglishDigits($data['identifier']) ?? $data['identifier']);
        $key = 'login:' . mb_strtolower($identifier) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['identifier' => 'تلاش‌های ناموفق زیاد بوده است. چند دقیقه دیگر دوباره تلاش کنید.']);
        }
        $mobile = Fa::normalizeMobile($identifier);
        $user = User::query()
            ->when($mobile, fn ($q) => $q->where('mobile', $mobile))
            ->orWhere('username', $identifier)
            ->first();
        $ok = $user && $user->is_active && Hash::check($data['password'], $user->password);
        if (!$ok) {
            RateLimiter::hit($key, 900);
            AuditService::log('auth.login_failed', null, 'شناسه: ' . $identifier);
            throw ValidationException::withMessages(['identifier' => 'اطلاعات ورود صحیح نیست یا حساب غیرفعال است.']);
        }
        RateLimiter::clear($key);
        $request->session()->regenerate();
        Auth::login($user);
        $user->forceFill(['last_login_at' => now(), 'last_login_ip' => $request->ip()])->save();
        $user->load('roles');
        AuditService::log('auth.login', $user);
        return redirect()->intended($user->dashboardPath());
    }
    public function destroy(Request $request)
    {
        AuditService::log('auth.logout', Auth::user());
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
