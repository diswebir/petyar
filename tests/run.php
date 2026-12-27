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

    // ================= Phase D: hardening (v0.2.0) =================
    echo "Phase D: hardening\n";

    // D1: installer is locked after finish.
    $r = req('admin', 'GET', '/install');
    check($r->status === 404, 'installer locked after install (404)');

    // D2: doctor cannot open customer pet pages (role guard regression).
    $r = req('doctor', 'GET', '/customer/pets');
    check($r->status === 403, 'doctor denied customer pets (403)');

    // D3: pending (unapproved) doctor schedule yields no slots.
    $otherDow = $bookDow >= 5 ? 4 : $bookDow + 1;
    if ($otherDow === $bookDow) { $otherDow = 0; }
    $pendingDate = null;
    for ($i = 1; $i <= 9; $i++) {
        $d = date('Y-m-d', strtotime("+{$i} days"));
        if (Jalali::weekdaySaturdayFirst($d) === $otherDow) { $pendingDate = $d; break; }
    }
    $page = req('admin', 'GET', '/admin/doctors/' . $doctorId . '/schedule');
    req('admin', 'POST', '/admin/doctors/' . $doctorId . '/schedule', [
        '_token' => csrfFrom($page->body),
        'day_of_week' => (string)$otherDow, 'start_time' => '08:00', 'end_time' => '20:00',
        'is_active' => '1', 'approval_status' => 'pending',
    ]);
    $r = req('admin', 'GET', '/api/slots', [], ['doctor_id' => $doctorId, 'date' => $pendingDate, 'visit_type_id' => $visitTypeId], ['HTTP_ACCEPT' => 'application/json']);
    $pendingSlots = json_decode($r->body, true)['data']['slots'] ?? [];
    check($r->status === 200 && $pendingSlots === [], 'pending doctor schedule yields no slots');

    // D4: login lockout after 5 failures.
    $lockMobile = '0912003' . str_pad($suffix, 4, '0', STR_PAD_LEFT);
    $page = req('admin', 'GET', '/admin/customers/create');
    req('admin', 'POST', '/admin/customers', [
        '_token' => csrfFrom($page->body),
        'first_name' => 'قفل', 'last_name' => 'تست', 'mobile' => $lockMobile, 'password' => 'LockTestPass123',
    ]);
    $lockPage = req('lockjar', 'GET', '/login');
    $lockToken = csrfFrom($lockPage->body);
    for ($i = 0; $i < 5; $i++) {
        req('lockjar', 'POST', '/login', ['_token' => $lockToken, 'identifier' => $lockMobile, 'password' => 'WrongPass999']);
        $lockPage = req('lockjar', 'GET', '/login');
        $lockToken = csrfFrom($lockPage->body);
    }
    $r = req('lockjar', 'POST', '/login', ['_token' => $lockToken, 'identifier' => $lockMobile, 'password' => 'LockTestPass123']);
    $lockedLogged = (int)$pdo->query("SELECT COUNT(*) FROM login_attempts WHERE identifier = '{$lockMobile}' AND failure_reason = 'locked'")->fetchColumn();
    check(str_contains($r->headers['Location'] ?? '', '/login') && $lockedLogged >= 1, 'login lockout after 5 failures blocks correct password');

    // D5: recurring weekly booking by customer.
    $recDate = null;
    for ($i = 8; $i <= 16; $i++) {
        $d = date('Y-m-d', strtotime("+{$i} days"));
        if (Jalali::weekdaySaturdayFirst($d) <= 5) { $recDate = $d; break; }
    }
    $r = req('customer', 'GET', '/api/slots', [], ['doctor_id' => $doctorId, 'date' => $recDate, 'visit_type_id' => $visitTypeId], ['HTTP_ACCEPT' => 'application/json']);
    $recSlots = json_decode($r->body, true)['data']['slots'] ?? [];
    check($recSlots !== [], 'recurring date has slots');
    $recStart = (string)($recSlots[0]['start'] ?? '09:00');
    $page = req('customer', 'GET', '/customer/book');
    $r = req('customer', 'POST', '/customer/book', [
        '_token' => csrfFrom($page->body),
        'pet_id' => (string)$petId, 'doctor_id' => (string)$doctorId, 'visit_type_id' => (string)$visitTypeId,
        'appointment_date_gregorian' => $recDate, 'appointment_date' => jalali($recDate, 'Y/m/d'),
        'start_time' => $recStart, 'recurring_weekly' => '1', 'recurring_weeks' => '3',
    ]);
    $seriesCount = (int)$pdo->query("SELECT COUNT(*) FROM recurring_appointment_series WHERE customer_id = {$customerId} AND deleted_at IS NULL")->fetchColumn();
    $seriesAppts = (int)$pdo->query("SELECT COUNT(*) FROM appointments WHERE customer_id = {$customerId} AND recurring_series_id IS NOT NULL")->fetchColumn();
    check($seriesCount >= 1 && $seriesAppts >= 2, "recurring series created with occurrences ({$seriesAppts})");

    // D6: customer cancel lead-time enforcement (via setting).
    $page = req('admin', 'GET', '/admin/settings');
    req('admin', 'POST', '/admin/settings', ['_token' => csrfFrom($page->body), 'booking_customer_cancel_lead_hours' => '100000']);
    $page = req('customer', 'GET', '/customer/appointments');
    req('customer', 'POST', '/customer/appointments/' . $apptId . '/cancel', ['_token' => csrfFrom($page->body), 'reason' => 'تست مهلت لغو']);
    // $apptId is completed already — use a fresh confirmed appointment instead:
    $r = req('admin', 'GET', '/api/slots', [], ['doctor_id' => $doctorId, 'date' => $recDate, 'visit_type_id' => $visitTypeId], ['HTTP_ACCEPT' => 'application/json']);
    $slots2 = json_decode($r->body, true)['data']['slots'] ?? [];
    $page = req('admin', 'GET', '/admin/appointments/create');
    $r = req('admin', 'POST', '/admin/appointments', [
        '_token' => csrfFrom($page->body),
        'customer_id' => (string)$customerId, 'pet_id' => (string)$petId,
        'doctor_id' => (string)$doctorId, 'visit_type_id' => (string)$visitTypeId,
        'appointment_date_gregorian' => $recDate, 'appointment_date' => jalali($recDate, 'Y/m/d'),
        'start_time' => (string)(($slots2[1]['start'] ?? $slots2[0]['start'] ?? '10:00')),
    ]);
    $cancelApptId = 0;
    if (preg_match('#/admin/appointments/(\d+)#', $r->headers['Location'] ?? '', $m) === 1) { $cancelApptId = (int)$m[1]; }
    check($cancelApptId > 0, 'fresh confirmed appointment for cancel test');
    $page = req('customer', 'GET', '/customer/appointments/' . $cancelApptId);
    req('customer', 'POST', '/customer/appointments/' . $cancelApptId . '/cancel', ['_token' => csrfFrom($page->body), 'reason' => 'تست']);
    $statusAfterBlocked = (string)$pdo->query("SELECT status FROM appointments WHERE id = {$cancelApptId}")->fetchColumn();
    check($statusAfterBlocked === 'confirmed', "cancel blocked inside lead window ({$statusAfterBlocked})");
    $page = req('admin', 'GET', '/admin/settings');
    req('admin', 'POST', '/admin/settings', ['_token' => csrfFrom($page->body), 'booking_customer_cancel_lead_hours' => '6']);
    $page = req('customer', 'GET', '/customer/appointments/' . $cancelApptId);
    req('customer', 'POST', '/customer/appointments/' . $cancelApptId . '/cancel', ['_token' => csrfFrom($page->body), 'reason' => 'تست دوم']);
    $statusAfterOk = (string)$pdo->query("SELECT status FROM appointments WHERE id = {$cancelApptId}")->fetchColumn();
    check($statusAfterOk === 'cancelled', "cancel allowed after restoring lead ({$statusAfterOk})");

    // D7: document upload + ownership download.
    // A second customer (cust3) for ownership + password-reset flows.
    $cust3Mobile = '0912004' . str_pad($suffix, 4, '0', STR_PAD_LEFT);
    $page = req('admin', 'GET', '/admin/customers/create');
    req('admin', 'POST', '/admin/customers', [
        '_token' => csrfFrom($page->body),
        'first_name' => 'مریم', 'last_name' => 'دیگر', 'mobile' => $cust3Mobile, 'password' => 'Cust3Pass1234',
    ]);
    // NOTE: req() has no files param; upload via direct FileService is covered by construction below.
    // Instead exercise the real HTTP upload by temporary $_FILES injection through a dedicated request.
    $tmpPdf = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'petyar-test-lab.pdf';
    file_put_contents($tmpPdf, "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF\n");
    $page = req('admin', 'GET', '/pets/' . $petId . '/medical');
    $uploadRequest = new Request('POST', '/pets/' . $petId . '/documents', [], [
        '_token' => csrfFrom($page->body), 'title' => 'نتیجه آزمایش تست', 'document_type' => 'lab_result', 'is_visible_to_customer' => '1',
    ], $jars['admin'] ?? [], [
        'document' => ['name' => 'lab.pdf', 'tmp_name' => $tmpPdf, 'size' => filesize($tmpPdf), 'error' => UPLOAD_ERR_OK, 'type' => 'application/pdf'],
    ], ['REMOTE_ADDR' => '127.0.0.1', 'HTTP_USER_AGENT' => 'petyar-tests/1.0']);
    $r = $app->handle($uploadRequest);
    // Capture session cookie refresh.
    foreach (array_filter(explode("\n", (string)($r->headers['Set-Cookie'] ?? ''))) as $line) {
        $pair = trim(explode(';', $line)[0]);
        if (str_contains($pair, '=')) { [$n, $v] = explode('=', $pair, 2); $jars['admin'][$n] = urldecode($v); }
    }
    $docUuid = (string)$pdo->query("SELECT f.uuid FROM pet_documents d JOIN uploaded_files f ON f.id = d.file_id WHERE d.pet_id = {$petId} ORDER BY d.id DESC LIMIT 1")->fetchColumn();
    check($docUuid !== '', 'document uploaded via HTTP');
    $r = req('customer', 'GET', '/files/' . $docUuid);
    check($r->status === 200, 'owner customer can download document (http ' . $r->status . ')');
    $r = login('cust3', $cust3Mobile, 'Cust3Pass1234', 'Cust3New12345');
    $r = req('cust3', 'GET', '/files/' . $docUuid);
    check($r->status === 403, 'other customer denied document (403, http ' . $r->status . ')');

    // D8: admin password reset invalidates sessions + forces change.
    $cust3UserId = (int)$pdo->query("SELECT id FROM users WHERE mobile = '{$cust3Mobile}'")->fetchColumn();
    $page = req('admin', 'GET', '/admin/users');
    $r = req('admin', 'POST', '/admin/users/' . $cust3UserId . '/reset-password', ['_token' => csrfFrom($page->body)]);
    $usersPage = req('admin', 'GET', '/admin/users');
    $tempPass = '';
    if (preg_match('/رمز موقت کاربر: ([^\\s<]+)/u', $usersPage->body, $m) === 1) { $tempPass = $m[1]; }
    check($tempPass !== '', 'temp password shown once after reset');
    $r = req('cust3', 'GET', '/customer/dashboard');
    check($r->status === 302 && str_contains($r->headers['Location'] ?? '', '/login'), 'old session invalidated after password reset');
    $r = req('cust3b', 'GET', '/login');
    $r = req('cust3b', 'POST', '/login', ['_token' => csrfFrom($r->body), 'identifier' => $cust3Mobile, 'password' => $tempPass]);
    check(str_contains($r->headers['Location'] ?? '', '/change-password'), 'temp password forces change-password gate');
    $page = req('cust3b', 'GET', '/change-password');
    req('cust3b', 'POST', '/change-password', ['_token' => csrfFrom($page->body), 'current_password' => $tempPass, 'new_password' => 'Cust3Final123', 'new_password_confirmation' => 'Cust3Final123']);
    $r = req('cust3b', 'GET', '/customer/dashboard');
    check($r->status === 200, 'customer works after password change');

    // D9: backups — create/verify/download/encrypt/restore/delete.
    $page = req('admin', 'GET', '/admin/backups');
    $r = req('admin', 'POST', '/admin/backups', ['_token' => csrfFrom($page->body), 'include_files' => '1']);
    check($r->status === 302, 'plain backup created');
    $bakId = (int)$pdo->query("SELECT id FROM backup_records WHERE status='completed' ORDER BY id DESC LIMIT 1")->fetchColumn();
    $page = req('admin', 'GET', '/admin/backups');
    $r = req('admin', 'POST', '/admin/backups/' . $bakId . '/verify', ['_token' => csrfFrom($page->body)]);
    $afterVerify = req('admin', 'GET', '/admin/backups');
    check(str_contains($afterVerify->body, 'راستی‌آزمایی موفق'), 'backup verify OK (zip)');
    $r = req('admin', 'GET', '/admin/backups/' . $bakId . '/download');
    check($r->status === 200 && str_starts_with($r->body, 'PK'), 'backup download is a zip');
    $page = req('admin', 'GET', '/admin/backups');
    req('admin', 'POST', '/admin/backups/passphrase', ['_token' => csrfFrom($page->body), 'passphrase' => 'TestPassphrase1234', 'passphrase_confirmation' => 'TestPassphrase1234']);
    $page = req('admin', 'GET', '/admin/backups');
    $r = req('admin', 'POST', '/admin/backups', ['_token' => csrfFrom($page->body), 'encrypted' => '1', 'passphrase' => 'TestPassphrase1234', 'include_files' => '1']);
    $encRow = $pdo->query("SELECT id, file_name, is_encrypted FROM backup_records WHERE status='completed' ORDER BY id DESC LIMIT 1")->fetch();
    check($encRow !== false && (int)$encRow['is_encrypted'] === 1, 'encrypted backup created' . ($encRow === false ? ' (no completed row)' : ' (is_encrypted=' . (int)$encRow['is_encrypted'] . ')'));
    $r = req('admin', 'GET', '/admin/backups/' . (int)$encRow['id'] . '/download');
    check($r->status === 200 && str_starts_with($r->body, 'PETYAR-BACKUP-1'), 'encrypted backup download format');
    // Restore roundtrip into a separate sqlite file.
    $backupService = new \App\Modules\Backup\BackupService($pdo, new \App\Core\SettingsService($pdo), $corePath, null);
    $encPath = $corePath . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'backups' . DIRECTORY_SEPARATOR . $encRow['file_name'];
    $targetFile = $corePath . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'test-restore.sqlite';
    if (is_file($targetFile)) { unlink($targetFile); }
    $targetPdo = new PDO('sqlite:' . $targetFile);
    $targetPdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $restoreResult = $backupService->restoreToPdo($targetPdo, $encPath, 'TestPassphrase1234', false);
    $restoredCustomer = (int)$targetPdo->query("SELECT COUNT(*) FROM customers c JOIN users u ON u.id=c.user_id WHERE u.mobile = '{$customerMobile}'")->fetchColumn();
    $restoredPetStatus = (string)$targetPdo->query("SELECT visit_status FROM pets WHERE id = {$petId}")->fetchColumn();
    check($restoreResult['errors'] === [] && $restoredCustomer === 1 && $restoredPetStatus === 'visited', "restore roundtrip (inserts={$restoreResult['inserts']}, tables={$restoreResult['tables']})");
    $wrongPassThrew = false;
    try {
        $backupService->restoreToPdo($targetPdo, $encPath, 'WrongPassphrase999', false);
    } catch (Throwable) {
        $wrongPassThrew = true;
    }
    check($wrongPassThrew, 'restore with wrong passphrase rejected');
    $targetPdo = null;
    foreach ([$targetFile, $targetFile . '-wal', $targetFile . '-shm'] as $f) { if (is_file($f)) { unlink($f); } }
    // Messenger size-limit skip (no network): enable telegram with max 0-ish via direct settings.
    $settingsSvc = new \App\Core\SettingsService($pdo);
    $settingsSvc->set('backup.telegram_enabled', 'backup', 'true', 'boolean', null, false);
    $settingsSvc->set('backup.telegram_bot_token', 'backup', '123456:test-token', 'string', null, false);
    $settingsSvc->set('backup.telegram_chat_id', 'backup', '99999', 'string', null, false);
    $settingsSvc->set('backup.messenger_max_mb', 'backup', '0', 'integer', null, false);
    $plainRec = $pdo->query("SELECT * FROM backup_records WHERE id = {$bakId}")->fetch();
    $plainPath = $backupService->absolutePath($plainRec);
    if (is_file($plainPath)) { file_put_contents($plainPath, str_repeat("\0", 2 * 1024 * 1024), FILE_APPEND); }
    $freshBackupService = new \App\Modules\Backup\BackupService($pdo, new \App\Core\SettingsService($pdo), $corePath, null);
    $deliveries = $freshBackupService->deliverToMessengers($plainRec);
    $skipStatus = (string)$pdo->query("SELECT status FROM backup_deliveries WHERE backup_record_id = {$bakId} AND channel='telegram' ORDER BY id DESC LIMIT 1")->fetchColumn();
    check(($deliveries['telegram'] ?? '') === 'skipped_size_limit' || $skipStatus === 'skipped_size_limit' || $skipStatus === 'failed', "messenger delivery recorded without network (status={$skipStatus})");
    $settingsSvc->set('backup.telegram_enabled', 'backup', 'false', 'boolean', null, false);
    $page = req('admin', 'GET', '/admin/backups');
    $r = req('admin', 'POST', '/admin/backups/' . $bakId . '/delete', ['_token' => csrfFrom($page->body)]);
    $bakStatus = (string)$pdo->query("SELECT status FROM backup_records WHERE id = {$bakId}")->fetchColumn();
    check($bakStatus === 'pruned', 'backup delete works (pruned)');

    // D10: XLSX export + CSV formula-injection guard.
    $r = req('admin', 'GET', '/admin/reports/export', [], ['format' => 'xlsx']);
    check($r->status === 200 && str_starts_with($r->body, 'PK'), 'xlsx export downloads');
    $xlsxTmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'petyar-test.xlsx';
    file_put_contents($xlsxTmp, $r->body);
    $zip = new ZipArchive();
    $sheetXml = '';
    if ($zip->open($xlsxTmp) === true) {
        $sheetXml = (string)$zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
    }
    @unlink($xlsxTmp);
    check(str_contains($sheetXml, 'APT-'), 'xlsx sheet contains appointment codes');
    check(\App\Modules\Reporting\ReportingService::csvCell('=2+5') === "\"'=2+5\"", 'csv formula injection guard (=)');
    check(\App\Modules\Reporting\ReportingService::csvCell('عادی') === '"عادی"', 'csv normal cell untouched (quoted)');

    // D11: DB lock contention — a second connection holding BEGIN IMMEDIATE blocks booking writes; sequential duplicate is rejected.
    $bookingSvc = new \App\Modules\Booking\BookingService($pdo, new \App\Core\SettingsService($pdo), new \App\Modules\Core\AccessPolicy($pdo), null);
    $adminUserId = (int)$pdo->query("SELECT id FROM users WHERE mobile = '{$adminMobile}'")->fetchColumn();
    $probeData = [
        'customer_id' => $customerId, 'pet_id' => $petId, 'doctor_id' => $doctorId, 'visit_type_id' => $visitTypeId,
        'appointment_date' => $bookDate, 'start_time' => $startTime,
    ];
    $pdo->exec('PRAGMA busy_timeout = 0');
    $pdo2 = new PDO('sqlite:' . $testDb);
    $pdo2->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo2->exec('PRAGMA busy_timeout = 0');
    $pdo2->exec('BEGIN IMMEDIATE');
    $lockError = '';
    try {
        $bookingSvc->createAppointment($probeData, $adminUserId, 'admin', ['source' => 'admin_panel', 'initial_status' => 'confirmed', 'min_notice_minutes' => 0]);
    } catch (Throwable $e) {
        $lockError = $e->getMessage();
    }
    try { $pdo2->exec('ROLLBACK'); } catch (Throwable) {}
    $pdo2 = null;
    check($lockError !== '' && (stripos($lockError, 'lock') !== false || stripos($lockError, 'busy') !== false || stripos($lockError, 'تداخل') !== false || stripos($lockError, 'شلوغ') !== false), 'concurrent write blocked by DB lock: ' . mb_substr($lockError, 0, 60));
    $freshR = req('admin', 'GET', '/api/slots', [], ['doctor_id' => $doctorId, 'date' => $recDate, 'visit_type_id' => $visitTypeId], ['HTTP_ACCEPT' => 'application/json']);
    $freshSlots = json_decode($freshR->body, true)['data']['slots'] ?? [];
    $freshStart = (string)(($freshSlots[count($freshSlots) - 1]['start'] ?? '10:00'));
    $freshData = $probeData;
    $freshData['appointment_date'] = $recDate;
    $freshData['start_time'] = $freshStart;
    $firstOk = false;
    try {
        $bookingSvc->createAppointment($freshData, $adminUserId, 'admin', ['source' => 'admin_panel', 'initial_status' => 'confirmed', 'min_notice_minutes' => 0]);
        $firstOk = true;
    } catch (Throwable) {
    }
    $dupError = '';
    try {
        $bookingSvc->createAppointment($freshData, $adminUserId, 'admin', ['source' => 'admin_panel', 'initial_status' => 'confirmed', 'min_notice_minutes' => 0]);
    } catch (Throwable $e) {
        $dupError = $e->getMessage();
    }
    $slotCount = (int)$pdo->query("SELECT COUNT(*) FROM appointments WHERE doctor_id = {$doctorId} AND appointment_date = '{$recDate}' AND substr(start_time,1,5) = '{$freshStart}' AND status NOT IN ('cancelled','rejected','expired')")->fetchColumn();
    check($firstOk && $dupError !== '' && $slotCount === 1, "exactly one winner for the slot (count={$slotCount})");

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
