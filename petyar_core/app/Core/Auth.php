<?php
class Auth
{
    public static function attempt(string $login, string $password): ?array
    {
        $login = normalize_digits(trim($login));
        $pdo = db();
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $fails = 0;
        try {
            if (Database::isMysql($pdo)) {
                $stmt = $pdo->prepare("SELECT COUNT(*) c FROM login_attempts WHERE login=? AND successful=0 AND created_at >= DATE_SUB(NOW(), INTERVAL 15 MINUTE)");
            } else {
                $stmt = $pdo->prepare("SELECT COUNT(*) c FROM login_attempts WHERE login=? AND successful=0 AND created_at >= datetime('now','-15 minutes')");
            }
            $stmt->execute([$login]);
            $fails = (int)($stmt->fetch()['c'] ?? 0);
        } catch (Throwable $e) { $fails = 0; }
        return self::doAttempt($pdo, $login, $password, $ip, $fails);
    }

    public static function isThrottled(string $login): bool
    {
        $login = normalize_digits(trim($login));
        try {
            $pdo = db();
            if (Database::isMysql($pdo)) {
                $stmt = $pdo->prepare("SELECT COUNT(*) c FROM login_attempts WHERE login=? AND successful=0 AND created_at >= DATE_SUB(NOW(), INTERVAL 15 MINUTE)");
            } else {
                $stmt = $pdo->prepare("SELECT COUNT(*) c FROM login_attempts WHERE login=? AND successful=0 AND created_at >= datetime('now','-15 minutes')");
            }
            $stmt->execute([$login]);
            return (int)($stmt->fetch()['c'] ?? 0) >= 5;
        } catch (Throwable $e) { return false; }
    }

    private static function doAttempt(PDO $pdo, string $login, string $password, string $ip, int $fails): ?array
    {
        if ($fails >= 5) {
            throw new RuntimeException('تعداد تلاش‌های ناموفق بیش از حد مجاز است. ۱۵ دقیقه دیگر دوباره تلاش کنید.');
        }
        if ($login === '' || $password === '') return null;

        $stmt = $pdo->prepare(
            "SELECT u.*, r.name AS role_name FROM users u JOIN roles r ON r.id=u.role_id
             WHERE (u.username=? OR u.mobile=?) AND u.status='active' LIMIT 1"
        );
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();

        $ok = $user && password_verify($password, $user['password_hash']);
        try {
            $ins = $pdo->prepare("INSERT INTO login_attempts (login, ip_address, successful) VALUES (?,?,?)");
            $ins->execute([$login, $ip, $ok ? 1 : 0]);
        } catch (Throwable $e) {}

        if (!$ok || !$user) return null;

        $perms = [];
        $ps = $pdo->prepare("SELECT p.name FROM permissions p JOIN role_permissions rp ON rp.permission_id=p.id WHERE rp.role_id=?");
        $ps->execute([(int)$user['role_id']]);
        foreach ($ps->fetchAll() as $r) $perms[] = $r['name'];

        try {
            $pdo->prepare("UPDATE users SET last_login_at=" . (Database::isMysql($pdo) ? "NOW()" : "datetime('now')") . " WHERE id=?")
                ->execute([(int)$user['id']]);
        } catch (Throwable $e) {}

        if (session_status() === PHP_SESSION_ACTIVE && !headers_sent()) @session_regenerate_id(true);
        unset($user['password_hash']);
        $user['permissions'] = $perms;
        $_SESSION['user'] = $user;
        return $user;
    }

    public static function logout(): void
    {
        unset($_SESSION['user']);
        if (session_status() === PHP_SESSION_ACTIVE && !headers_sent()) @session_regenerate_id(true);
    }
}
