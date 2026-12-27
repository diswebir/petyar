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
 *  Phase D: hardening (lockout, ownership, backup/restore, XLSX, DB lock).
 *  Phase E: reschedule + remaining workflows (holidays/leaves, reject/no-show,
 *           archive/toggle, taxonomy, notes, monitoring, retention, expiry).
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

    // ================= Phase E: workflows & remaining coverage (v0.3.0) =================
    echo "Phase E: workflows & coverage\n";
    $pdo->exec('PRAGMA busy_timeout = 5000');
    $setupSettings = new \App\Core\SettingsService($pdo);
    $setupSettings->set('booking.max_active_per_customer', 'booking', '50', 'integer', null, false);
    $setupSettings->set('booking.max_daily_per_customer', 'booking', '20', 'integer', null, false);
    $setupSettings->set('booking.max_weekly_per_customer', 'booking', '50', 'integer', null, false);
    $adminUserIdE = (int)$pdo->query("SELECT id FROM users WHERE mobile = '{$adminMobile}'")->fetchColumn();
    $customerUserIdE = (int)$pdo->query("SELECT user_id FROM customers WHERE id = {$customerId}")->fetchColumn();

    $slotsFor = static function (string $date, ?int $vt = null) use ($doctorId, $visitTypeId): array {
        $r = req('admin', 'GET', '/api/slots', [], ['doctor_id' => $doctorId, 'date' => $date, 'visit_type_id' => $vt ?? $visitTypeId], ['HTTP_ACCEPT' => 'application/json']);
        return json_decode($r->body, true)['data']['slots'] ?? [];
    };
    $bookViaAdmin = static function (string $date, string $time) use ($customerId, $petId, $doctorId, $visitTypeId): int {
        $page = req('admin', 'GET', '/admin/appointments/create');
        $r = req('admin', 'POST', '/admin/appointments', [
            '_token' => csrfFrom($page->body),
            'customer_id' => (string)$customerId, 'pet_id' => (string)$petId,
            'doctor_id' => (string)$doctorId, 'visit_type_id' => (string)$visitTypeId,
            'appointment_date_gregorian' => $date, 'appointment_date' => jalali($date, 'Y/m/d'),
            'start_time' => $time,
        ]);
        return preg_match('#/admin/appointments/(\d+)#', $r->headers['Location'] ?? '', $m) === 1 ? (int)$m[1] : 0;
    };
    $futureDowDate = static function (int $fromDays, int $toDays, array $exclude = []): ?string {
        for ($i = $fromDays; $i <= $toDays; $i++) {
            $d = date('Y-m-d', strtotime("+{$i} days"));
            if (Jalali::weekdaySaturdayFirst($d) <= 5 && !in_array($d, $exclude, true)) {
                return $d;
            }
        }
        return null;
    };

    // E1: reschedule success — same day, overlapping-own-slot move (self excluded from blockers).
    $recSlotsNow = $slotsFor($recDate);
    check($recSlotsNow !== [], 'E: slots available on recDate for reschedule tests');
    $r1Time = (string)$recSlotsNow[0]['start'];
    $r1Id = $bookViaAdmin($recDate, $r1Time);
    check($r1Id > 0, 'E1: baseline appointment booked for reschedule');
    $r1Plus20 = date('H:i', strtotime($recDate . ' ' . $r1Time . ' +20 minutes'));
    $page = req('admin', 'GET', '/admin/appointments/' . $r1Id);
    check(str_contains($page->body, '/reschedule'), 'E1: admin show page renders reschedule form');
    $r = req('admin', 'POST', '/admin/appointments/' . $r1Id . '/reschedule', [
        '_token' => csrfFrom($page->body),
        'appointment_date_gregorian' => $recDate, 'appointment_date' => jalali($recDate, 'Y/m/d'),
        'start_time' => $r1Plus20,
    ]);
    $r1Start = (string)$pdo->query("SELECT substr(start_time,1,5) FROM appointments WHERE id = {$r1Id}")->fetchColumn();
    check($r->status === 302 && $r1Start === $r1Plus20, "E1: reschedule same-day success ({$r1Start})");
    $histCount = (int)$pdo->query("SELECT COUNT(*) FROM appointment_status_history WHERE appointment_id = {$r1Id} AND reason LIKE '%تغییر زمان%'")->fetchColumn();
    check($histCount >= 1, 'E1: reschedule recorded in status history');
    $notifCount = (int)$pdo->query("SELECT COUNT(*) FROM notifications WHERE user_id = {$customerUserIdE} AND type = 'appointment.rescheduled'")->fetchColumn();
    check($notifCount >= 1, 'E1: customer notified about reschedule');
    $actCount = (int)$pdo->query("SELECT COUNT(*) FROM activity_logs WHERE action = 'appointment.rescheduled'")->fetchColumn();
    check($actCount >= 1, 'E1: reschedule written to activity log');

    // E2: reschedule to occupied slot rejected, original untouched.
    $slotsAfter = $slotsFor($recDate);
    $r2Time = '';
    foreach ($slotsAfter as $s) {
        if ((string)$s['start'] >= date('H:i', strtotime($recDate . ' ' . $r1Time . ' +3 hours'))) { $r2Time = (string)$s['start']; break; }
    }
    $r2Id = $r2Time !== '' ? $bookViaAdmin($recDate, $r2Time) : 0;
    check($r2Id > 0, 'E2: second appointment booked at later slot');
    $page = req('admin', 'GET', '/admin/appointments/' . $r1Id);
    req('admin', 'POST', '/admin/appointments/' . $r1Id . '/reschedule', [
        '_token' => csrfFrom($page->body),
        'appointment_date_gregorian' => $recDate, 'appointment_date' => jalali($recDate, 'Y/m/d'),
        'start_time' => $r2Time,
    ]);
    $r1StartAfter = (string)$pdo->query("SELECT substr(start_time,1,5) FROM appointments WHERE id = {$r1Id}")->fetchColumn();
    check($r1StartAfter === $r1Plus20, "E2: occupied-slot reschedule rejected, original intact ({$r1StartAfter})");

    // E3: completed appointment cannot be rescheduled.
    $apptBefore = $pdo->query("SELECT appointment_date, substr(start_time,1,5) AS t FROM appointments WHERE id = {$apptId}")->fetch();
    $page = req('admin', 'GET', '/admin/appointments/' . $apptId);
    req('admin', 'POST', '/admin/appointments/' . $apptId . '/reschedule', [
        '_token' => csrfFrom($page->body),
        'appointment_date_gregorian' => $recDate, 'appointment_date' => jalali($recDate, 'Y/m/d'),
        'start_time' => '08:00',
    ]);
    $apptAfter = $pdo->query("SELECT appointment_date, substr(start_time,1,5) AS t FROM appointments WHERE id = {$apptId}")->fetch();
    check($apptBefore['appointment_date'] === $apptAfter['appointment_date'] && $apptBefore['t'] === $apptAfter['t'], 'E3: completed appointment reschedule blocked');

    // E4: same-time reschedule is a no-op error.
    $page = req('admin', 'GET', '/admin/appointments/' . $r1Id);
    req('admin', 'POST', '/admin/appointments/' . $r1Id . '/reschedule', [
        '_token' => csrfFrom($page->body),
        'appointment_date_gregorian' => $recDate, 'appointment_date' => jalali($recDate, 'Y/m/d'),
        'start_time' => $r1Plus20,
    ]);
    $r1StartE4 = (string)$pdo->query("SELECT substr(start_time,1,5) FROM appointments WHERE id = {$r1Id}")->fetchColumn();
    check($r1StartE4 === $r1Plus20, 'E4: same-time reschedule rejected without change');

    // E5: non-admin reschedule attempts blocked.
    $r = req('customer', 'POST', '/customer/appointments/' . $r1Id . '/reschedule', ['start_time' => '08:00']);
    check($r->status === 404, "E5: customer reschedule endpoint does not exist (404, got {$r->status})");
    $page = req('doctor', 'GET', '/doctor/appointments/' . $r1Id);
    $r = req('doctor', 'POST', '/admin/appointments/' . $r1Id . '/reschedule', [
        '_token' => csrfFrom($page->body),
        'appointment_date_gregorian' => $recDate, 'appointment_date' => jalali($recDate, 'Y/m/d'),
        'start_time' => '08:00',
    ]);
    $r1StartE5 = (string)$pdo->query("SELECT substr(start_time,1,5) FROM appointments WHERE id = {$r1Id}")->fetchColumn();
    check($r->status === 403 && $r1StartE5 === $r1Plus20, "E5: doctor cannot reschedule via admin endpoint (403, got {$r->status})");

    // E6: reschedule to another day.
    $newDay = null; $newDayTime = '';
    for ($i = 1; $i <= 21 && $newDay === null; $i++) {
        $d = date('Y-m-d', strtotime($recDate . " +{$i} days"));
        if (Jalali::weekdaySaturdayFirst($d) > 5) { continue; }
        $sl = $slotsFor($d);
        if ($sl !== []) { $newDay = $d; $newDayTime = (string)$sl[0]['start']; }
    }
    $page = req('admin', 'GET', '/admin/appointments/' . $r1Id);
    req('admin', 'POST', '/admin/appointments/' . $r1Id . '/reschedule', [
        '_token' => csrfFrom($page->body),
        'appointment_date_gregorian' => $newDay, 'appointment_date' => jalali((string)$newDay, 'Y/m/d'),
        'start_time' => $newDayTime,
    ]);
    $r1NewDate = (string)$pdo->query("SELECT appointment_date FROM appointments WHERE id = {$r1Id}")->fetchColumn();
    check($newDay !== null && $r1NewDate === $newDay, "E6: reschedule to another day success ({$r1NewDate})");

    // E7: clinic holiday (closed) removes all slots; deleting it restores them.
    $holidayDate = null;
    for ($i = 3; $i <= 40 && $holidayDate === null; $i++) {
        $d = date('Y-m-d', strtotime("+{$i} days"));
        if (Jalali::weekdaySaturdayFirst($d) === $bookDow && $d !== $recDate && $d !== $newDay) { $holidayDate = $d; }
    }
    $page = req('admin', 'GET', '/admin/schedules');
    req('admin', 'POST', '/admin/schedules/holidays', [
        '_token' => csrfFrom($page->body),
        'exception_date_gregorian' => $holidayDate, 'exception_date' => jalali((string)$holidayDate, 'Y/m/d'),
        'exception_type' => 'closed', 'title' => 'تعطیلی تست فاز E',
    ]);
    check($holidayDate !== null && $slotsFor((string)$holidayDate) === [], 'E7: closed holiday yields no slots');
    $holidayId = (int)$pdo->query("SELECT id FROM holidays_and_exceptions WHERE exception_date = '{$holidayDate}' ORDER BY id DESC LIMIT 1")->fetchColumn();
    $page = req('admin', 'GET', '/admin/schedules');
    req('admin', 'POST', '/admin/schedules/holidays/' . $holidayId . '/delete', ['_token' => csrfFrom($page->body)]);
    check($slotsFor((string)$holidayDate) !== [], 'E7: slots return after holiday deletion');

    // E8: approved doctor leave removes slots that day only.
    $leaveDate = null;
    for ($i = 3; $i <= 47 && $leaveDate === null; $i++) {
        $d = date('Y-m-d', strtotime("+{$i} days"));
        if (Jalali::weekdaySaturdayFirst($d) === $bookDow && $d !== $recDate && $d !== $newDay && $d !== $holidayDate) { $leaveDate = $d; }
    }
    check($leaveDate !== null && $slotsFor((string)$leaveDate) !== [], 'E8: slots exist on leave date before leave');
    $page = req('admin', 'GET', '/admin/doctors/' . $doctorId . '/schedule');
    req('admin', 'POST', '/admin/doctors/' . $doctorId . '/leaves', [
        '_token' => csrfFrom($page->body),
        'exception_type' => 'leave',
        'start_date_gregorian' => $leaveDate, 'start_date' => jalali((string)$leaveDate, 'Y/m/d'),
        'end_date_gregorian' => $leaveDate, 'end_date' => jalali((string)$leaveDate, 'Y/m/d'),
        'reason' => 'مرخصی تستی',
    ]);
    check($leaveDate !== null && $slotsFor((string)$leaveDate) === [], 'E8: doctor leave day has no slots');
    check($slotsFor($recDate) !== [], 'E8: other days still have slots');

    // E9: long visit type reduces slot count on the same day.
    $page = req('admin', 'GET', '/admin/schedules');
    req('admin', 'POST', '/admin/schedules/visit-types', [
        '_token' => csrfFrom($page->body),
        'name_fa' => 'ویزیت طولانی تست', 'duration_override_minutes' => '120', 'buffer_override_minutes' => '0',
        'is_clinical' => '1', 'allow_customer_booking' => '1', 'is_active' => '1',
    ]);
    $longVtId = (int)$pdo->query("SELECT id FROM visit_types WHERE name_fa = 'ویزیت طولانی تست' ORDER BY id DESC LIMIT 1")->fetchColumn();
    $normalCount = count($slotsFor($bookDate));
    $longCount = $longVtId > 0 ? count($slotsFor($bookDate, $longVtId)) : 0;
    check($longVtId > 0 && $longCount > 0 && $longCount < $normalCount, "E9: 120-min visit type yields fewer slots ({$longCount} < {$normalCount})");
    if ($longVtId > 0) {
        $page = req('admin', 'GET', '/admin/schedules');
        req('admin', 'POST', '/admin/schedules/visit-types/' . $longVtId . '/delete', ['_token' => csrfFrom($page->body)]);
    }

    // E10: customer pending booking -> doctor rejects with reason + notification.
    $slotsNow = $slotsFor($recDate);
    $page = req('customer', 'GET', '/customer/book');
    $r = req('customer', 'POST', '/customer/book', [
        '_token' => csrfFrom($page->body),
        'pet_id' => (string)$petId, 'doctor_id' => (string)$doctorId, 'visit_type_id' => (string)$visitTypeId,
        'appointment_date_gregorian' => $recDate, 'appointment_date' => jalali($recDate, 'Y/m/d'),
        'start_time' => (string)$slotsNow[0]['start'],
    ]);
    $pendingId = (int)$pdo->query("SELECT id FROM appointments WHERE customer_id = {$customerId} AND status = 'pending' ORDER BY id DESC LIMIT 1")->fetchColumn();
    check($pendingId > 0, 'E10: customer booking creates pending appointment');
    $page = req('doctor', 'GET', '/doctor/appointments/' . $pendingId);
    req('doctor', 'POST', '/doctor/appointments/' . $pendingId . '/reject', ['_token' => csrfFrom($page->body), 'reason' => 'ظرفیت تست']);
    $rejStatus = (string)$pdo->query("SELECT status FROM appointments WHERE id = {$pendingId}")->fetchColumn();
    $rejNotif = (int)$pdo->query("SELECT COUNT(*) FROM notifications WHERE user_id = {$customerUserIdE} AND type = 'appointment.rejected'")->fetchColumn();
    check($rejStatus === 'rejected' && $rejNotif >= 1, "E10: doctor reject works + customer notified ({$rejStatus})");

    // E11: no-show flow.
    $slotsNow = $slotsFor($recDate);
    $nsId = $bookViaAdmin($recDate, (string)$slotsNow[0]['start']);
    $page = req('admin', 'GET', '/admin/appointments/' . $nsId);
    req('admin', 'POST', '/admin/appointments/' . $nsId . '/no-show', ['_token' => csrfFrom($page->body)]);
    $nsStatus = $nsId > 0 ? (string)$pdo->query("SELECT status FROM appointments WHERE id = {$nsId}")->fetchColumn() : '';
    check($nsStatus === 'no_show', "E11: no-show transition ({$nsStatus})");

    // E12: admin cancel with reason.
    $slotsNow = $slotsFor($recDate);
    $cxId = $bookViaAdmin($recDate, (string)$slotsNow[0]['start']);
    $page = req('admin', 'GET', '/admin/appointments/' . $cxId);
    req('admin', 'POST', '/admin/appointments/' . $cxId . '/cancel', ['_token' => csrfFrom($page->body), 'reason' => 'لغو تستی فاز E']);
    $cxRow = $cxId > 0 ? $pdo->query("SELECT status, cancellation_reason FROM appointments WHERE id = {$cxId}")->fetch() : false;
    check($cxRow !== false && $cxRow['status'] === 'cancelled' && $cxRow['cancellation_reason'] === 'لغو تستی فاز E', 'E12: admin cancel stores reason');

    // E13: customer cancels recurring series -> future occurrences cancelled.
    $seriesId = (int)$pdo->query("SELECT id FROM recurring_appointment_series WHERE customer_id = {$customerId} AND deleted_at IS NULL ORDER BY id DESC LIMIT 1")->fetchColumn();
    $page = req('customer', 'GET', '/customer/recurring');
    req('customer', 'POST', '/customer/recurring/' . $seriesId . '/cancel', ['_token' => csrfFrom($page->body), 'reason' => 'لغو سری تستی']);
    $seriesStatus = (string)$pdo->query("SELECT status FROM recurring_appointment_series WHERE id = {$seriesId}")->fetchColumn();
    $seriesCancelled = (int)$pdo->query("SELECT COUNT(*) FROM appointments WHERE recurring_series_id = {$seriesId} AND status = 'cancelled'")->fetchColumn();
    check($seriesId > 0 && $seriesStatus === 'cancelled' && $seriesCancelled >= 2, "E13: series cancelled with occurrences ({$seriesCancelled})");

    // E20: notifications page + read-all.
    $r = req('customer', 'GET', '/notifications');
    check($r->status === 200 && str_contains($r->body, 'تغییر زمان نوبت'), 'E20: customer sees reschedule notification');
    req('customer', 'POST', '/notifications/read-all', ['_token' => csrfFrom($r->body)]);
    $unread = (int)$pdo->query("SELECT COUNT(*) FROM notifications WHERE user_id = {$customerUserIdE} AND read_at IS NULL")->fetchColumn();
    check($unread === 0, 'E20: read-all marks notifications read');

    // E14/E17/E29: cust3 archive/restore, toggle-active, password change.
    $cust3Id = (int)$pdo->query("SELECT id FROM customers WHERE user_id = (SELECT id FROM users WHERE mobile = '{$cust3Mobile}')")->fetchColumn();
    $cust3UserId = (int)$pdo->query("SELECT id FROM users WHERE mobile = '{$cust3Mobile}'")->fetchColumn();
    $page = req('admin', 'GET', '/admin/customers/' . $cust3Id);
    req('admin', 'POST', '/admin/customers/' . $cust3Id . '/archive', ['_token' => csrfFrom($page->body)]);
    $r = login('cust3arch', $cust3Mobile, 'Cust3Final123', 'Cust3Final123');
    check(str_contains($r->headers['Location'] ?? '', '/login'), 'E14: archived customer cannot log in');
    $page = req('admin', 'GET', '/admin/customers', [], ['archived' => '1']);
    req('admin', 'POST', '/admin/customers/' . $cust3Id . '/restore', ['_token' => csrfFrom($page->body)]);
    $r = login('cust3back', $cust3Mobile, 'Cust3Final123', 'Cust3Final123');
    check(!str_ends_with($r->headers['Location'] ?? '', '/login'), 'E14: restored customer can log in again');
    $page = req('admin', 'GET', '/admin/users');
    req('admin', 'POST', '/admin/users/' . $cust3UserId . '/toggle-active', ['_token' => csrfFrom($page->body)]);
    $r = login('cust3off', $cust3Mobile, 'Cust3Final123', 'Cust3Final123');
    check(str_contains($r->headers['Location'] ?? '', '/login'), 'E17: deactivated by admin cannot log in');
    $page = req('admin', 'GET', '/admin/users');
    req('admin', 'POST', '/admin/users/' . $cust3UserId . '/toggle-active', ['_token' => csrfFrom($page->body)]);
    $page = req('cust3b', 'GET', '/change-password');
    req('cust3b', 'POST', '/change-password', ['_token' => csrfFrom($page->body), 'current_password' => 'Cust3Final123', 'new_password' => 'Cust3Final456', 'new_password_confirmation' => 'Cust3Final456']);
    $r = login('cust3old', $cust3Mobile, 'Cust3Final123', 'Cust3Final123');
    check(str_contains($r->headers['Location'] ?? '', '/login'), 'E29: old password rejected after change');
    $r = login('cust3new', $cust3Mobile, 'Cust3Final456', 'Cust3Final456');
    check(!str_ends_with($r->headers['Location'] ?? '', '/login'), 'E29: new password works after change');

    // E15: pet archive removes pet from medical page.
    $page = req('admin', 'GET', '/admin/customers/' . $customerId . '/pets/create');
    req('admin', 'POST', '/admin/customers/' . $customerId . '/pets', [
        '_token' => csrfFrom($page->body), 'name' => 'میمی', 'pet_type_id' => (string)$typeId, 'gender' => 'female',
    ]);
    $pet2Id = (int)$pdo->query("SELECT id FROM pets WHERE customer_id = {$customerId} AND name = 'میمی' ORDER BY id DESC LIMIT 1")->fetchColumn();
    $page = req('admin', 'GET', '/admin/pets/' . $pet2Id);
    req('admin', 'POST', '/admin/pets/' . $pet2Id . '/archive', ['_token' => csrfFrom($page->body)]);
    $pet2Deleted = (string)$pdo->query("SELECT deleted_at FROM pets WHERE id = {$pet2Id}")->fetchColumn();
    $r = req('admin', 'GET', '/pets/' . $pet2Id . '/medical');
    check($pet2Id > 0 && $pet2Deleted !== '' && $r->status === 403, "E15: archived pet medical page denied (http {$r->status})");

    // E16: archived doctor has no slots.
    $tempDoctorMobile = '0912005' . str_pad($suffix, 4, '0', STR_PAD_LEFT);
    $page = req('admin', 'GET', '/admin/doctors/create');
    req('admin', 'POST', '/admin/doctors', [
        '_token' => csrfFrom($page->body),
        'first_name' => 'پزشک', 'last_name' => 'موقت', 'specialty' => 'تست', 'mobile' => $tempDoctorMobile,
        'password' => 'TempDoctor123', 'default_visit_duration_minutes' => '30', 'default_buffer_minutes' => '10', 'is_accepting_bookings' => '1',
    ]);
    $tempDoctorId = (int)$pdo->query("SELECT id FROM doctors WHERE user_id = (SELECT id FROM users WHERE mobile = '{$tempDoctorMobile}')")->fetchColumn();
    $page = req('admin', 'GET', '/admin/doctors/' . $tempDoctorId);
    req('admin', 'POST', '/admin/doctors/' . $tempDoctorId . '/archive', ['_token' => csrfFrom($page->body)]);
    $r = req('admin', 'GET', '/api/slots', [], ['doctor_id' => $tempDoctorId, 'date' => $bookDate, 'visit_type_id' => $visitTypeId], ['HTTP_ACCEPT' => 'application/json']);
    $archDecoded = json_decode($r->body, true);
    $archSlots = $archDecoded['data']['slots'] ?? null;
    $tempDeleted = (string)$pdo->query("SELECT deleted_at FROM doctors WHERE id = {$tempDoctorId}")->fetchColumn();
    check($tempDoctorId > 0 && $tempDeleted !== '' && ($archSlots === [] || ($archDecoded['ok'] ?? true) === false), 'E16: archived doctor yields no slots');

    // E21: taxonomy breed create + delete.
    $page = req('admin', 'GET', '/admin/taxonomy');
    req('admin', 'POST', '/admin/taxonomy/breeds', [
        '_token' => csrfFrom($page->body), 'pet_type_id' => (string)$typeId, 'name_fa' => 'نژاد تستی فاز E', 'name_en' => 'TestBreedE',
    ]);
    $breedId = (int)$pdo->query("SELECT id FROM pet_breeds WHERE name_fa = 'نژاد تستی فاز E' ORDER BY id DESC LIMIT 1")->fetchColumn();
    check($breedId > 0, 'E21: breed created from taxonomy page');
    $page = req('admin', 'GET', '/admin/taxonomy');
    req('admin', 'POST', '/admin/taxonomy/breeds/' . $breedId . '/delete', ['_token' => csrfFrom($page->body)]);
    $breedDeletedAt = (string)$pdo->query("SELECT deleted_at FROM pet_breeds WHERE id = {$breedId}")->fetchColumn();
    check($breedDeletedAt !== '', 'E21: breed soft-deleted');

    // E22: customer note add + delete.
    $page = req('admin', 'GET', '/admin/customers/' . $customerId);
    req('admin', 'POST', '/admin/customers/' . $customerId . '/notes', ['_token' => csrfFrom($page->body), 'body' => 'یادداشت تستی فاز E', 'visible_to_doctor' => '1']);
    $noteId = (int)$pdo->query("SELECT id FROM customer_notes WHERE customer_id = {$customerId} AND body = 'یادداشت تستی فاز E' ORDER BY id DESC LIMIT 1")->fetchColumn();
    $r = req('admin', 'GET', '/admin/customers/' . $customerId);
    check($noteId > 0 && str_contains($r->body, 'یادداشت تستی فاز E'), 'E22: customer note visible on customer page');
    req('admin', 'POST', "/admin/customers/{$customerId}/notes/{$noteId}/delete", ['_token' => csrfFrom($r->body)]);
    $noteDeletedAt = (string)$pdo->query("SELECT deleted_at FROM customer_notes WHERE id = {$noteId}")->fetchColumn();
    check($noteDeletedAt !== '', 'E22: customer note soft-deleted');

    // E23: assign doctor to a fresh customer; doctor list then shows the customer.
    $cust4Mobile = '0912006' . str_pad($suffix, 4, '0', STR_PAD_LEFT);
    $page = req('admin', 'GET', '/admin/customers/create');
    req('admin', 'POST', '/admin/customers', [
        '_token' => csrfFrom($page->body), 'first_name' => 'رضا', 'last_name' => 'اختصاصی', 'mobile' => $cust4Mobile, 'password' => 'Cust4Pass1234',
    ]);
    $cust4Id = (int)$pdo->query("SELECT id FROM customers WHERE user_id = (SELECT id FROM users WHERE mobile = '{$cust4Mobile}')")->fetchColumn();
    $page = req('admin', 'GET', '/admin/customers/' . $cust4Id);
    req('admin', 'POST', '/admin/customers/' . $cust4Id . '/assign-doctor', ['_token' => csrfFrom($page->body), 'doctor_id' => (string)$doctorId]);
    $assigned = (int)$pdo->query("SELECT COUNT(*) FROM doctor_customer_assignments WHERE customer_id = {$cust4Id} AND doctor_id = {$doctorId} AND is_active = 1")->fetchColumn();
    $r = req('doctor', 'GET', '/doctor/customers');
    check($assigned >= 1 && str_contains($r->body, 'اختصاصی'), 'E23: doctor assignment effective (doctor list shows customer)');

    // E24: customer search.
    $custCode = (string)$pdo->query("SELECT customer_code FROM customers WHERE id = {$customerId}")->fetchColumn();
    $r = req('admin', 'GET', '/admin/customers', [], ['search' => 'مشتری']);
    check($r->status === 200 && str_contains($r->body, $custCode), 'E24: customer search finds customer by name fragment');

    // E25: report export status filter.
    $completedCode = (string)$pdo->query("SELECT appointment_code FROM appointments WHERE id = {$apptId}")->fetchColumn();
    $r = req('admin', 'GET', '/admin/reports/export', [], ['status' => 'completed']);
    check($r->status === 200 && str_contains($r->body, $completedCode), 'E25: completed-only export contains completed appointment');
    $r = req('admin', 'GET', '/admin/reports/export', [], ['status' => 'rejected']);
    check($r->status === 200 && !str_contains($r->body, $completedCode), 'E25: rejected-only export excludes completed appointment');

    // E19: monitoring logs page + export contain reschedule activity.
    $r = req('admin', 'GET', '/admin/logs');
    check($r->status === 200, 'E19: logs page renders');
    $r = req('admin', 'GET', '/admin/logs/export');
    check($r->status === 200 && str_contains($r->body, 'appointment.rescheduled'), 'E19: logs export contains reschedule action');

    // E26: settings messenger token preservation (blank keeps stored).
    $page = req('admin', 'GET', '/admin/settings');
    req('admin', 'POST', '/admin/settings', ['_token' => csrfFrom($page->body), 'backup_telegram_bot_token' => 'tok-secret-123', 'backup_telegram_chat_id' => '555']);
    $tok1 = (new \App\Core\SettingsService($pdo))->string('backup.telegram_bot_token', '');
    $page = req('admin', 'GET', '/admin/settings');
    req('admin', 'POST', '/admin/settings', ['_token' => csrfFrom($page->body), 'backup_telegram_bot_token' => '', 'backup_telegram_chat_id' => '777']);
    $svcAfter = new \App\Core\SettingsService($pdo);
    check($tok1 === 'tok-secret-123' && $svcAfter->string('backup.telegram_bot_token', '') === 'tok-secret-123' && $svcAfter->string('backup.telegram_chat_id', '') === '777', 'E26: blank token preserves stored secret, chat id updates');

    // E28: logout invalidates the session.
    login('logoutjar', $customerMobile, $customerNewPass, $customerNewPass);
    $page = req('logoutjar', 'GET', '/customer/dashboard');
    req('logoutjar', 'POST', '/logout', ['_token' => csrfFrom($page->body)]);
    $r = req('logoutjar', 'GET', '/customer/dashboard');
    check($r->status === 302 && str_contains($r->headers['Location'] ?? '', '/login'), 'E28: after logout protected page redirects to login');

    // E30: doctor manages own schedule (create + update own row).
    $doctorDow = $futureDowDate(30, 60);
    $unusedDow = null;
    for ($d = 0; $d <= 6; $d++) {
        $cnt = (int)$pdo->query("SELECT COUNT(*) FROM doctor_schedules WHERE doctor_id = {$doctorId} AND day_of_week = {$d} AND is_active = 1 AND approval_status = 'approved'")->fetchColumn();
        if ($cnt === 0) { $unusedDow = $d; break; }
    }
    $page = req('doctor', 'GET', '/doctor/schedule');
    req('doctor', 'POST', '/doctor/schedule', [
        '_token' => csrfFrom($page->body),
        'day_of_week' => (string)$unusedDow, 'start_time' => '09:00', 'end_time' => '17:00', 'is_active' => '1',
    ]);
    $ownSchedId = (int)$pdo->query("SELECT id FROM doctor_schedules WHERE doctor_id = {$doctorId} AND day_of_week = {$unusedDow} ORDER BY id DESC LIMIT 1")->fetchColumn();
    $page = req('doctor', 'GET', '/doctor/schedule');
    req('doctor', 'POST', '/doctor/schedule/' . $ownSchedId . '/update', [
        '_token' => csrfFrom($page->body),
        'day_of_week' => (string)$unusedDow, 'start_time' => '09:00', 'end_time' => '18:00', 'is_active' => '1',
    ]);
    $ownEnd = (string)$pdo->query("SELECT substr(end_time,1,5) FROM doctor_schedules WHERE id = {$ownSchedId}")->fetchColumn();
    check($ownSchedId > 0 && $ownEnd === '18:00', "E30: doctor creates and updates own schedule ({$ownEnd})");

    // E31: backup retention prune keeps only newest when max_retained=1.
    $backupSvcE = new \App\Modules\Backup\BackupService($pdo, new \App\Core\SettingsService($pdo), $corePath, null);
    $bk1 = $backupSvcE->create(['trigger' => 'manual', 'encrypted' => false, 'include_files' => false], $adminUserIdE);
    sleep(1);
    $bk2 = $backupSvcE->create(['trigger' => 'manual', 'encrypted' => false, 'include_files' => false], $adminUserIdE);
    (new \App\Core\SettingsService($pdo))->set('backup.max_retained', 'backup', '1', 'integer', null, false);
    $prunedCount = (new \App\Modules\Backup\BackupService($pdo, new \App\Core\SettingsService($pdo), $corePath, null))->pruneOld();
    $bk2Alive = (string)$pdo->query("SELECT deleted_at FROM backup_records WHERE id = " . (int)$bk2['id'])->fetchColumn();
    $bk1Gone = (string)$pdo->query("SELECT deleted_at FROM backup_records WHERE id = " . (int)$bk1['id'])->fetchColumn();
    check($prunedCount >= 1 && ($bk2Alive === null || $bk2Alive === '') && $bk1Gone !== '' && $bk1Gone !== null, "E31: retention prune keeps newest only (pruned={$prunedCount})");
    (new \App\Core\SettingsService($pdo))->set('backup.max_retained', 'backup', '10', 'integer', null, false);

    // E32: pending expiry (cron path via service).
    $slotsNow = $slotsFor($recDate);
    $expBooking = new \App\Modules\Booking\BookingService($pdo, new \App\Core\SettingsService($pdo), new \App\Modules\Core\AccessPolicy($pdo), null);
    $expId = 0;
    try {
        $created = $expBooking->createAppointment([
            'customer_id' => $customerId, 'pet_id' => $petId, 'doctor_id' => $doctorId, 'visit_type_id' => $visitTypeId,
            'appointment_date' => $recDate, 'start_time' => (string)$slotsNow[0]['start'],
        ], (int)$pdo->query("SELECT user_id FROM customers WHERE id = {$customerId}")->fetchColumn(), 'customer', ['source' => 'customer_panel', 'initial_status' => 'pending', 'min_notice_minutes' => 0]);
        $expId = (int)$created['id'];
    } catch (Throwable) {
    }
    if ($expId > 0) {
        $pdo->prepare("UPDATE appointments SET expires_at = ? WHERE id = ?")->execute([date('Y-m-d H:i:s', time() - 3600), $expId]);
        $expBooking->expirePending();
    }
    $expStatus = $expId > 0 ? (string)$pdo->query("SELECT status FROM appointments WHERE id = {$expId}")->fetchColumn() : '';
    check($expStatus === 'expired', "E32: pending appointment expires past deadline ({$expStatus})");

    // E33: pet avatar upload by owner + download.
    $tmpPng = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'petyar-test-avatar.png';
    file_put_contents($tmpPng, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAwMCAO+ip1sAAAAASUVORK5CYII='));
    $page = req('customer', 'GET', '/customer/pets/' . $petId);
    $avatarRequest = new Request('POST', '/customer/pets/' . $petId . '/avatar', [], ['_token' => csrfFrom($page->body)], $jars['customer'] ?? [], [
        'avatar' => ['name' => 'avatar.png', 'tmp_name' => $tmpPng, 'size' => filesize($tmpPng), 'error' => UPLOAD_ERR_OK, 'type' => 'image/png'],
    ], ['REMOTE_ADDR' => '127.0.0.1', 'HTTP_USER_AGENT' => 'petyar-tests/1.0']);
    $r = $app->handle($avatarRequest);
    foreach (array_filter(explode("\n", (string)($r->headers['Set-Cookie'] ?? ''))) as $line) {
        $pair = trim(explode(';', $line)[0]);
        if (str_contains($pair, '=')) { [$n, $v] = explode('=', $pair, 2); $jars['customer'][$n] = urldecode($v); }
    }
    $avatarUuid = (string)$pdo->query("SELECT f.uuid FROM pets p JOIN uploaded_files f ON f.id = p.avatar_file_id WHERE p.id = {$petId}")->fetchColumn();
    check($avatarUuid !== '', 'E33: pet avatar uploaded by owner');
    $r = req('customer', 'GET', '/files/' . $avatarUuid);
    check($r->status === 200, 'E33: owner can download pet avatar');

    // E34: allergy add + toggle, vaccination add (doctor).
    $page = req('doctor', 'GET', '/pets/' . $petId . '/medical');
    req('doctor', 'POST', '/pets/' . $petId . '/allergies', ['_token' => csrfFrom($page->body), 'allergen' => 'بادام‌زمینی تست', 'allergy_type' => 'food', 'severity' => 'moderate', 'reaction' => 'خارش']);
    $allergyId = (int)$pdo->query("SELECT id FROM pet_allergies WHERE pet_id = {$petId} AND allergen = 'بادام‌زمینی تست' ORDER BY id DESC LIMIT 1")->fetchColumn();
    check($allergyId > 0, 'E34: allergy recorded by doctor');
    $page = req('doctor', 'GET', '/pets/' . $petId . '/medical');
    req('doctor', 'POST', '/pets/' . $petId . '/allergies/' . $allergyId . '/toggle', ['_token' => csrfFrom($page->body)]);
    $allergyActive = (int)$pdo->query("SELECT is_active FROM pet_allergies WHERE id = {$allergyId}")->fetchColumn();
    check($allergyActive === 0, 'E34: allergy toggled inactive');
    $page = req('doctor', 'GET', '/pets/' . $petId . '/medical');
    req('doctor', 'POST', '/pets/' . $petId . '/vaccinations', [
        '_token' => csrfFrom($page->body), 'vaccine_name' => 'واکسن هاری تستی',
        'administered_date_gregorian' => date('Y-m-d'), 'administered_date' => jalali(date('Y-m-d'), 'Y/m/d'),
    ]);
    $vacCount = (int)$pdo->query("SELECT COUNT(*) FROM vaccination_records WHERE pet_id = {$petId} AND vaccine_name = 'واکسن هاری تستی'")->fetchColumn();
    check($vacCount >= 1, 'E34: vaccination recorded by doctor');

    // E35: calendar pages render for admin and doctor.
    $r = req('admin', 'GET', '/admin/calendar');
    check($r->status === 200, 'E35: admin calendar renders');
    $r = req('doctor', 'GET', '/doctor/calendar');
    check($r->status === 200, 'E35: doctor calendar renders');

    // E37: customer profile update.
    $page = req('customer', 'GET', '/customer/profile');
    req('customer', 'POST', '/customer/profile/update', [
        '_token' => csrfFrom($page->body), 'first_name' => 'سارای', 'last_name' => 'مشتری', 'mobile' => $customerMobile,
    ]);
    $newFirst = (string)$pdo->query("SELECT first_name FROM customers WHERE id = {$customerId}")->fetchColumn();
    check($newFirst === 'سارای', "E37: customer updated own first name ({$newFirst})");
    $page = req('customer', 'GET', '/customer/profile');
    req('customer', 'POST', '/customer/profile/update', [
        '_token' => csrfFrom($page->body), 'first_name' => 'سارا', 'last_name' => 'مشتری', 'mobile' => $customerMobile,
    ]);

    // E38: slots API edge cases.
    $r = req('admin', 'GET', '/api/slots', [], ['doctor_id' => $doctorId, 'date' => '2020-01-01', 'visit_type_id' => $visitTypeId], ['HTTP_ACCEPT' => 'application/json']);
    $pastSlots = json_decode($r->body, true)['data']['slots'] ?? null;
    check($pastSlots === [], 'E38: past date yields no slots');
    $r = req('admin', 'GET', '/api/slots', [], ['date' => $bookDate], ['HTTP_ACCEPT' => 'application/json']);
    check($r->status === 422, "E38: missing doctor_id rejected 422 (got {$r->status})");

    // E18 (last, disruptive): removing appointments.view from doctor role blocks doctor panel; restore after.
    $doctorRoleId = (int)$pdo->query("SELECT id FROM roles WHERE slug = 'doctor'")->fetchColumn();
    $viewPermId = (int)$pdo->query("SELECT id FROM permissions WHERE slug = 'appointments.view'")->fetchColumn();
    $permsBefore = array_map('intval', $pdo->query("SELECT permission_id FROM role_permission WHERE role_id = {$doctorRoleId}")->fetchAll(PDO::FETCH_COLUMN));
    $permsWithout = array_values(array_filter($permsBefore, static fn($p) => $p !== $viewPermId));
    $page = req('admin', 'GET', '/admin/roles');
    req('admin', 'POST', '/admin/roles/' . $doctorRoleId . '/permissions', ['_token' => csrfFrom($page->body), 'permissions' => $permsWithout]);
    $r = req('doctor', 'GET', '/doctor/appointments');
    check($r->status === 403, "E18: doctor loses panel access after permission removal (got {$r->status})");
    $page = req('admin', 'GET', '/admin/roles');
    req('admin', 'POST', '/admin/roles/' . $doctorRoleId . '/permissions', ['_token' => csrfFrom($page->body), 'permissions' => $permsBefore]);
    $r = req('doctor', 'GET', '/doctor/appointments');
    check($r->status === 200, 'E18: doctor access restored after permission re-grant');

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
