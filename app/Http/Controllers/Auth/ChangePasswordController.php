<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password as PasswordRule;
class ChangePasswordController extends Controller
{
    public function show() { return view('auth.change-password'); }
    public function update(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required','current_password'],
            'password' => ['required','confirmed', PasswordRule::min(8)->letters()->numbers()],
        ], [
            'current_password.current_password' => 'رمز عبور فعلی صحیح نیست.',
            'password.confirmed' => 'تکرار رمز عبور مطابق نیست.',
            'password.min' => 'رمز عبور حداقل ۸ حرف باشد و حرف و عدد داشته باشد.',
        ]);
        $request->user()->forceFill(['password' => Hash::make($data['password']), 'must_change_password' => false])->save();
        AuditService::log('auth.password_changed', $request->user());
        return redirect($request->user()->dashboardPath())->with('success', 'رمز عبور با موفقیت تغییر کرد.');
    }
}
