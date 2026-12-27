<?php
declare(strict_types=1);

/**
 * Petyar honest test harness (no mocks of the app itself).
 *
 * Boots the real Application against a throwaway SQLite database:
 *  Phase A: web installer (token -> environment -> database -> migrate ->
 *           admin -> settings -> verify -> finish/lock)
 *  Phase B: admin login, create doctor/customer/pet, doctor schedule,
 *           slots API, booking, doctor confirm/start/complete visit,
 *           customer visibility (internal note hidden), RBAC default-deny,
 *           CSRF enforcement, unauthenticated redirect.
 *  Phase C: unit checks (Jalali known dates).
 *
 * State (.env / installed.lock / install.token) is backed up and restored.
 * Run: php tests/run.php   (exit code 0 = all pass)
 */

$corePath = require dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'bootstrap.php';
$corePath = (string)$corePath;

use App\Core\Application;
use App\Core\Env;
use App\Core\Jalali;
use App\Core\Request;
use App\Core\Response;

$failures = 0;
$passes = 0;
function check(bool $cond, string $label): void
{
    global $failures, $passes;
    if ($cond) {
        $passes++;
        echo "  PASS {$label}\n";
    } else {
        $failures++;
        echo "  FAIL {$label}\n";
    }
}

// ---------- Backup mutable state ----------
$stateFiles = [
    'env' => $corePath . DIRECTORY_SEPARATOR . '.env',
    'lock' => $corePath . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'installed.lock',
    'token' => $corePath . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'install.token',
    'istate' => $corePath . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'installer' . DIRECTORY_SEPARATOR . 'state.json',
];
$backup = [];
foreach ($stateFiles as $k => $path) {
    $backup[$k] = is_file($path) ? (string)file_get_contents($path) : null;
}
$testDbRel = 'storage/app/test-e2e.sqlite';
$testDb = $corePath . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'test-e2e.sqlite';
foreach ([$testDb, $testDb . '-wal', $testDb . '-shm'] as $f) {
    if (is_file($f)) { unlink($f); }
}
// Ensure installer mode.
foreach ([$stateFiles['lock'], $stateFiles['token'], $stateFiles['istate']] as $f) {
    if (is_file($f)) { unlink($f); }
}

$app = new Application($corePath, $corePath . DIRECTORY_SEPARATOR . 'public');

/** @var array<string,array<string,string>> $jars */
$jars = [];
function req(string $jar, string $method, string $path, array $body = [], array $query = [], array $server = []): Response
{
    global $app, $jars;
    $cookies = $jars[$jar] ?? [];
    $request = new Request($method, $path, $query, $body, $cookies, [], $server + ['REMOTE_ADDR' => '127.0.0.1', 'HTTP_USER_AGENT' => 'petyar-tests/1.0']);
    $response = $app->handle($request);
    $setCookie = $response->headers['Set-Cookie'] ?? '';
    foreach (array_filter(explode("\n", (string)$setCookie)) as $line) {
        $pair = trim(explode(';', $line)[0]);
        if (str_contains($pair, '=')) {
            [$name, $value] = explode('=', $pair, 2);
            $jars[$jar][$name] = urldecode($value);
        }
    }
    return $response;
}
function csrfFrom(string $html): string
{
    return preg_match('/name="_token" value="([^"]+)"/', $html, $m) === 1 ? $m[1] : '';
}
function login(string $jar, string $identifier, string $password, string $newPassword): Response
{
    $page = req($jar, 'GET', '/login');
    $token = csrfFrom($page->body);
    $res = req($jar, 'POST', '/login', ['_token' => $token, 'identifier' => $identifier, 'password' => $password]);
    $loc = $res->headers['Location'] ?? '';
    if (str_ends_with($loc, '/change-password')) {
        $page2 = req($jar, 'GET', '/change-password');
        $token2 = csrfFrom($page2->body);
        $res = req($jar, 'POST', '/change-password', [
            '_token' => $token2,
            'current_password' => $password,
            'new_password' => $newPassword,
            'new_password_confirmation' => $newPassword,
        ]);
    }
    return $res;
}

$suffix = (string)(getmypid() % 100000);
$adminMobile = '0912000' . str_pad($suffix, 4, '0', STR_PAD_LEFT);
$doctorMobile = '0912001' . str_pad($suffix, 4, '0', STR_PAD_LEFT);
$customerMobile = '0912002' . str_pad($suffix, 4, '0', STR_PAD_LEFT);
$adminPass = 'AdminPass123';
$doctorPass = 'DoctorPass123';
$doctorNewPass = 'DoctorNew1234';
$customerPass = 'CustomerPass123';
$customerNewPass = 'CustomerNew1234';

try {
    // ================= Phase A: installer =================
    echo "Phase A: installer\n";
    $r = req('inst', 'GET', '/install');
    check($r->status === 200, 'GET /install renders step 1');
    $token = trim((string)@file_get_contents($stateFiles['token']));
    check($token !== '', 'install.token generated');

    $r = req('inst', 'POST', '/install/token', ['token' => 'wrong-token']);
    check($r->status === 200 && str_contains($r->body, 'نادرست'), 'wrong token rejected');

    $r = req('inst', 'POST', '/install/token', ['token' => $token]);
    check($r->status === 302 && str_contains($r->headers['Location'] ?? '', '/install/environment'), 'token accepted -> environment');

    $r = req('inst', 'GET', '/install/environment');
    check($r->status === 200, 'GET environment step');

    $r = req('inst', 'POST', '/install/environment', []);
    check($r->status === 302, 'environment continue -> database');

    $r = req('inst', 'POST', '/install/database', [
        'driver' => 'sqlite', 'sqlite_path' => $testDbRel, 'timezone' => 'Asia/Tehran',
        'host' => '127.0.0.1', 'port' => '3306', 'name' => '', 'user' => '', 'pass' => '',
    ]);
    check($r->status === 302 && str_contains($r->headers['Location'] ?? '', '/install/migrate'), 'sqlite database step -> migrate');

    $r = req('inst', 'POST', '/install/migrate', []);
    check($r->status === 302 && str_contains($r->headers['Location'] ?? '', '/install/admin'), 'migrate -> admin step');

    $r = req('inst', 'POST', '/install/admin', [
        'full_name' => 'مدیر تست', 'mobile' => $adminMobile, 'username' => '', 'email' => '',
        'password' => $adminPass, 'password_confirmation' => $adminPass,
    ]);
    check($r->status === 302 && str_contains($r->headers['Location'] ?? '', '/install/settings'), 'admin created -> settings step');

    $r = req('inst', 'POST', '/install/settings', [
        'clinic_name' => 'کلینیک تست', 'brand_name' => 'پتیار تست', 'phone' => '', 'address' => '', 'primary_color' => '#0F766E',
    ]);
    check($r->status === 302 && str_contains($r->headers['Location'] ?? '', '/install/verify'), 'settings -> verify step');

    $r = req('inst', 'GET', '/install/verify');
    check($r->status === 200, 'verify step renders');

    $r = req('inst', 'POST', '/install/finish', []);
    check($r->status === 200 && is_file($stateFiles['lock']), 'finish creates installed.lock');
    check(!is_file($stateFiles['token']), 'install.token removed after finish');

    // Point the in-process Env at the test database (installer wrote .env for the next process).
    Env::set('DB_DRIVER', 'sqlite');
    Env::set('DB_SQLITE_PATH', $testDbRel);
    $pdo = Application::pdoFromEnv($corePath);
    $tables = (int)$pdo->query("SELECT COUNT(*) FROM sqlite_master WHERE type='table'")->fetchColumn();
    check($tables >= 39, "schema tables created ({$tables})");
    $adminExists = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE mobile = " . $pdo->quote($adminMobile))->fetchColumn();
    check($adminExists === 1, 'admin user exists');

    // ================= Phase B: app flows =================
    echo "Phase B: application flows\n";
    $r = req('anon', 'GET', '/admin/dashboard');
    check($r->status === 302 && str_contains($r->headers['Location'] ?? '', '/login'), 'unauthenticated -> login redirect');

    $r = login('admin', $adminMobile, $adminPass, $adminPass);
    check($r->status === 302, 'admin login redirects');
    $r = req('admin', 'GET', '/admin/dashboard');
    check($r->status === 200 && str_contains($r->body, 'داشبورد'), 'admin dashboard renders');

    // CSRF enforcement: POST without token must be 419.
    $r = req('admin', 'POST', '/admin/customers', ['first_name' => 'x']);
    check($r->status === 419, 'POST without CSRF token -> 419');

    // Create doctor.
    $page = req('admin', 'GET', '/admin/doctors/create');
    $r = req('admin', 'POST', '/admin/doctors', [
        '_token' => csrfFrom($page->body),
        'first_name' => 'علی', 'last_name' => 'پزشک', 'specialty' => 'دامپزشکی عمومی',
        'mobile' => $doctorMobile, 'password' => $doctorPass,
        'default_visit_duration_minutes' => '30', 'default_buffer_minutes' => '10',
        'is_accepting_bookings' => '1',
    ]);
    check($r->status === 302, 'doctor creation redirects');
    $doctorLoc = $r->headers['Location'] ?? '';
    check(preg_match('#/admin/doctors/(\d+)#', $doctorLoc, $m) === 1, 'doctor show URL');
    $doctorId = (int)($m[1] ?? 0);
    check($doctorId > 0, 'doctor id resolved');

    // Create customer (assigned to doctor).
    $page = req('admin', 'GET', '/admin/customers/create');
    $r = req('admin', 'POST', '/admin/customers', [
        '_token' => csrfFrom($page->body),
        'first_name' => 'سارا', 'last_name' => 'مشتری', 'mobile' => $customerMobile,
        'password' => $customerPass, 'doctor_id' => (string)$doctorId,
    ]);
    check($r->status === 302, 'customer creation redirects');
    $customerLoc = $r->headers['Location'] ?? '';
    check(preg_match('#/admin/customers/(\d+)#', $customerLoc, $m) === 1, 'customer show URL');
    $customerId = (int)($m[1] ?? 0);
    check($customerId > 0, 'customer id resolved');

    // Create pet for customer (admin).
    $page = req('admin', 'GET', '/admin/customers/' . $customerId . '/pets/create');
    check($page->status === 200, 'admin pet form renders');
    $typeId = (int)$pdo->query('SELECT MIN(id) FROM pet_types WHERE is_active = 1')->fetchColumn();
    $petData = [
        '_token' => csrfFrom($page->body),
        'name' => 'پشمالو', 'pet_type_id' => (string)$typeId, 'gender' => 'male', 'weight_kg' => '4.2',
    ];
    $r = req('admin', 'POST', '/admin/customers/' . $customerId . '/pets', $petData);
    check($r->status === 302, 'pet creation redirects');
    check(preg_match('#/admin/pets/(\d+)#', $r->headers['Location'] ?? '', $m) === 1, 'pet show URL');
    $petId = (int)($m[1] ?? 0);
    check($petId > 0, 'pet id resolved');

    // Doctor schedule for the next bookable (Sat..Thu) day.
    $bookDate = null; $bookDow = null;
    for ($i = 1; $i <= 9; $i++) {
        $d = date('Y-m-d', strtotime("+{$i} days"));
        $dow = Jalali::weekdaySaturdayFirst($d);
        if ($dow <= 5) { $bookDate = $d; $bookDow = $dow; break; }
    }
    check($bookDate !== null, 'bookable date found');
    $page = req('admin', 'GET', '/admin/doctors/' . $doctorId . '/schedule');
    $r = req('admin', 'POST', '/admin/doctors/' . $doctorId . '/schedule', [
        '_token' => csrfFrom($page->body),
        'day_of_week' => (string)$bookDow, 'start_time' => '08:00', 'end_time' => '20:00',
        'is_active' => '1', 'approval_status' => 'approved',
    ]);
    check($r->status === 302, 'doctor schedule created');

    $visitTypeId = (int)$pdo->query('SELECT MIN(id) FROM visit_types WHERE is_active = 1 AND deleted_at IS NULL')->fetchColumn();
    $r = req('admin', 'GET', '/api/slots', [], ['doctor_id' => $doctorId, 'date' => $bookDate, 'visit_type_id' => $visitTypeId], ['HTTP_ACCEPT' => 'application/json']);
    $slotsData = json_decode($r->body, true);
    $slots = $slotsData['data']['slots'] ?? [];
        check($r->status === 200 && $slots !== [], 'slots API returns slots (' . count($slots) . ')');
    $startTime = (string)($slots[0]['start'] ?? '09:00');

    // Book appointment as admin (initial status pending for panel booking).
    $page = req('admin', 'GET', '/admin/appointments/create');
    $r = req('admin', 'POST', '/admin/appointments', [
        '_token' => csrfFrom($page->body),
        'customer_id' => (string)$customerId, 'pet_id' => (string)$petId,
        'doctor_id' => (string)$doctorId, 'visit_type_id' => (string)$visitTypeId,
        'appointment_date_gregorian' => $bookDate, 'appointment_date' => jalali($bookDate, 'Y/m/d'),
        'start_time' => $startTime, 'customer_notes' => 'تست',
    ]);
    check($r->status === 302, 'appointment booking redirects');
    check(preg_match('#/admin/appointments/(\d+)#', $r->headers['Location'] ?? '', $m) === 1, 'appointment show URL');
    $apptId = (int)($m[1] ?? 0);
    check($apptId > 0, 'appointment id resolved');
    $apptStatus = (string)$pdo->query("SELECT status FROM appointments WHERE id = {$apptId}")->fetchColumn();
    check(in_array($apptStatus, ['pending', 'confirmed'], true), "appointment initial status ({$apptStatus})");

    // Doctor login + confirm + start + complete.
    $r = login('doctor', $doctorMobile, $doctorPass, $doctorNewPass);
    check($r->status === 302, 'doctor login redirects');
    $r = req('doctor', 'GET', '/doctor/dashboard');
    check($r->status === 200, 'doctor dashboard renders');

    $page = req('doctor', 'GET', '/doctor/appointments/' . $apptId);
    check($page->status === 200, 'doctor appointment detail renders');
    $token = csrfFrom($page->body);
    if ($apptStatus === 'pending') {
        $r = req('doctor', 'POST', '/doctor/appointments/' . $apptId . '/confirm', ['_token' => $token]);
        check($r->status === 302, 'doctor confirm redirects');
    }
    $statusNow = (string)$pdo->query("SELECT status FROM appointments WHERE id = {$apptId}")->fetchColumn();
    check($statusNow === 'confirmed', "appointment confirmed ({$statusNow})");

    $page = req('doctor', 'GET', '/doctor/appointments/' . $apptId);
    $r = req('doctor', 'POST', '/doctor/appointments/' . $apptId . '/start', ['_token' => csrfFrom($page->body)]);
    check($r->status === 302, 'doctor start redirects');

    $page = req('doctor', 'GET', '/doctor/appointments/' . $apptId . '/complete');
    check($page->status === 200, 'complete visit form renders');
    $r = req('doctor', 'POST', '/doctor/appointments/' . $apptId . '/complete', [
        '_token' => csrfFrom($page->body),
        'chief_complaint' => 'بی‌اشتهایی دو روزه',
        'examination_summary' => 'معاینه عمومی نرمال',
        'actions_taken' => 'بررسی کامل و تجویز دارو',
        'recommendations' => 'استراحت و مراجعه در صورت تداوم',
        'internal_doctor_note' => 'یادداشت-داخلی-محرمانه-تست',
        'weight_kg' => '4.3',
        'diagnoses' => [['disease_name' => 'گاستریت خفیف', 'severity' => 'mild']],
    ]);
    check($r->status === 302, 'complete visit redirects');

    $finalStatus = (string)$pdo->query("SELECT status FROM appointments WHERE id = {$apptId}")->fetchColumn();
    check($finalStatus === 'completed', "appointment completed ({$finalStatus})");
    $petStatus = (string)$pdo->query("SELECT visit_status FROM pets WHERE id = {$petId}")->fetchColumn();
    check($petStatus === 'visited', "pet flipped to visited ({$petStatus})");

    // Customer visibility: internal note hidden, public summary visible.
    $r = login('customer', $customerMobile, $customerPass, $customerNewPass);
    check($r->status === 302, 'customer login redirects');
    $r = req('customer', 'GET', '/customer/history');
    check($r->status === 200 && str_contains($r->body, 'بی‌اشتهایی'), 'customer history shows complaint');
    $r = req('customer', 'GET', '/customer/pets/' . $petId);
    check($r->status === 200, 'customer pet medical page renders');
    check(!str_contains($r->body, 'یادداشت-داخلی-محرمانه-تست'), 'internal doctor note hidden from customer');
    check(str_contains($r->body, 'گاستریت'), 'diagnosis visible to customer');

    // RBAC default-deny: customer cannot open admin reports.
    $r = req('customer', 'GET', '/admin/reports');
    check($r->status === 403, 'customer denied admin reports (403)');
    $r = req('customer', 'GET', '/admin/settings');
    check($r->status === 403, 'customer denied admin settings (403)');
    $r = req('doctor', 'GET', '/customer/book');
    check($r->status === 403, 'doctor denied customer booking (403)');

    // Admin sees the internal note on the shared medical page.
    $r = req('admin', 'GET', '/pets/' . $petId . '/medical');
    check($r->status === 200 && str_contains($r->body, 'یادداشت-داخلی-محرمانه-تست'), 'admin sees internal note');

    // ================= Phase C: units =================
    echo "Phase C: units\n";
    $j = Jalali::toJalaali(2024, 3, 20);
    check($j === ['jy' => 1403, 'jm' => 1, 'jd' => 1], 'Jalali 2024-03-20 = 1403/01/01');
    check(Jalali::isLeap(1403) === true, '1403 is leap');
    check(Jalali::isLeap(1402) === false, '1402 is not leap');
    check(Jalali::parseJalali('۱۴۰۳/۰۱/۰۱') === '2024-03-20', 'Persian-digit Jalali parse');
    check(Jalali::jalaliToGregorianString(1403, 12, 30) === '2025-03-20', 'leap Esfand 30 converts');
} catch (Throwable $e) {
    $failures++;
    echo '  EXCEPTION: ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine() . "\n";
} finally {
    // Restore mutable state.
    foreach ($stateFiles as $k => $path) {
        if ($backup[$k] === null) {
            if (is_file($path)) { @unlink($path); }
        } else {
            $dir = dirname($path);
            if (!is_dir($dir)) { mkdir($dir, 0775, true); }
            file_put_contents($path, $backup[$k]);
        }
    }
    foreach ([$testDb, $testDb . '-wal', $testDb . '-shm'] as $f) {
        if (is_file($f)) { @unlink($f); }
    }
}

echo "\n{$passes} passed, {$failures} failed\n";
exit($failures === 0 ? 0 : 1);
