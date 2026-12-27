<?php
declare(strict_types=1);

namespace App\Modules\Auth;

use PDO;

/** Login by normalized mobile or username + password, with attempt lockout (5 failures / 15 min per identifier+IP). */
final class AuthService
{
    public const MAX_FAILURES = 5;
    public const WINDOW_MINUTES = 15;

    public function __construct(private PDO $pdo) {}

    /**
     * @return array{user: array<string,mixed>|null, error: ?string}
     */
    public function attempt(string $identifier, string $password, string $ip): array
    {
        $identifier = trim($identifier);
        if ($this->isLocked($identifier, $ip)) {
            $this->record(null, $identifier, $ip, false, 'locked');
            return ['user' => null, 'error' => 'تلاش‌های ورود بیش از حد مجاز است؛ ۱۵ دقیقه دیگر دوباره تلاش کنید.'];
        }
        $mobile = normalize_mobile($identifier);
        $user = null;
        if ($mobile !== null) {
            $stmt = $this->pdo->prepare('SELECT * FROM users WHERE mobile = ? AND deleted_at IS NULL');
            $stmt->execute([$mobile]);
            $user = $stmt->fetch() ?: null;
        }
        if ($user === null && $identifier !== '') {
            $stmt = $this->pdo->prepare('SELECT * FROM users WHERE LOWER(username) = LOWER(?) AND deleted_at IS NULL');
            $stmt->execute([$identifier]);
            $user = $stmt->fetch() ?: null;
        }
        if ($user === null) {
            $this->record(null, $identifier, $ip, false, 'bad_credentials');
            return ['user' => null, 'error' => 'نام کاربری/موبایل یا رمز عبور نادرست است.'];
        }
        if ((int)$user['is_active'] !== 1) {
            $this->record((int)$user['id'], $identifier, $ip, false, 'inactive');
            return ['user' => null, 'error' => 'حساب کاربری غیرفعال است؛ با مدیر سامانه تماس بگیرید.'];
        }
        if (!password_verify($password, (string)$user['password'])) {
            $this->record((int)$user['id'], $identifier, $ip, false, 'bad_password');
            return ['user' => null, 'error' => 'نام کاربری/موبایل یا رمز عبور نادرست است.'];
        }
        $this->record((int)$user['id'], $identifier, $ip, true, null);
        $now = date('Y-m-d H:i:s');
        $up = $this->pdo->prepare('UPDATE users SET last_login_at = ?, last_login_ip = ?, updated_at = ? WHERE id = ?');
        $up->execute([$now, $ip, $now, (int)$user['id']]);
        if (password_needs_rehash((string)$user['password'], PASSWORD_DEFAULT)) {
            $re = $this->pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
            $re->execute([password_hash($password, PASSWORD_DEFAULT), (int)$user['id']]);
        }
        return ['user' => $user, 'error' => null];
    }

    public function isLocked(string $identifier, string $ip): bool
    {
        $since = date('Y-m-d H:i:s', time() - self::WINDOW_MINUTES * 60);
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM login_attempts WHERE identifier = ? AND ip_address = ? AND was_successful = 0 AND attempted_at >= ?'
        );
        $stmt->execute([$identifier, $ip, $since]);
        // Also lock by normalized identifier variants (mobile with/without formatting).
        $count = (int)$stmt->fetchColumn();
        $mobile = normalize_mobile($identifier);
        if ($mobile !== null && $mobile !== $identifier) {
            $stmt->execute([$mobile, $ip, $since]);
            $count = max($count, (int)$stmt->fetchColumn());
        }
        return $count >= self::MAX_FAILURES;
    }

    private function record(?int $userId, string $identifier, string $ip, bool $ok, ?string $reason): void
    {
        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO login_attempts (user_id, identifier, ip_address, was_successful, failure_reason, attempted_at) VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$userId, mb_substr($identifier, 0, 120), $ip, $ok ? 1 : 0, $reason, date('Y-m-d H:i:s')]);
        } catch (\Throwable) {
        }
    }

    public function clearOldAttempts(int $days = 30): int
    {
        $stmt = $this->pdo->prepare('DELETE FROM login_attempts WHERE attempted_at < ?');
        $stmt->execute([date('Y-m-d H:i:s', time() - $days * 86400)]);
        return $stmt->rowCount();
    }
}
