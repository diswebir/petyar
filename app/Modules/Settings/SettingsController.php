<?php
declare(strict_types=1);

namespace App\Modules\Settings;

use App\Core\Controller;
use App\Core\FileService;
use App\Core\Response;
use App\Modules\Core\CodeGenerator;
use App\Modules\Monitoring\MonitoringService;

final class SettingsController extends Controller
{
    public function index(array $params): Response
    {
        $health = (new MonitoringService($this->ctx->pdo))->health();
        return $this->view('admin/settings/index', [
            'settings' => $this->ctx->settings->allRaw(),
            'health' => $health,
        ]);
    }

    public function update(array $params): Response
    {
        $body = $this->ctx->request->body;
        $actorId = (int)$this->ctx->auth->id();
        // HTML input names use underscores (PHP mangles '.' in $_POST keys); map to dotted setting keys.
        // [inputName => [settingKey, group, type, isPublic]]
        $simple = [
            'clinic_name' => ['clinic.name', 'clinic', 'string', true],
            'clinic_phone' => ['clinic.phone', 'clinic', 'string', true],
            'clinic_address' => ['clinic.address', 'clinic', 'string', true],
            'clinic_email' => ['clinic.email', 'clinic', 'string', true],
            'brand_name' => ['brand.name', 'brand', 'string', true],
            'brand_primary_color' => ['brand.primary_color', 'brand', 'color', true],
            'pet_max_unvisited_per_customer' => ['pet.max_unvisited_per_customer', 'pet', 'integer', false],
            'booking_pending_expiry_hours' => ['booking.pending_expiry_hours', 'booking', 'integer', false],
            'booking_min_notice_minutes' => ['booking.min_notice_minutes', 'booking', 'integer', false],
            'booking_customer_cancel_lead_hours' => ['booking.customer_cancel_lead_hours', 'booking', 'integer', false],
            'booking_max_daily_per_customer' => ['booking.max_daily_per_customer', 'booking', 'integer', false],
            'booking_max_weekly_per_customer' => ['booking.max_weekly_per_customer', 'booking', 'integer', false],
            'booking_max_active_per_customer' => ['booking.max_active_per_customer', 'booking', 'integer', false],
            'backup_schedule' => ['backup.schedule', 'backup', 'string', false],
            'backup_time' => ['backup.time', 'backup', 'string', false],
            'backup_retention_days' => ['backup.retention_days', 'backup', 'integer', false],
            'backup_max_retained' => ['backup.max_retained', 'backup', 'integer', false],
        ];
        foreach ($simple as $input => [$key, $group, $type, $isPublic]) {
            if (!array_key_exists($input, $body)) {
                continue;
            }
            $value = trim((string)$body[$input]);
            $this->ctx->settings->set($key, $group, $value, $type, $actorId, $isPublic);
        }
        // Checkboxes
        $this->ctx->settings->set('booking.allow_non_assigned_doctor', 'booking', isset($body['booking_allow_non_assigned']) ? 'true' : 'false', 'boolean', $actorId);
        $this->ctx->settings->set('calendar.use_persian_digits', 'calendar', isset($body['calendar_persian_digits']) ? 'true' : 'false', 'boolean', $actorId);
        $this->ctx->settings->set('security.admin_ip_whitelist_enabled', 'security', isset($body['admin_ip_whitelist_enabled']) ? 'true' : 'false', 'boolean', $actorId);
        if (isset($body['admin_ip_whitelist'])) {
            $ips = array_values(array_filter(array_map('trim', preg_split('/[\s,]+/', (string)$body['admin_ip_whitelist']) ?: [])));
            $this->ctx->settings->set('security.admin_ip_whitelist', 'security', (string)json_encode($ips), 'json', $actorId);
        }
        $this->ctx->settings->set('backup.enabled', 'backup', isset($body['backup_enabled']) ? 'true' : 'false', 'boolean', $actorId);
        // Messenger delivery (tokens are secrets: blank input keeps the stored value)
        $this->ctx->settings->set('backup.telegram_enabled', 'backup', isset($body['backup_telegram_enabled']) ? 'true' : 'false', 'boolean', $actorId);
        $this->ctx->settings->set('backup.bale_enabled', 'backup', isset($body['backup_bale_enabled']) ? 'true' : 'false', 'boolean', $actorId);
        foreach ([
            'backup_telegram_bot_token' => 'backup.telegram_bot_token',
            'backup_telegram_chat_id' => 'backup.telegram_chat_id',
            'backup_bale_bot_token' => 'backup.bale_bot_token',
            'backup_bale_chat_id' => 'backup.bale_chat_id',
        ] as $input => $key) {
            $v = trim((string)($body[$input] ?? ''));
            if ($v !== '') {
                $this->ctx->settings->set($key, 'backup', $v, 'string', $actorId, false);
            }
        }
        if (isset($body['backup_messenger_max_mb']) && trim((string)$body['backup_messenger_max_mb']) !== '') {
            $this->ctx->settings->set('backup.messenger_max_mb', 'backup', (string)max(1, (int)$body['backup_messenger_max_mb']), 'integer', $actorId, false);
        }
        // Logo upload (public branding)
        $file = $this->ctx->request->files['logo'] ?? null;
        if (is_array($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $service = new FileService($this->ctx->pdo, $this->ctx->corePath, $this->ctx->publicPath);
                $stored = $service->store($file, 'branding', 'branding', null, $actorId, true);
                $this->ctx->settings->set('brand.logo_path', 'brand', 'branding/' . basename((string)$stored['relative_path']), 'file', $actorId, true);
            } catch (\Throwable $e) {
                return $this->backWithError('آپلود لوگو انجام نشد: ' . $e->getMessage(), '/admin/settings');
            }
        }
        $this->ctx->logger?->audit('setting_changed', 'settings', 0, [], ['keys' => array_column($simple, 0)]);
        $this->ctx->logger?->log('activity', 'settings', 'settings.updated', 'به‌روزرسانی تنظیمات سامانه');
        return $this->withSuccess($this->redirect('/admin/settings'), 'تنظیمات ذخیره شد.');
    }

    // ---------- Users ----------
    public function users(array $params): Response
    {
        $search = $this->q('search');
        $sql = 'SELECT u.*, GROUP_CONCAT(r.slug) AS role_slugs FROM users u
                LEFT JOIN user_role ur ON ur.user_id = u.id LEFT JOIN roles r ON r.id = ur.role_id
                WHERE u.deleted_at IS NULL';
        $paramsArr = [];
        if ($search !== '') {
            $sql .= ' AND (u.full_name LIKE ? OR u.mobile LIKE ? OR u.username LIKE ?)';
            $like = '%' . $search . '%';
            array_push($paramsArr, $like, $like, $like);
        }
        $sql .= ' GROUP BY u.id ORDER BY u.id DESC LIMIT 200';
        $stmt = $this->ctx->pdo->prepare($sql);
        $stmt->execute($paramsArr);
        return $this->view('admin/users/index', ['users' => $stmt->fetchAll(), 'search' => $search]);
    }

    public function resetPassword(array $params): Response
    {
        $userId = (int)$params['id'];
        $stmt = $this->ctx->pdo->prepare('SELECT full_name FROM users WHERE id = ? AND deleted_at IS NULL');
        $stmt->execute([$userId]);
        if ($stmt->fetch() === false) {
            return $this->abort(404, 'کاربر یافت نشد.');
        }
        $temp = bin2hex(random_bytes(6)) . 'Aa1';
        $this->ctx->pdo->prepare('UPDATE users SET password = ?, must_change_password = 1, updated_at = ? WHERE id = ?')
            ->execute([password_hash($temp, PASSWORD_DEFAULT), date('Y-m-d H:i:s'), $userId]);
        $this->ctx->session?->destroyOtherSessions($userId);
        $this->ctx->logger?->log('auth', 'users', 'password.reset', 'بازنشانی رمز عبور کاربر', 'success', 'warning', [], 'user', $userId);
        $this->ctx->logger?->audit('permission_changed', 'user', $userId, [], ['event' => 'password_reset']);
        // Show temp password once via flash (admin must hand it to the user securely).
        $this->ctx->session?->flash('success', 'رمز موقت کاربر: ' . $temp . ' — آن را امن منتقل کنید؛ کاربر در ورود بعدی مجبور به تغییر است.');
        return $this->redirect('/admin/users');
    }

    public function toggleUserActive(array $params): Response
    {
        $userId = (int)$params['id'];
        if ($userId === (int)$this->ctx->auth->id()) {
            return $this->backWithError('نمی‌توانید حساب خودتان را غیرفعال کنید.', '/admin/users');
        }
        $stmt = $this->ctx->pdo->prepare('SELECT is_active FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $current = $stmt->fetchColumn();
        if ($current === false) {
            return $this->abort(404, 'کاربر یافت نشد.');
        }
        $this->ctx->pdo->prepare('UPDATE users SET is_active = ?, updated_at = ? WHERE id = ?')
            ->execute([(int)$current === 1 ? 0 : 1, date('Y-m-d H:i:s'), $userId]);
        return $this->withSuccess($this->redirect('/admin/users'), 'وضعیت کاربر به‌روز شد.');
    }

    // ---------- Roles ----------
    public function roles(array $params): Response
    {
        $roles = $this->ctx->pdo->query('SELECT * FROM roles ORDER BY id')->fetchAll();
        $permissions = $this->ctx->pdo->query('SELECT * FROM permissions ORDER BY module, slug')->fetchAll();
        $matrix = [];
        foreach ($roles as $role) {
            $stmt = $this->ctx->pdo->prepare('SELECT permission_id FROM role_permission WHERE role_id = ?');
            $stmt->execute([(int)$role['id']]);
            $matrix[(int)$role['id']] = array_map('intval', array_column($stmt->fetchAll(), 'permission_id'));
        }
        return $this->view('admin/roles/index', ['roles' => $roles, 'permissions' => $permissions, 'matrix' => $matrix]);
    }

    public function updateRolePermissions(array $params): Response
    {
        $roleId = (int)$params['id'];
        $stmt = $this->ctx->pdo->prepare('SELECT * FROM roles WHERE id = ?');
        $stmt->execute([$roleId]);
        $role = $stmt->fetch();
        if ($role === false) {
            return $this->abort(404, 'نقش یافت نشد.');
        }
        $selected = array_map('intval', (array)($this->ctx->request->body['permissions'] ?? []));
        // Lock admin roles.view/edit/configure against accidental removal (anti-lockout).
        if ($role['slug'] === 'admin') {
            $locked = $this->ctx->pdo->query("SELECT id FROM permissions WHERE slug IN ('roles.view','roles.edit','roles.configure','settings.view','settings.edit')")->fetchAll(PDO::FETCH_COLUMN);
            $selected = array_values(array_unique(array_merge($selected, array_map('intval', $locked))));
        }
        $this->ctx->pdo->prepare('DELETE FROM role_permission WHERE role_id = ?')->execute([$roleId]);
        $ins = $this->ctx->pdo->prepare('INSERT INTO role_permission (role_id, permission_id) VALUES (?, ?)');
        foreach ($selected as $pid) {
            $ins->execute([$roleId, $pid]);
        }
        $this->ctx->logger?->audit('permission_changed', 'role', $roleId, [], ['permissions_count' => count($selected)]);
        return $this->withSuccess($this->redirect('/admin/roles'), 'مجوزهای نقش «' . $role['name_fa'] . '» به‌روز شد.');
    }
}
