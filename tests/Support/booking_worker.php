<?php

declare(strict_types=1);

/**
 * Worker used by ConcurrencyTest to attempt a booking from a separate PHP
 * process (so the two requests really run in parallel against MySQL).
 *
 * Usage:
 *   php booking_worker.php <gate-file> <user-id> <customer-id> <pet-id> <doctor-id> <visit-type-id> <iso-date> <HH:MM>
 *
 * Output: one JSON line {ok: bool, error?: string, id?: int}
 */

require __DIR__ . '/bootstrap.php';

use App\Core\App;
use App\Services\BookingService;

$argv = $_SERVER['argv'];
if (count($argv) < 9) {
    fwrite(STDERR, "missing arguments\n");
    exit(2);
}

[, $gate, $userId, $customerId, $petId, $doctorId, $visitTypeId, $date, $time] = $argv;

$config = require PET_ROOT . '/config/app.php';
$config['app']['url'] = 'http://localhost';
$config['app']['debug'] = false;
$config['app']['log'] = false;
$config['security']['hash_cost'] = 4;
$config['session']['secure'] = false;
$config['db'] = [
    'driver' => 'mysql',
    'path' => '',
    'host' => getenv('PET_TEST_DB_HOST') ?: '127.0.0.1',
    'port' => getenv('PET_TEST_DB_PORT') ?: '3306',
    'database' => getenv('PET_TEST_DB_NAME') ?: 'petyar_test',
    'username' => getenv('PET_TEST_DB_USER') ?: 'root',
    'password' => getenv('PET_TEST_DB_PASS') ?: 'root',
];

$app = new App(PET_ROOT, $config);
$app->setInstalled(true);

// Wait for the parent to open the gate so both workers hit the database
// within the same few milliseconds.
$deadline = microtime(true) + 5.0;
while (!is_file($gate) && microtime(true) < $deadline) {
    usleep(2000);
}

try {
    $appointment = (new BookingService($app->db(), $app->settings()))->book([
        'customer_id' => (int) $customerId,
        'pet_id' => (int) $petId,
        'doctor_id' => (int) $doctorId,
        'visit_type_id' => (int) $visitTypeId,
        'appointment_date' => (string) $date,
        'start_time' => substr((string) $time, 0, 5),
    ], ['user_id' => (int) $userId, 'roles' => ['admin'], 'customer_id' => null], 'admin_panel');

    echo json_encode(['ok' => true, 'id' => (int) $appointment['id']], JSON_UNESCAPED_UNICODE) . PHP_EOL;
    exit(0);
} catch (Throwable $e) {
    echo json_encode(['ok' => false, 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE) . PHP_EOL;
    exit(0);
}
