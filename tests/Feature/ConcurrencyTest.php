<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Services\BookingService;
use Tests\Support\TestCase;

/**
 * Two separate PHP processes try to book the same slot at the same moment.
 *
 * This is the only test that proves the reservation lock works on a real
 * server database (MySQL/InnoDB). It runs only when PET_TEST_DB=mysql and the
 * proc_* functions are available (i.e. the GitHub Actions MySQL job); on
 * SQLite / PHP-WASM it is reported as passed with a skip note.
 */
final class ConcurrencyTest extends TestCase
{
    public function testParallelBookingsOnlyOneWins(): void
    {
        if (!$this->usesMysql() || !function_exists('proc_open')) {
            echo "# concurrency-race-skipped (needs PET_TEST_DB=mysql + proc_open)\n";
            $this->assertTrue(true, 'MySQL multi-process race test skipped in this environment.');

            return;
        }

        echo "# concurrency-race-executed-on-mysql\n";

        $admin = $this->createAdmin();
        $doctor = $this->createDoctor();
        $customer = $this->createCustomer();
        $pet = $this->createPet((int) $customer['id']);
        $date = $this->nextWorkingDate();
        $visitTypeId = (int) $this->db->scalar('SELECT id FROM visit_types ORDER BY id ASC LIMIT 1');

        $slots = (new BookingService($this->db, $this->app->settings()))
            ->availableSlots((int) $doctor['doctor_id'], $date, $visitTypeId);
        $this->assertTrue($slots !== [], 'No slot available for the race test.');

        $gate = $this->tempDir . '/booking-race.gate';
        $args = [
            (int) $admin['id'],
            (int) $customer['id'],
            (int) $pet['id'],
            (int) $doctor['doctor_id'],
            $visitTypeId,
            $date,
            substr((string) $slots[0]['start'], 0, 5),
        ];

        $processes = [];
        foreach ([1, 2] as $worker) {
            $command = array_merge([PHP_BINARY, PET_ROOT . '/tests/Support/booking_worker.php', $gate], array_map('strval', $args));
            $descriptors = [1 => ['pipe', 'w'], 2 => ['pipe', 'w']];
            $process = proc_open($command, $descriptors, $pipes, PET_ROOT, $this->workerEnv());
            $this->assertTrue(is_resource($process), 'Could not start booking worker ' . $worker);
            $processes[] = [$process, $pipes];
        }

        touch($gate);

        $results = [];
        foreach ($processes as [$process, $pipes]) {
            $stdout = stream_get_contents($pipes[1]) ?: '';
            $stderr = stream_get_contents($pipes[2]) ?: '';
            fclose($pipes[1]);
            fclose($pipes[2]);
            proc_close($process);

            $decoded = json_decode(trim($stdout), true);
            $this->assertTrue(is_array($decoded), 'Worker output was not JSON: ' . $stdout . ' ' . $stderr);
            $results[] = $decoded;
        }

        $successes = array_values(array_filter($results, static fn (array $r): bool => ($r['ok'] ?? false) === true));
        $failures = array_values(array_filter($results, static fn (array $r): bool => ($r['ok'] ?? true) === false));

        $this->assertCount(1, $successes, 'Expected exactly one successful booking, got: ' . json_encode($results, JSON_UNESCAPED_UNICODE));
        $this->assertCount(1, $failures, 'Expected exactly one rejected booking, got: ' . json_encode($results, JSON_UNESCAPED_UNICODE));
        $this->assertSame(1, $this->dbCount('appointments'), 'Double booking happened: two rows were stored.');
    }

    /** @return array<string,string> */
    private function workerEnv(): array
    {
        $env = [];
        foreach (['PET_TEST_DB', 'PET_TEST_DB_HOST', 'PET_TEST_DB_PORT', 'PET_TEST_DB_NAME', 'PET_TEST_DB_USER', 'PET_TEST_DB_PASS', 'PATH'] as $name) {
            $value = getenv($name);
            if ($value !== false) {
                $env[$name] = $value;
            }
        }
        $env['PET_TEST_DB'] = 'mysql';

        return $env;
    }
}
