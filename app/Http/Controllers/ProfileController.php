<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;

final class ProfileController extends Controller
{
    public function edit(Request $request): Response
    {
        return $this->view('profile/edit', [
            'user' => $this->app->auth()->user(),
            'roles' => $this->app->auth()->roles(),
        ]);
    }

    public function update(Request $request): Response
    {
        $data = $this->validate($request, [
            'full_name' => 'required|string|max:150',
            'current_password' => 'nullable|string|max:190',
            'password' => 'nullable|string|password:8|confirmed',
        ], '/profile');

        if ($data instanceof Response) {
            return $data;
        }

        $user = $this->app->auth()->user();
        $db = $this->app->db();

        $update = [
            'full_name' => (string) $data['full_name'],
            'updated_at' => gmdate('Y-m-d H:i:s'),
        ];

        if (!empty($data['password'])) {
            $current = (string) $request->string('current_password');
            if ($current === '' || !password_verify($current, (string) $user['password'])) {
                return $this->redirectWithErrors('/profile', ['current_password' => 'رمز عبور فعلی نادرست است.'], 'تغییر رمز عبور انجام نشد.');
            }

            $update['password'] = $this->app->auth()->hashPassword((string) $data['password']);
            $update['must_change_password'] = 0;
        }

        $db->update('users', $update, ['id' => (int) $user['id']]);
        $this->app->auth()->flush();

        return $this->redirectWithSuccess('/profile', 'اطلاعات حساب کاربری به‌روزرسانی شد.');
    }
}
