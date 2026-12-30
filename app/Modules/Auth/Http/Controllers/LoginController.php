<?php
namespace App\Modules\Auth\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Modules\Auth\Http\Requests\LoginRequest;
use App\Modules\Auth\Services\AuthService;
use App\Support\Fa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
class LoginController extends Controller
{
    public function show()
    {
        if (Auth::check()) return redirect(Auth::user()->dashboardPath());
        return view('auth.login');
    }
    public function store(LoginRequest $request, AuthService $auth)
    {
        $result = $auth->attempt($request->normalizedIdentifier(), (string) $request->input('password'), $request);
        if ($result['status'] === 'locked') {
            $remaining = (int) $result['seconds'];
            $message = 'تلاش‌های ناموفق زیاد بوده است. ' . Fa::digits((int) ceil($remaining / 60)) . ' دقیقه دیگر دوباره تلاش کنید.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $message, 'retry_after_seconds' => $remaining], 429);
            }
            throw ValidationException::withMessages(['identifier' => $message]);
        }
        if ($result['status'] !== 'ok') {
            // Identical message for unknown user / wrong password / inactive account (anti-enumeration).
            throw ValidationException::withMessages(['identifier' => 'اطلاعات ورود صحیح نیست یا حساب غیرفعال است.']);
        }
        return redirect()->intended($result['user']->dashboardPath());
    }
    public function destroy(Request $request, AuthService $auth)
    {
        $auth->logout($request);
        return redirect('/login');
    }
}
