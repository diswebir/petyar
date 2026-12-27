<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Session-based authentication + RBAC (default-deny).
 */
final class Auth
{
    private ?array $user = null;
    private bool $loaded = false;
    /** @var array<int,string>|null */
    private ?array $roles = null;
    /** @var array<int,string>|null */
    private ?array $permissions = null;

    public function __construct(
        private Database $db,
        private Session $session,
        private array $config
    ) {
    }

    /** Reset in-memory state (useful for long-running processes and tests). */
    public function flush(): void
    {
        $this->user = null;
        $this->loaded = false;
        $this->roles = null;
        $this->permissions = null;
    }

    /** @return array<string,mixed>|null */
    public function user(): ?array
    {
        if ($this->loaded) {
            return $this->user;
        }

        $this->loaded = true;
        $userId = $this->session->userId();

        if ($userId === null) {
            return null;
        }

        $row = $this->db->first(
            'SELECT * FROM users WHERE id = ? AND is_active = 1 AND deleted_at IS NULL',
            [$userId]
        );

        if ($row === null) {
            $this->session->logoutUser();

            return null;
        }

        return $this->user = $row;
    }

    public function check(): bool
    {
        return $this->user() !== null;
    }

    public function id(): ?int
    {
        $user = $this->user();

        return $user === null ? null : (int) $user['id'];
    }

    public function name(): string
    {
        return (string) ($this->user()['full_name'] ?? '');
    }

    /** @return array<int,string> */
    public function roles(): array
    {
        if ($this->roles !== null) {
            return $this->roles;
        }

        $userId = $this->id();
        if ($userId === null) {
            return $this->roles = [];
        }

        $rows = $this->db->select(
            'SELECT r.slug FROM roles r INNER JOIN user_role ur ON ur.role_id = r.id WHERE ur.user_id = ? ORDER BY r.id',
            [$userId]
        );

        return $this->roles = array_map(static fn (array $row): string => (string) $row['slug'], $rows);
    }

    public function hasRole(string $role): bool
    {
        return in_array($role, $this->roles(), true);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isDoctor(): bool
    {
        return $this->hasRole('doctor');
    }

    public function isCustomer(): bool
    {
        return $this->hasRole('customer');
    }

    /** @return array<int,string> */
    public function permissions(): array
    {
        if ($this->permissions !== null) {
            return $this->permissions;
        }

        $userId = $this->id();
        if ($userId === null) {
            return $this->permissions = [];
        }

        $rows = $this->db->select(
            'SELECT DISTINCT p.slug
             FROM permissions p
             INNER JOIN role_permission rp ON rp.permission_id = p.id
             INNER JOIN user_role ur ON ur.role_id = rp.role_id
             WHERE ur.user_id = ?',
            [$userId]
        );

        return $this->permissions = array_map(static fn (array $row): string => (string) $row['slug'], $rows);
    }

    public function can(string $permission): bool
    {
        if (!$this->check()) {
            return false;
        }

        return in_array($permission, $this->permissions(), true);
    }

    /** @param array<int,string> $permissions */
    public function canAny(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->can($permission)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array{ok:bool,error?:string,user?:array<string,mixed>}
     */
    public function attempt(string $identifier, string $password, string $ip, string $userAgent = ''): array
    {
        $identifier = trim($identifier);
        $normalizedMobile = self::normalizeMobile($identifier);
        $lookup = $normalizedMobile ?? $identifier;

        if ($this->tooManyAttempts($lookup, $ip)) {
            return ['ok' => false, 'error' => 'too_many'];
        }

        $user = $this->db->first(
            'SELECT * FROM users
             WHERE deleted_at IS NULL AND is_active = 1 AND (mobile = ? OR username = ?)
             LIMIT 1',
            [$lookup, $identifier]
        );

        if ($user === null || !password_verify($password, (string) $user['password'])) {
            $this->recordAttempt($lookup, $ip, $userAgent, false, $user === null ? 'unknown_user' : 'bad_password', $user['id'] ?? null);

            return ['ok' => false, 'error' => 'invalid_credentials'];
        }

        if (password_needs_rehash((string) $user['password'], PASSWORD_BCRYPT, ['cost' => $this->hashCost()])) {
            $this->db->update('users', [
                'password' => $this->hashPassword($password),
                'updated_at' => gmdate('Y-m-d H:i:s'),
            ], ['id' => (int) $user['id']]);
        }

        $this->recordAttempt($lookup, $ip, $userAgent, true, null, (int) $user['id']);
        $this->login($user, $ip);

        return ['ok' => true, 'user' => $user];
    }

    /** @param array<string,mixed> $user */
    public function login(array $user, ?string $ip = null): void
    {
        $this->session->regenerate();
        $this->session->loginUser((int) $user['id']);
        $this->session->set('role_hint', null);
        $this->db->update('users', [
            'last_login_at' => gmdate('Y-m-d H:i:s'),
            'last_login_ip' => $ip ?? '0.0.0.0',
        ], ['id' => (int) $user['id']]);

        $this->flush();
        $this->user = array_merge($user, ['last_login_at' => gmdate('Y-m-d H:i:s')]);
        $this->loaded = true;
    }

    public function logout(): void
    {
        $this->session->destroy();
        $this->flush();
    }

    public function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => $this->hashCost()]);
    }

    public function tooManyAttempts(string $identifier, string $ip): bool
    {
        $window = (int) $this->config['lockout_minutes'];
        $max = (int) $this->config['max_login_attempts'];
        $since = gmdate('Y-m-d H:i:s', time() - ($window * 60));

        $count = (int) $this->db->scalar(
            'SELECT COUNT(*) FROM login_attempts
             WHERE successful = 0 AND attempted_at >= ? AND (identifier = ? OR ip_address = ?)',
            [$since, $identifier, $ip]
        );

        return $count >= $max;
    }

    public function recordAttempt(
        string $identifier,
        string $ip,
        string $userAgent,
        bool $successful,
        ?string $reason = null,
        int|string|null $userId = null
    ): void {
        $this->db->insert('login_attempts', [
            'identifier' => mb_substr($identifier, 0, 150),
            'user_id' => $userId === null ? null : (int) $userId,
            'ip_address' => mb_substr($ip, 0, 45),
            'user_agent' => mb_substr($userAgent, 0, 255),
            'successful' => $successful ? 1 : 0,
            'failure_reason' => $reason,
            'attempted_at' => gmdate('Y-m-d H:i:s'),
        ]);
    }

    public static function normalizeMobile(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $digits = strtr(trim($value), [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
            ' ' => '', '-' => '', '(' => '', ')' => '',
        ]);

        if (str_starts_with($digits, '+98')) {
            $digits = '0' . substr($digits, 3);
        } elseif (str_starts_with($digits, '0098')) {
            $digits = '0' . substr($digits, 4);
        } elseif (str_starts_with($digits, '98') && strlen($digits) === 12) {
            $digits = '0' . substr($digits, 2);
        }

        return preg_match('/^09\d{9}$/', $digits) === 1 ? $digits : null;
    }

    private function hashCost(): int
    {
        return max(4, (int) ($this->config['hash_cost'] ?? 12));
    }
}
