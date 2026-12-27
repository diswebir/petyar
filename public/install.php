<?php
/**
 * Petyar standalone web installer (no Laravel, no SSH) — for cPanel.
 * Packaged location: public_html/install.php  (core = ../petyar_core)
 * Development location: public/install.php    (core = project root)
 * After a successful install it writes .env + installed.lock and deletes itself.
 */
declare(strict_types=1);
session_start();

function corePath(): string
{
    $candidates = [
        dirname(__DIR__) . '/petyar_core', // cPanel package layout
        dirname(__DIR__),                   // development layout
        __DIR__ . '/..',
    ];
    foreach ($candidates as $c) {
        if (is_file($c . '/database/schema.sql') && is_file($c . '/artisan')) return $c;
    }
    return $candidates[0];
}
$CORE = corePath();
$LOCK = $CORE . '/storage/app/installed.lock';
if (is_file($LOCK)) {
    http_response_code(404);
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!doctype html><html lang="fa" dir="rtl"><meta charset="utf-8"><title>یافت نشد</title><body style="font-family:Tahoma;text-align:center;margin-top:80px"><h1>404</h1><p>سامانه قبلاً نصب شده است.</p></body></html>';
    exit;
}
if (empty($_SESSION['token'])) $_SESSION['token'] = bin2hex(random_bytes(24));
function csrf(): string { return '<input type="hidden" name="_token" value="' . htmlspecialchars($_SESSION['token'], ENT_QUOTES, 'UTF-8') . '">'; }
function checkCsrf(): void
{
    if (!hash_equals($_SESSION['token'] ?? '', (string) ($_POST['_token'] ?? ''))) {
        http_response_code(419); exit('نشست منقضی شده است؛ صفحه را تازه‌سازی کنید.');
    }
}
function h($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
function faDigits($v): string { return strtr((string) $v, ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']); }
function pdoConn(array $db): PDO
{
    $dsn = 'mysql:host=' . $db['host'] . ';port=' . $db['port'] . ';dbname=' . $db['database'] . ';charset=utf8mb4';
    return new PDO($dsn, $db['username'], $db['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => true,
    ]);
}
function splitSql(string $sql): array
{
    $stmts = []; $buf = ''; $inStr = false; $len = strlen($sql);
    for ($i = 0; $i < $len; $i++) {
        $ch = $sql[$i];
        if ($inStr) {
            $buf .= $ch;
            if ($ch === '\\' && $i + 1 < $len) { $buf .= $sql[++$i]; continue; }
            if ($ch === "'") {
                if ($i + 1 < $len && $sql[$i + 1] === "'") { $buf .= $sql[++$i]; continue; }
                $inStr = false;
            }
            continue;
        }
        if ($ch === "'") { $inStr = true; $buf .= $ch; continue; }
        if ($ch === ';') { $buf .= $ch; if (trim($buf) !== ';') $stmts[] = $buf; $buf = ''; continue; }
        $buf .= $ch;
    }
    if (trim($buf) !== '') $stmts[] = $buf;
    return array_filter($stmts, fn ($s) => trim($s) !== '');
}
function expectedTables(): array
{
    return ['migrations','users','password_reset_tokens','sessions','cache','cache_locks','jobs','job_batches','failed_jobs','roles','permissions','role_permission','user_role','pet_types','settings','activity_logs','doctors','customers','pets','appointments','medical_records'];
}
function envValue(string $v): string
{
    if (preg_match('/^[A-Za-z0-9_\.\-\/:@#\[\]\{\}\+]+$/', $v)) return $v;
    return '"' . addcslashes($v, "\"\\\$") . '"';
}
function page(string $title, string $body): void
{
    echo '<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'
        . h($title) . ' — نصب پتیار</title><style>'
        . 'body{font-family:Tahoma,sans-serif;background:#f4f6f5;margin:0;color:#17211f;line-height:1.8}'
        . '.wrap{max-width:720px;margin:36px auto;padding:0 16px}'
        . '.card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:28px}'
        . 'h1{margin-top:0;color:#0f766e} input,select,textarea{width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:10px;font-family:inherit;box-sizing:border-box}'
        . 'label{font-weight:bold;display:block;margin:14px 0 6px} .btn{background:#0f766e;color:#fff;border:0;padding:11px 22px;border-radius:10px;cursor:pointer;font-family:inherit;font-size:15px;text-decoration:none;display:inline-block}'
        . '.ok{color:#15803d}.bad{color:#dc2626}.err{background:#fee2e2;border:1px solid #fca5a5;padding:12px;border-radius:10px;margin:14px 0}'
        . 'code{direction:ltr;display:inline-block;background:#f1f5f9;padding:2px 8px;border-radius:6px} table{width:100%;border-collapse:collapse}td,th{border-bottom:1px solid #e2e8f0;padding:8px;text-align:right}'
        . '</style></head><body><div class="wrap"><div style="font-size:26px;font-weight:bold;color:#0f766e;margin-bottom:14px">🐾 نصب سامانه پتیار</div><div class="card">'
        . $body . '</div></div></body></html>';
}
$step = (string) ($_GET['step'] ?? ($_POST['step'] ?? 'welcome'));
$errors = [];
$version = trim((string) @file_get_contents($CORE . '/VERSION'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') checkCsrf();

switch ($step) {
    case 'welcome':
        $checks = [];
        $checks['نسخه PHP حداقل 8.2'] = version_compare(PHP_VERSION, '8.2.0', '>=');
        foreach (['pdo_mysql','mbstring','openssl','tokenizer','ctype','json','xml','bcmath','fileinfo','intl','zip','curl'] as $ext) {
            $checks['افزونه PHP: ' . $ext] = extension_loaded($ext);
        }
        $checks['قابل نوشتن بودن storage'] = is_writable($CORE . '/storage') || @mkdir($CORE . '/storage/logs', 0775, true);
        $checks['قابل نوشتن بودن bootstrap/cache'] = is_writable($CORE . '/bootstrap/cache');
        $checks['وجود فایل اسکیما'] = is_file($CORE . '/database/schema.sql');
        $allOk = !in_array(false, $checks, true);
        $rows = '';
        foreach ($checks as $k => $ok) $rows .= '<tr><td>' . h($k) . '</td><td class="' . ($ok ? 'ok' : 'bad') . '">' . ($ok ? '✓ برقرار' : '✗ مشکل دارد') . '</td></tr>';
        page('خوشامد', '<h1>نصب سامانه مدیریت کلینیک دامپزشکی پتیار</h1>'
            . '<p>نسخه: <b>' . h($version ?: '—') . '</b> · این نصب‌کننده بدون SSH و فقط از مرورگر انجام می‌شود. پیش از شروع، در cPanel از بخش <b>MySQL Databases</b> یک پایگاه‌داده و کاربر بسازید.</p>'
            . '<table>' . $rows . '</table>'
            . ($allOk ? '<form method="post" action="?step=db"><input type="hidden" name="step" value="db">' . csrf() . '<p><button class="btn" type="submit">شروع نصب ← مرحله بعد</button></p></form>'
                      : '<div class="err">برخی پیش‌نیازها برقرار نیستند. موارد قرمز را با پشتیبانی هاست برطرف کنید.</div>'));
        break;

    case 'db':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = [
                'host' => trim($_POST['db_host'] ?? 'localhost'),
                'port' => trim($_POST['db_port'] ?? '3306') ?: '3306',
                'database' => trim($_POST['db_name'] ?? ''),
                'username' => trim($_POST['db_user'] ?? ''),
                'password' => (string) ($_POST['db_pass'] ?? ''),
            ];
            try {
                $pdo = pdoConn($db);
                $ver = $pdo->query('SELECT VERSION()')->fetchColumn();
                $engine = $pdo->query("SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() LIMIT 1")->fetchColumn();
                $_SESSION['db'] = $db;
                header('Location: ?step=install-db'); exit;
            } catch (Throwable $e) {
                $errors[] = 'اتصال به پایگاه‌داده برقرار نشد: ' . $e->getMessage();
            }
        }
        $v = $_SESSION['db'] ?? [];
        page('تنظیم دیتابیس', ($errors ? '<div class="err">' . implode('<br>', array_map('h', $errors)) . '</div>' : '')
            . '<h1>مرحله ۱) اطلاعات پایگاه‌داده</h1><form method="post">'
            . '<label>میزبان (Host)</label><input name="db_host" dir="ltr" value="' . h($v['host'] ?? 'localhost') . '" required>'
            . '<label>پورت</label><input name="db_port" dir="ltr" value="' . h($v['port'] ?? '3306') . '">'
            . '<label>نام پایگاه‌داده</label><input name="db_name" dir="ltr" value="' . h($v['database'] ?? '') . '" required>'
            . '<label>نام کاربر دیتابیس</label><input name="db_user" dir="ltr" value="' . h($v['username'] ?? '') . '" required>'
            . '<label>رمز عبور دیتابیس</label><input name="db_pass" type="password" dir="ltr">'
            . '<p><button class="btn" type="submit">تست اتصال و ادامه ←</button></p></form>');
        break;

    case 'install-db':
        if (empty($_SESSION['db'])) { header('Location: ?step=db'); exit; }
        $pdo = pdoConn($_SESSION['db']);
        $existing = $pdo->query('SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()')->fetchAll(PDO::FETCH_COLUMN);
        $ours = array_intersect($existing, expectedTables());
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($ours && empty($_POST['confirm_drop'])) {
                $errors[] = 'پایگاه‌داده از قبل جدول‌های پتیار را دارد (' . faDigits(count($ours)) . ' جدول). برای نصب مجدد، گزینه حذف جدول‌های قبلی را در همین فرم فعال کنید.';
            } else {
                if ($ours) {
                    $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
                    foreach (expectedTables() as $t) $pdo->exec('DROP TABLE IF EXISTS `' . $t . '`');
                    $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
                }
                $sql = (string) file_get_contents($CORE . '/database/schema.sql');
                foreach (splitSql($sql) as $stmt) {
                    $s = trim((string) preg_replace('/^\s*--.*$/m', '', $stmt));
                    if ($s === '' || $s === ';') continue;
                    $pdo->exec($s);
                }
                $_SESSION['db_installed'] = true;
                header('Location: ?step=admin'); exit;
            }
        }
        page('نصب دیتابیس', ($errors ? '<div class="err">' . implode('<br>', array_map('h', $errors)) . '</div>' : '')
            . '<h1>مرحله ۲) نصب جداول</h1>'
            . ($ours ? '<div class="err">توجه: ' . faDigits(count($ours)) . ' جدول از قبل وجود دارد: ' . h(implode('، ', $ours)) . '</div>' : '<p>پایگاه‌داده خالی است و آماده نصب جداول پتیار می‌باشد.</p>')
            . '<form method="post">' . csrf()
            . ($ours ? '<label style="font-weight:normal"><input type="checkbox" name="confirm_drop" value="1" style="width:auto"> جدول‌های قبلی پتیار حذف و سامانه از نو نصب شود (داده‌های قبلی پاک می‌شوند!)</label>' : '')
            . '<p><button class="btn" type="submit">نصب جداول ←</button></p></form>');
        break;

    case 'admin':
        if (empty($_SESSION['db']) || empty($_SESSION['db_installed'])) { header('Location: ?step=db'); exit; }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['full_name'] ?? ''); $mobileRaw = trim($_POST['mobile'] ?? '');
            $mobile = preg_replace('/[\s\-()]/u', '', strtr($mobileRaw, ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9'])) ?? '';
            if (str_starts_with($mobile, '+98')) $mobile = '0' . substr($mobile, 3);
            $username = trim($_POST['username'] ?? '') ?: null;
            $email = trim($_POST['email'] ?? '') ?: null;
            $pass = (string) ($_POST['password'] ?? ''); $pass2 = (string) ($_POST['password2'] ?? '');
            if ($name === '') $errors[] = 'نام مدیر را وارد کنید.';
            if (!preg_match('/^09\d{9}$/', $mobile)) $errors[] = 'شماره موبایل معتبر نیست (مانند 09123456789).';
            if ($username !== null && !preg_match('/^[A-Za-z0-9_.\-]+$/', $username)) $errors[] = 'نام کاربری فقط شامل حروف انگلیسی، عدد و _ . - باشد.';
            if ($email !== null && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'ایمیل معتبر نیست.';
            if (strlen($pass) < 10 || !preg_match('/[A-Za-z]/', $pass) || !preg_match('/\d/', $pass)) $errors[] = 'رمز عبور حداقل ۱۰ حرف و شامل حرف و عدد باشد.';
            if ($pass !== $pass2) $errors[] = 'تکرار رمز عبور مطابق نیست.';
            if (!$errors) {
                $pdo = pdoConn($_SESSION['db']);
                $chk = $pdo->prepare('SELECT COUNT(*) FROM users WHERE mobile = ? OR (username IS NOT NULL AND username = ?)');
                $chk->execute([$mobile, $username]); 
                if ((int) $chk->fetchColumn() > 0) $errors[] = 'حسابی با این موبایل/نام کاربری وجود دارد.';
                else {
                    $hash = password_hash($pass, PASSWORD_BCRYPT, ['cost' => 12]);
                    $st = $pdo->prepare('INSERT INTO users (full_name, mobile, username, email, password, is_active, must_change_password, created_at, updated_at) VALUES (?, ?, ?, ?, ?, 1, 0, NOW(), NOW())');
                    $st->execute([$name, $mobile, $username, $email, $hash]);
                    $uid = (int) $pdo->lastInsertId();
                    $roleId = (int) $pdo->query("SELECT id FROM roles WHERE slug='admin'")->fetchColumn();
                    $pdo->prepare('INSERT INTO user_role (user_id, role_id, assigned_at, created_at, updated_at) VALUES (?, ?, NOW(), NOW(), NOW())')->execute([$uid, $roleId]);
                    $_SESSION['admin_created'] = true;
                    header('Location: ?step=clinic'); exit;
                }
            }
        }
        page('حساب مدیر', ($errors ? '<div class="err">' . implode('<br>', array_map('h', $errors)) . '</div>' : '')
            . '<h1>مرحله ۳) حساب مدیر سامانه</h1><form method="post">' . csrf()
            . '<label>نام و نام خانوادگی مدیر *</label><input name="full_name" required value="' . h($_POST['full_name'] ?? '') . '">'
            . '<label>شماره موبایل (شناسه ورود) *</label><input name="mobile" dir="ltr" value="' . h($_POST['mobile'] ?? '') . '" required>'
            . '<label>نام کاربری (اختیاری)</label><input name="username" dir="ltr" value="' . h($_POST['username'] ?? '') . '">'
            . '<label>ایمیل (اختیاری)</label><input name="email" type="email" dir="ltr" value="' . h($_POST['email'] ?? '') . '">'
            . '<label>رمز عبور مدیر * (حداقل ۱۰ حرف، حرف+عدد)</label><input type="password" name="password" required>'
            . '<label>تکرار رمز عبور *</label><input type="password" name="password2" required>'
            . '<p><button class="btn" type="submit">ساخت حساب مدیر ←</button></p></form>');
        break;

    case 'clinic':
        if (empty($_SESSION['admin_created'])) { header('Location: ?step=admin'); exit; }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $clinic = trim($_POST['clinic_name'] ?? 'کلینیک دامپزشکی پتیار');
            $phone = trim($_POST['clinic_phone'] ?? '');
            $color = trim($_POST['brand_color'] ?? '#0f766e');
            $duration = in_array($_POST['duration'] ?? '30', ['10','15','20','30','45','60'], true) ? $_POST['duration'] : '30';
            if (!preg_match('/^#[0-9a-fA-F]{6}$/', $color)) $errors[] = 'رنگ برند باید کد HEX شش‌رقمی باشد (مثل #0f766e).';
            if (!$errors) {
                $pdo = pdoConn($_SESSION['db']);
                $up = $pdo->prepare('UPDATE settings SET value = ?, updated_at = NOW() WHERE `key` = ?');
                $up->execute([$clinic, 'clinic_name']);
                $up->execute([$phone, 'clinic_phone']);
                $up->execute([$color, 'brand_color']);
                $up->execute([$duration, 'appointment_duration_minutes']);
                header('Location: ?step=finish'); exit;
            }
        }
        page('تنظیمات کلینیک', ($errors ? '<div class="err">' . implode('<br>', array_map('h', $errors)) . '</div>' : '')
            . '<h1>مرحله ۴) تنظیمات اولیه کلینیک</h1><form method="post">' . csrf()
            . '<label>نام کلینیک</label><input name="clinic_name" value="کلینیک دامپزشکی پتیار">'
            . '<label>تلفن کلینیک</label><input name="clinic_phone" dir="ltr" value="">'
            . '<label>رنگ برند (HEX)</label><input name="brand_color" dir="ltr" value="#0f766e">'
            . '<label>مدت پیش‌فرض هر نوبت</label><select name="duration"><option>15</option><option>20</option><option selected>30</option><option>45</option><option>60</option></select>'
            . '<p><button class="btn" type="submit">ذخیره و پایان نصب ←</button></p></form>');
        break;

    case 'finish':
        if (empty($_SESSION['admin_created']) || empty($_SESSION['db'])) { header('Location: ?step=db'); exit; }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            page('پایان نصب', '<h1>مرحله ۵) پایان و فعال‌سازی</h1><p>با دکمه زیر فایل تنظیمات (.env) نوشته، سامانه فعال و قفل می‌شود و این نصب‌کننده حذف خواهد شد.</p>'
                . '<form method="post">' . csrf() . '<p><button class="btn" type="submit">فعال‌سازی سامانه ✓</button></p></form>');
            break;
        }
        $db = $_SESSION['db'];
        // Verify tables + admin inside DB.
        $pdo = pdoConn($db);
        $tables = $pdo->query('SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()')->fetchAll(PDO::FETCH_COLUMN);
        $missing = array_diff(expectedTables(), $tables);
        if ($missing) { $errors[] = 'جدول‌های ناقص: ' . implode('، ', $missing); }
        $adminCount = (int) $pdo->query("SELECT COUNT(*) FROM users u JOIN user_role ur ON ur.user_id=u.id JOIN roles r ON r.id=ur.role_id WHERE r.slug='admin'")->fetchColumn();
        if ($adminCount < 1) $errors[] = 'حساب مدیر یافت نشد.';
        if ($errors) {
            page('خطا در پایان نصب', '<div class="err">' . implode('<br>', array_map('h', $errors)) . '</div><a class="btn" href="?step=db">تلاش دوباره</a>');
            break;
        }
        // Directories for cPanel.
        foreach (['storage/app/private','storage/app/backups','storage/framework/cache/data','storage/framework/sessions','storage/framework/views','storage/logs','bootstrap/cache'] as $d) {
            if (!is_dir($CORE . '/' . $d)) @mkdir($CORE . '/' . $d, 0775, true);
        }
        if (!is_file($CORE . '/storage/app/.htaccess')) @file_put_contents($CORE . '/storage/app/.htaccess', "Require all denied\nDeny from all\n");
        // APP_URL from current request origin.
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $appUrl = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
        $appKey = 'base64:' . base64_encode(random_bytes(32));
        $env = implode("\n", [
            'APP_NAME=Petyar', 'APP_ENV=production', 'APP_KEY=' . $appKey, 'APP_DEBUG=false',
            'APP_URL=' . envValue($appUrl), 'APP_TIMEZONE=Asia/Tehran',
            'APP_LOCALE=fa', 'APP_FALLBACK_LOCALE=en', 'APP_FAKER_LOCALE=fa_IR',
            'PETYAR_INSTALLED=true',
            'LOG_CHANNEL=stack', 'LOG_LEVEL=error',
            'DB_CONNECTION=mysql',
            'DB_HOST=' . envValue($db['host']), 'DB_PORT=' . envValue($db['port']),
            'DB_DATABASE=' . envValue($db['database']), 'DB_USERNAME=' . envValue($db['username']), 'DB_PASSWORD=' . envValue($db['password']),
            'SESSION_DRIVER=database', 'SESSION_LIFETIME=120', 'SESSION_ENCRYPT=false', 'SESSION_PATH=/', 'SESSION_DOMAIN=null',
            'BROADCAST_CONNECTION=log', 'FILESYSTEM_DISK=local', 'QUEUE_CONNECTION=database', 'CACHE_STORE=database',
            'MAIL_MAILER=log', 'MAIL_FROM_ADDRESS="hello@example.com"', 'MAIL_FROM_NAME="${APP_NAME}"',
            '',
        ]);
        if (@file_put_contents($CORE . '/.env', $env) === false) {
            page('خطا', '<div class="err">نوشتن فایل .env ممکن نشد. مجوز پوشه اصلی هسته (petyar_core) را بررسی کنید.</div>');
            break;
        }
        @file_put_contents($LOCK, json_encode(['installed_at' => gmdate('c'), 'version' => $version, 'tables' => count(expectedTables())], JSON_UNESCAPED_UNICODE));
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) session_destroy();
        @unlink(__FILE__); // installer self-destructs after successful install
        page('نصب کامل شد 🎉', '<h1>🎉 نصب سامانه پتیار کامل شد</h1>'
            . '<p>سامانه فعال شد و این نصب‌کننده حذف گردید.</p>'
            . '<p><a class="btn" href="./">ورود به سامانه ←</a></p>'
            . '<h3>گام‌های بعد در cPanel</h3><ol>'
            . '<li>در بخش <b>Cron Jobs</b> دستور زیر را هر ۵ دقیقه اضافه کنید:<br><code>/usr/local/bin/ea-php83 ' . h($CORE) . '/artisan schedule:run</code><br><span style="color:#64748b">(مسیر PHP بسته به هاست ممکن است ea-php82 باشد.)</span></li>'
            . '<li>SSL (AutoSSL) را فعال کنید.</li>'
            . '<li>فایل <code>install.php</code> در public_html را در صورت باقی‌ماندن، دستی حذف کنید.</li></ol>');
        break;

    default:
        header('Location: ?step=welcome'); exit;
}
