<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;

final class AuthController extends Controller
{
    public function showLogin(Request $request): Response
    {
        $installedNow = $request->query['installed'] ?? null;

        return $this->view('auth/login', [
            'installedNow' => $installedNow === '1',
            'clinicName' => (string) setting('clinic_name', 'کلینیک دامپزشکی'),
            'brandName' => (string) setting('brand_name', 'پتیار'),
        ], 'layouts/plain');
    }

    public function login(Request $request): Response
    {
        $validator = Validator::make($request->only(['identifier', 'password']), [
            'identifier' => 'required|string|max:190',
            'password' => 'required|string|max:190',
        ]);

        if ($validator->fails()) {
            $this->app->session()->flashErrors($validator->errors());
            $this->app->session()->setOld($request->only(['identifier']));
            $this->app->session()->flash('error', 'شناسه ورود و رمز عبور را کامل وارد کنید.');

            return $this->redirect('/login');
        }

        $result = $this->app->auth()->attempt(
            $request->string('identifier'),
            $request->string('password'),
            $request->ip(),
            (string) $request->header('User-Agent')
        );

        if (!$result['ok']) {
            $this->app->session()->setOld($request->only(['identifier']));
            $this->app->session()->flash(
                'error',
                ($result['error'] ?? '') === 'too_many'
                    ? 'تعداد تلاش‌های ناموفق بیش از حد مجاز است. چند دقیقه دیگر دوباره تلاش کنید.'
                    : 'شناسه ورود یا رمز عبور نادرست است.'
            );

            return $this->redirect('/login');
        }

        return $this->redirect(home_path());
    }

    public function logout(Request $request): Response
    {
        $this->app->auth()->logout();

        return $this->redirect('/login');
    }
}
