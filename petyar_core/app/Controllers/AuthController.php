<?php
namespace App\Controllers;

class AuthController
{
    public function home(): void
    {
        if (current_user()) redirect('/panel');
        redirect('/login');
    }

    public function loginForm(): void
    {
        if (current_user()) redirect('/panel');
        view('auth/login', ['title' => 'ورود به سامانه'], 'guest');
    }

    public function login(): void
    {
        $login = normalize_digits(post('login'));
        $password = (string)($_POST['password'] ?? '');
        if ($login === '' || $password === '') {
            fail_with('نام کاربری/موبایل و رمز عبور را وارد کنید.', '/login');
        }
        try {
            $user = \Auth::attempt($login, $password);
        } catch (\RuntimeException $e) {
            fail_with($e->getMessage(), '/login');
        }
        if (!$user) {
            fail_with('نام کاربری یا رمز عبور نادرست است.', '/login');
        }
        audit_log('login_success', 'user', (int)$user['id'], 'ورود موفق');
        redirect('/panel');
    }

    public function logout(): void
    {
        $u = current_user();
        if ($u) audit_log('logout', 'user', (int)$u['id'], 'خروج از سامانه');
        \Auth::logout();
        flash_set('success', 'با موفقیت خارج شدید.');
        redirect('/login');
    }
}
