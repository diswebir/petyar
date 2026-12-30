<?php
namespace App\Modules\Auth\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Modules\Auth\Http\Requests\ChangePasswordRequest;
use App\Modules\Auth\Services\AuthService;
use App\Services\AuditService;
use Illuminate\Http\Request;
class SecurityController extends Controller
{
    public function show()
    {
        return view('account.security');
    }
    public function update(ChangePasswordRequest $request, AuthService $auth)
    {
        $user = $request->user();
        $user->forceFill([
            'password' => $request->input('password'),
            'must_change_password' => false,
        ])->save();
        // Any other session of this user is terminated immediately.
        $auth->invalidateUserSessions($user, $request->session()->getId());
        AuditService::log('auth.password_changed', $user);
        return redirect($user->dashboardPath())->with('success', 'رمز عبور با موفقیت تغییر کرد.');
    }
}
