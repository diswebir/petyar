<?php
declare(strict_types=1);

namespace App\Modules\Auth;

use App\Core\Controller;
use App\Core\Response;
use App\Core\Validator;

final class AuthController extends Controller
{
    public function showLogin(array $params): Response
    {
        $auth = $this->ctx->auth;
        if ($auth !== null && $auth->check()) {
            return $this->redirect($auth->mustChangePassword() ? '/change-password' : $auth->homePath());
        }
        $this->shareCommon();
        return Response::html(\App\Core\View::render('auth/login', [
            'clinicName' => $this->ctx->settings?->string('clinic.name', 'پتیار') ?? 'پتیار',
            'brandName' => $this->ctx->settings?->string('brand.name', 'پتیار') ?? 'پتیار',
            'primaryColor' => $this->ctx->settings?->string('brand.primary_color', '#0F766E') ?? '#0F766E',
            'logoUrl' => $this->ctx->settings?->string('brand.logo_path', '') ?? '',
        ], 'guest'));
    }

    public function login(array $params): Response
    {
        $identifier = $this->str('identifier', 120);
        $password = (string)($this->ctx->request->body['password'] ?? '');
        $v = (new Validator($this->ctx->request->body))
            ->required('identifier', 'نام کاربری یا موبایل')
            ->required('password', 'رمز عبور');
        if ($v->fails()) {
            return $this->backWithErrors($v, '/login');
        }
        $service = new AuthService($this->ctx->pdo);
        $result = $service->attempt($identifier, $password, $this->ctx->request->ip());
        if ($result['user'] === null) {
            $this->ctx->logger?->log('auth', 'auth', 'login.failed', 'تلاش ورود ناموفق', 'failed', 'warning');
            $this->ctx->session?->flash('error', $result['error'] ?? 'ورود ناموفق بود.');
            $this->ctx->session?->flash('old', ['identifier' => $identifier]);
            return $this->redirect('/login');
        }
        $user = $result['user'];
        $this->ctx->session?->login((int)$user['id']);
        $this->ctx->logger?->log('auth', 'auth', 'login.success', 'ورود موفق به سامانه');
        if ((int)($user['must_change_password'] ?? 0) === 1) {
            return $this->redirect('/change-password');
        }
        // Route by role (fresh Auth needed for roles).
        $fresh = new \App\Core\Auth($this->ctx->pdo, $this->ctx->session);
        return $this->redirect($fresh->homePath());
    }

    public function logout(array $params): Response
    {
        $this->ctx->logger?->log('auth', 'auth', 'logout', 'خروج از سامانه');
        $this->ctx->session?->destroy();
        return $this->redirect('/login');
    }

    public function showChangePassword(array $params): Response
    {
        $this->shareCommon();
        return Response::html(\App\Core\View::render('auth/change-password', [], 'guest'));
    }

    public function changePassword(array $params): Response
    {
        $auth = $this->ctx->auth;
        $user = $auth?->user();
        if ($user === null) {
            return $this->redirect('/login');
        }
        $current = (string)($this->ctx->request->body['current_password'] ?? '');
        $new = (string)($this->ctx->request->body['new_password'] ?? '');
        $confirm = (string)($this->ctx->request->body['new_password_confirmation'] ?? '');
        $v = new Validator($this->ctx->request->body);
        if (!password_verify($current, (string)$user['password'])) {
            $v->fail('current_password', 'رمز عبور فعلی نادرست است.');
        }
        if (strlen($new) < 10 || preg_match('/[A-Za-z]/', $new) !== 1 || preg_match('/\d/', $new) !== 1) {
            $v->fail('new_password', 'رمز جدید باید حداقل ۱۰ نویسه و شامل حرف و عدد باشد.');
        }
        if ($new !== $confirm) {
            $v->fail('new_password_confirmation', 'تکرار رمز جدید مطابقت ندارد.');
        }
        if ($v->fails()) {
            return $this->backWithErrors($v, '/change-password');
        }
        $stmt = $this->ctx->pdo->prepare('UPDATE users SET password = ?, must_change_password = 0, updated_at = ? WHERE id = ?');
        $stmt->execute([password_hash($new, PASSWORD_DEFAULT), date('Y-m-d H:i:s'), (int)$user['id']]);
        $this->ctx->logger?->log('auth', 'auth', 'password.changed', 'تغییر رمز عبور');
        $fresh = new \App\Core\Auth($this->ctx->pdo, $this->ctx->session);
        $this->ctx->session?->flash('success', 'رمز عبور با موفقیت تغییر کرد.');
        return $this->redirect($fresh->homePath());
    }
}
