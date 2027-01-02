<?php
declare(strict_types=1);

namespace App\Core;

use PDO;

/** Current user + RBAC (Default-Deny) helpers. */
final class Auth
{
    /** @var array<string,mixed>|null */
    private ?array $user = null;
    /** @var list<string> */
    private array $roles = [];
    /** @var array<string,bool> slug => true */
    private array $permissions = [];

    public function __construct(private PDO $pdo, private ?Session $session)
    {
        $this->load();
    }

    private function load(): void
    {
        $uid = $this->session?->userId;
        if ($uid === null || $uid <= 0) {
            return;
        }
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE id = ? AND deleted_at IS NULL');
        $stmt->execute([$uid]);
        $row = $stmt->fetch();
        if ($row === false || (int)$row['is_active'] !== 1) {
            $this->session?->destroy();
            return;
        }
        $this->user = $row;
        $stmt = $this->pdo->prepare(
            'SELECT r.slug FROM user_role ur JOIN roles r ON r.id = ur.role_id WHERE ur.user_id = ?'
        );
        $stmt->execute([$uid]);
        $this->roles = array_column($stmt->fetchAll(), 'slug');
        $stmt = $this->pdo->prepare(
            'SELECT DISTINCT p.slug FROM user_role ur
             JOIN role_permission rp ON rp.role_id = ur.role_id
             JOIN permissions p ON p.id = rp.permission_id
             WHERE ur.user_id = ?'
        );
        $stmt->execute([$uid]);
        foreach ($stmt->fetchAll() as $r) {
            $this->permissions[(string)$r['slug']] = true;
        }
    }

    public function check(): bool
    {
        return $this->user !== null;
    }

    /** @return array<string,mixed>|null */
    public function user(): ?array
    {
        return $this->user;
    }

    public function id(): ?int
    {
        return $this->user === null ? null : (int)$this->user['id'];
    }

    /** @return list<string> */
    public function roles(): array
    {
        return $this->roles;
    }

    public function hasRole(string $slug): bool
    {
        return in_array($slug, $this->roles, true);
    }

    public function can(string $permissionSlug): bool
    {
        return isset($this->permissions[$permissionSlug]);
    }

    /** @return array<string,bool> */
    public function permissionMap(): array
    {
        return $this->permissions;
    }

    public function mustChangePassword(): bool
    {
        return $this->user !== null && (int)($this->user['must_change_password'] ?? 0) === 1;
    }

    /** Customer profile id for a customer user (null otherwise). */
    public function customerId(): ?int
    {
        if ($this->user === null) {
            return null;
        }
        $stmt = $this->pdo->prepare('SELECT id FROM customers WHERE user_id = ? AND deleted_at IS NULL');
        $stmt->execute([(int)$this->user['id']]);
        $v = $stmt->fetchColumn();
        return $v === false ? null : (int)$v;
    }

    /** Doctor profile id for a doctor user (null otherwise). */
    public function doctorId(): ?int
    {
        if ($this->user === null) {
            return null;
        }
        $stmt = $this->pdo->prepare('SELECT id FROM doctors WHERE user_id = ? AND deleted_at IS NULL');
        $stmt->execute([(int)$this->user['id']]);
        $v = $stmt->fetchColumn();
        return $v === false ? null : (int)$v;
    }

    public function homePath(): string
    {
        if ($this->hasRole('admin')) {
            return '/admin/dashboard';
        }
        if ($this->hasRole('doctor')) {
            return '/doctor/dashboard';
        }
        if ($this->hasRole('customer')) {
            return '/customer/dashboard';
        }
        return '/login';
    }
}
