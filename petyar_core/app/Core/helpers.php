<?php
// Global helpers (loaded by bootstrap.php)

function e($v): string
{
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

function normalize_digits($s): string
{
    $s = (string)$s;
    $map = [
        '۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9',
        '٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9',
    ];
    return strtr($s, $map);
}

function fa_digits($s): string
{
    $map = ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹'];
    return strtr((string)$s, $map);
}

function base_path(): string
{
    static $bp = null;
    if ($bp !== null) return $bp;
    $env = getenv('PETYAR_BASE_PATH');
    if ($env !== false && $env !== '') { $bp = rtrim($env, '/'); return $bp; }
    $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    if (basename($script) !== 'index.php') { $bp = ''; return $bp; } // dev router / CLI
    $dir = rtrim(dirname($script), '/');
    $bp = ($dir === '.' || $dir === '/') ? '' : $dir;
    return $bp;
}

function url(string $path): string
{
    if ($path === '' || $path === '/') return base_path() . '/';
    return base_path() . '/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function post(string $key, $default = '')
{
    $v = $_POST[$key] ?? $default;
    return is_string($v) ? trim($v) : $v;
}

function get_param(string $key, $default = '')
{
    $v = $_GET[$key] ?? $default;
    return is_string($v) ? trim($v) : $v;
}

function db(): PDO
{
    static $pdo = null;
    if (!empty($GLOBALS['_petyar_pdo'])) return $GLOBALS['_petyar_pdo'];
    if ($pdo instanceof PDO) return $pdo;
    $cfg = Config::load();
    if (!$cfg || empty($cfg['db'])) {
        throw new RuntimeException('Database is not configured. Run the installer.');
    }
    $pdo = Database::connect($cfg['db']);
    return $pdo;
}

// Override the shared PDO (used by tests / demo seed).
function db_set(PDO $pdo): void
{
    $GLOBALS['_petyar_pdo'] = $pdo;
}

function setting_all(): array
{
    static $cache = null;
    if ($cache !== null) return $cache;
    $cache = [];
    try {
        if (Config::isInstalled() || !empty($GLOBALS['_petyar_pdo'])) {
            foreach (db()->query("SELECT `key`,`value` FROM settings") as $r) {
                $cache[$r['key']] = $r['value'];
            }
        }
    } catch (Throwable $e) {
        $cache = [];
    }
    return $cache;
}

function setting(string $key, $default = null)
{
    $all = setting_all();
    return $all[$key] ?? $default;
}

function tz_name(): string
{
    $tz = setting('timezone', null);
    if (!$tz) {
        $cfg = Config::load();
        $tz = $cfg['timezone'] ?? 'Asia/Tehran';
    }
    try { new DateTimeZone($tz); return $tz; } catch (Throwable $e) { return 'Asia/Tehran'; }
}

function today_local_date(): string
{
    return (new DateTimeImmutable('now', new DateTimeZone(tz_name())))->format('Y-m-d');
}

// Stored UTC datetime string -> local clinic datetime string (Y-m-d H:i:s) or null
function utc_to_local(?string $utc): ?string
{
    if (!$utc) return null;
    try {
        $dt = new DateTimeImmutable($utc, new DateTimeZone('UTC'));
        return $dt->setTimezone(new DateTimeZone(tz_name()))->format('Y-m-d H:i:s');
    } catch (Throwable $e) { return $utc; }
}

// Local clinic datetime (Y-m-d H:i[:s]) -> UTC storage string
function local_to_utc(string $local): string
{
    $dt = new DateTimeImmutable($local, new DateTimeZone(tz_name()));
    return $dt->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
}

function fa_date(?string $gregDate): string
{
    return Jalali::formatDate($gregDate);
}

function fa_datetime(?string $utcDatetime): string
{
    if (!$utcDatetime) return '—';
    $local = utc_to_local($utcDatetime);
    if (!$local) return '—';
    $d = substr($local, 0, 10);
    $t = substr($local, 11, 5);
    return Jalali::formatDate($d) . ' - ' . fa_digits($t);
}

function fa_datetime_local(?string $localDatetime): string
{
    if (!$localDatetime) return '—';
    return Jalali::formatDate(substr($localDatetime, 0, 10)) . ' - ' . fa_digits(substr($localDatetime, 11, 5));
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function current_user_id(): int
{
    $u = current_user();
    return $u ? (int)$u['id'] : 0;
}

function current_role(): ?string
{
    $u = current_user();
    return $u['role_name'] ?? null;
}

function can_perm(string $perm): bool
{
    $u = current_user();
    if (!$u) return false;
    return in_array($perm, $u['permissions'] ?? [], true);
}

function require_auth(): array
{
    $u = current_user();
    if (!$u) redirect('/login');
    return $u;
}

function require_role(array $roles): array
{
    $u = require_auth();
    if (!in_array($u['role_name'] ?? '', $roles, true)) {
        throw new HttpForbidden('دسترسی ندارید.');
    }
    return $u;
}

function require_perm(string $perm): array
{
    $u = require_auth();
    if (!can_perm($perm)) throw new HttpForbidden('مجوز لازم را ندارید.');
    return $u;
}

function flash_set(string $type, string $msg): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'msg' => $msg];
}

function flash_pull_all(): array
{
    $f = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $f;
}

function old_set_from_post(): void
{
    $old = $_POST;
    unset($old['_token'], $old['password'], $old['password_confirmation']);
    $_SESSION['_old'] = $old;
}

function old(string $key, $default = '')
{
    $v = $_SESSION['_old'][$key] ?? $default;
    return is_string($v) ? $v : (string)$v;
}

function old_pull_clear(): void
{
    unset($_SESSION['_old']);
}

function fail_with(string $msg, string $redirectPath): void
{
    flash_set('error', $msg);
    old_set_from_post();
    redirect($redirectPath);
}

function success_with(string $msg, string $redirectPath): void
{
    flash_set('success', $msg);
    old_pull_clear();
    redirect($redirectPath);
}

function audit_log(string $action, ?string $entityType = null, ?int $entityId = null, ?string $description = null): void
{
    try {
        if (!Config::isInstalled()) return;
        $stmt = db()->prepare("INSERT INTO audit_logs (user_id, action, entity_type, entity_id, description, ip_address) VALUES (?,?,?,?,?,?)");
        $stmt->execute([
            current_user_id() ?: null, $action, $entityType, $entityId, $description,
            $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    } catch (Throwable $e) {
        // Audit must never break the main flow.
    }
}

function view(string $name, array $data = [], string $layout = 'app'): void
{
    View::render($name, $data, $layout);
}

function csrf_field(): string
{
    return Csrf::field();
}
