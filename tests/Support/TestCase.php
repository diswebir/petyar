<?php

declare(strict_types=1);

namespace Tests\Support;

use App\Core\App;
use App\Core\Database;
use App\Core\Migrator;
use App\Core\Request;
use App\Core\Response;
use Database\Seeders\EssentialSeeder;

/**
 * Minimal test harness (no PHPUnit / Composer required).
 *
 * Each request boots a fresh App instance (like a real web request) while the
 * SQLite database file and session cookie persist for the whole test.
 */
abstract class TestCase
{
    protected App $app;
    protected Database $db;
    protected string $tempDir;
    protected string $databasePath;
    /** @var array<string,string> */
    protected array $cookies = [];
    public int $assertions = 0;
    protected ?string $lastToken = null;

    public function setUp(): void
    {
        $this->tempDir = sys_get_temp_dir() . '/petyar-test-' . bin2hex(random_bytes(6));
        @mkdir($this->tempDir, 0777, true);
        $this->databasePath = $this->tempDir . '/test.sqlite';

        $this->app = $this->bootApp();
        $this->migrate();
    }

    public function tearDown(): void
    {
        // Close the PDO connection *before* deleting the SQLite files. PHP-wasm
        // (used by the local zero-dependency test runner) surfaces an ErrnoError
        // when SQLite tries to remove a rollback journal of an already-deleted
        // database, so the connection must be gone first.
        $db = $this->app->tryDb();
        $db?->rollback();
        App::forgetInstance();
        unset($this->db, $this->app);
        gc_collect_cycles();

        foreach (glob($this->tempDir . '/*') ?: [] as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }
        @rmdir($this->tempDir);
    }

    protected function bootApp(bool $installed = true): App
    {
        $config = require PET_ROOT . '/config/app.php';
        $config['app']['url'] = 'http://localhost';
        $config['app']['debug'] = true;
        $config['app']['log'] = false;
        if ($this->usesMysql()) {
            $config['db'] = [
                'driver' => 'mysql',
                'path' => '',
                'host' => getenv('PET_TEST_DB_HOST') ?: '127.0.0.1',
                'port' => getenv('PET_TEST_DB_PORT') ?: '3306',
                'database' => getenv('PET_TEST_DB_NAME') ?: 'petyar_test',
                'username' => getenv('PET_TEST_DB_USER') ?: 'root',
                'password' => getenv('PET_TEST_DB_PASS') ?: 'root',
            ];
        } else {
            $config['db'] = [
                'driver' => 'sqlite',
                'path' => $this->databasePath,
                'host' => '',
                'port' => '',
                'database' => '',
                'username' => '',
                'password' => '',
            ];
        }
        $config['security']['hash_cost'] = 4;
        $config['session']['secure'] = false;

        $app = new App(PET_ROOT, $config);
        $app->setInstalled($installed);

        return $app;
    }

    protected function usesMysql(): bool
    {
        return getenv('PET_TEST_DB') === 'mysql';
    }

    protected function migrate(): void
    {
        $app = $this->bootApp();
        $db = $app->db();

        if ($this->usesMysql()) {
            // MySQL is shared by the whole test run: start every test from an
            // empty schema so tests stay independent (SQLite gets a new file).
            $this->dropAllTables($db);
        }

        $migrator = new Migrator($db, PET_ROOT . '/database/migrations');
        $migrator->migrate();
        EssentialSeeder::run($db);
        $this->db = $db;
    }

    protected function dropAllTables(Database $db): void
    {
        $db->execute('SET FOREIGN_KEY_CHECKS = 0');
        $tables = $db->select(
            'SELECT table_name AS table_name FROM information_schema.tables WHERE table_schema = DATABASE()'
        );

        foreach ($tables as $row) {
            $db->execute('DROP TABLE IF EXISTS `' . str_replace('`', '', (string) $row['table_name']) . '`');
        }

        $db->execute('SET FOREIGN_KEY_CHECKS = 1');
    }

    /**
     * Boots a fresh app (fresh session/auth state) and handles the request.
     *
     * @param array<string,mixed> $data
     */
    protected function request(string $method, string $path, array $data = [], array $headers = [], array $files = []): Response
    {
        $this->app = $this->bootApp();

        $server = [
            'REMOTE_ADDR' => '127.0.0.1',
            'HTTP_HOST' => 'localhost',
            'HTTP_USER_AGENT' => 'PetyarTest/1.0',
        ];

        foreach ($headers as $name => $value) {
            $server['HTTP_' . strtoupper(str_replace('-', '_', $name))] = $value;
        }

        $request = Request::create($method, $path, $data, $this->cookies, $files);

        // Provide the current CSRF token for unsafe requests.
        if (strtoupper($method) !== 'GET' && !isset($request->post['_token'])) {
            $request->post['_token'] = $this->csrfToken();
        }

        $response = $this->app->handle($request);

        if (preg_match('/name="_token" value="([a-f0-9]{64})"/', $response->body, $m) === 1) {
            $this->lastToken = $m[1];
        }

        $this->captureCookies($response);
        $this->db = $this->app->db();

        return $response;
    }

    /** @param array<string,mixed> $query */
    /**
     * Builds a fake $_FILES entry backed by a real temporary file so upload
     * handling can be tested without a web server.
     *
     * @return array{name:string,type:string,tmp_name:string,error:int,size:int}
     */
    protected function uploadedFile(string $filename, string $content, string $mime = 'application/pdf'): array
    {
        $path = $this->tempDir . '/upload-' . bin2hex(random_bytes(6)) . '-' . basename($filename);
        file_put_contents($path, $content);

        return [
            'name' => $filename,
            'type' => $mime,
            'tmp_name' => $path,
            'error' => UPLOAD_ERR_OK,
            'size' => strlen($content),
        ];
    }

    protected function storageFileExists(string $storedName): bool
    {
        return is_file(PET_ROOT . '/storage/documents/' . basename($storedName));
    }

    protected function removeStoredFile(string $storedName): void
    {
        $path = PET_ROOT . '/storage/documents/' . basename($storedName);
        if (is_file($path)) {
            unlink($path);
        }
    }

    protected function get(string $path, array $query = []): Response
    {
        if ($query !== []) {
            $path .= (str_contains($path, '?') ? '&' : '?') . http_build_query($query);
        }

        return $this->request('GET', $path);
    }

    /** @param array<string,mixed> $data */
    protected function post(string $path, array $data = []): Response
    {
        return $this->request('POST', $path, $data);
    }

    protected function csrfToken(): string
    {
        if ($this->lastToken === null) {
            $this->get('/login');
        }

        return $this->lastToken ?? str_repeat('0', 64);
    }

    private function captureCookies(Response $response): void
    {
        $cookie = $response->header('Set-Cookie');
        if ($cookie === null) {
            return;
        }

        $parts = explode(';', $cookie);
        $pair = explode('=', array_shift($parts) ?? '', 2);
        if (count($pair) === 2) {
            $this->cookies[$pair[0]] = $pair[1];
        }
    }

    // ---------------------------------------------------------------
    // Factories
    // ---------------------------------------------------------------

    /** @param array<string,mixed> $overrides */
    protected function createUser(string $role, array $overrides = []): array
    {
        $auth = $this->app->auth();
        $now = gmdate('Y-m-d H:i:s');
        $mobile = $overrides['mobile'] ?? '0912' . random_int(1000000, 9999999);
        $password = $overrides['password'] ?? 'Password123';

        $userId = $this->db->insert('users', [
            'full_name' => $overrides['full_name'] ?? 'کاربر تست',
            'mobile' => $mobile,
            'username' => $mobile,
            'password' => $overrides['password_hash'] ?? $auth->hashPassword($password),
            'is_active' => 1,
            'must_change_password' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $roleId = (int) $this->db->scalar('SELECT id FROM roles WHERE slug = ?', [$role]);
        $this->db->insert('user_role', ['user_id' => $userId, 'role_id' => $roleId, 'assigned_at' => $now]);

        return [
            'id' => $userId,
            'mobile' => $mobile,
            'password' => $password,
            'full_name' => $overrides['full_name'] ?? 'کاربر تست',
        ];
    }

    /** @return array<string,mixed> */
    protected function createAdmin(array $overrides = []): array
    {
        return $this->createUser('admin', $overrides);
    }

    /** @return array<string,mixed> */
    protected function createDoctor(array $overrides = []): array
    {
        $user = $this->createUser('doctor', $overrides);
        $now = gmdate('Y-m-d H:i:s');
        $doctorId = $this->db->insert('doctors', [
            'user_id' => $user['id'],
            'full_name' => $user['full_name'],
            'specialty' => 'دامپزشک عمومی',
            'color' => '#0f766e',
            'is_active' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        foreach (range(0, 6) as $weekday) {
            $this->db->insert('doctor_schedules', [
                'doctor_id' => $doctorId,
                'weekday' => $weekday,
                'is_active' => $weekday <= 4 ? 1 : 0,
                'start_time' => '09:00:00',
                'end_time' => '17:00:00',
                'slot_duration' => null,
            ]);
        }

        $user['doctor_id'] = $doctorId;

        return $user;
    }

    /** @return array<string,mixed> */
    protected function createCustomer(array $overrides = []): array
    {
        $now = gmdate('Y-m-d H:i:s');
        $customerId = $this->db->insert('customers', [
            'user_id' => null,
            'full_name' => $overrides['full_name'] ?? 'مشتری تست',
            'mobile' => $overrides['mobile'] ?? '0935' . random_int(1000000, 9999999),
            'national_code' => $overrides['national_code'] ?? null,
            'is_active' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return ['id' => $customerId, 'full_name' => $overrides['full_name'] ?? 'مشتری تست'];
    }

    protected function createCustomerWithLogin(array $overrides = []): array
    {
        $customer = $this->createCustomer($overrides);
        $user = $this->createUser('customer', $overrides + ['mobile' => '0936' . random_int(1000000, 9999999)]);
        $this->db->update('customers', ['user_id' => $user['id']], ['id' => $customer['id']]);
        $customer['user_id'] = $user['id'];
        $customer['mobile'] = $user['mobile'];
        $customer['password'] = $user['password'];

        return $customer;
    }

    protected function createPet(int $customerId, array $overrides = []): array
    {
        $now = gmdate('Y-m-d H:i:s');
        $typeId = (int) $this->db->scalar('SELECT id FROM pet_types ORDER BY id ASC LIMIT 1');

        $petId = $this->db->insert('pets', [
            'customer_id' => $customerId,
            'name' => $overrides['name'] ?? 'پت تست',
            'pet_type_id' => $overrides['pet_type_id'] ?? $typeId,
            'breed_id' => $overrides['breed_id'] ?? null,
            'gender' => $overrides['gender'] ?? 'male',
            'birth_date' => $overrides['birth_date'] ?? null,
            'weight' => $overrides['weight'] ?? null,
            'visit_status' => $overrides['visit_status'] ?? 'unvisited',
            'is_active' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return ['id' => $petId, 'name' => $overrides['name'] ?? 'پت تست'];
    }

    protected function logout(): void
    {
        $this->post('/logout');
    }

    /**
     * Insert an appointment row directly (bypassing slot rules) for view tests.
     *
     * @param array<string,mixed> $overrides
     * @return array<string,mixed>
     */
    protected function createAppointment(int $customerId, int $petId, int $doctorId, array $overrides = []): array
    {
        $now = gmdate('Y-m-d H:i:s');
        $visitTypeId = (int) ($overrides['visit_type_id']
            ?? $this->db->scalar('SELECT id FROM visit_types ORDER BY id ASC LIMIT 1'));
        $start = $overrides['start_time'] ?? '10:00:00';
        $end = $overrides['end_time'] ?? '10:30:00';
        $date = $overrides['appointment_date'] ?? $this->nextWorkingDate();

        $id = $this->db->insert('appointments', [
            'appointment_code' => $overrides['appointment_code'] ?? 'APT-' . strtoupper(bin2hex(random_bytes(3))),
            'customer_id' => $customerId,
            'pet_id' => $petId,
            'doctor_id' => $doctorId,
            'visit_type_id' => $visitTypeId,
            'appointment_date' => $date,
            'start_time' => $start,
            'end_time' => $end,
            'duration_minutes' => 30,
            'buffer_minutes' => 5,
            'blocked_until' => $overrides['blocked_until'] ?? '10:35:00',
            'status' => $overrides['status'] ?? 'confirmed',
            'source' => $overrides['source'] ?? 'admin_panel',
            'customer_notes' => $overrides['customer_notes'] ?? null,
            'internal_notes' => $overrides['internal_notes'] ?? null,
            'created_by' => $overrides['created_by'] ?? null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->db->insert('appointment_status_history', [
            'appointment_id' => $id,
            'from_status' => null,
            'to_status' => $overrides['status'] ?? 'confirmed',
            'changed_by' => $overrides['created_by'] ?? null,
            'reason' => 'test',
            'created_at' => $now,
        ]);

        return ['id' => $id, 'appointment_date' => $date, 'start_time' => $start];
    }

    protected function login(array $user): Response
    {
        // Switching users requires a clean session, otherwise the guest-only
        // login route keeps the previous account.
        if ($this->app->auth()->check()) {
            $this->logout();
        }

        // Refresh the CSRF token for the current session (e.g. after logout).
        $this->get('/login');

        return $this->post('/login', [
            'identifier' => $user['mobile'],
            'password' => $user['password'] ?? 'Password123',
        ]);
    }

    /**
     * Next Saturday (a clinic working day) as an ISO date.
     */
    protected function nextWorkingDate(int $offsetWeeks = 0): string
    {
        $date = local_now()->modify('+' . (2 + $offsetWeeks * 7) . ' days');
        while (\App\Services\BookingService::weekdayIndex($date->format('Y-m-d')) >= 5) {
            $date = $date->modify('+1 day');
        }

        return $date->format('Y-m-d');
    }

    // ---------------------------------------------------------------
    // Assertions
    // ---------------------------------------------------------------

    protected function assertTrue(bool $condition, string $message = 'Expected condition to be true.'): void
    {
        $this->assertions++;
        if (!$condition) {
            throw new AssertionFailed($message);
        }
    }

    protected function assertFalse(bool $condition, string $message = 'Expected condition to be false.'): void
    {
        $this->assertTrue(!$condition, $message);
    }

    protected function assertSame(mixed $expected, mixed $actual, string $message = ''): void
    {
        $this->assertions++;
        if ($expected !== $actual) {
            throw new AssertionFailed(($message !== '' ? $message . ' ' : '')
                . 'Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true));
        }
    }

    protected function assertNotNull(mixed $value, string $message = 'Expected value not to be null.'): void
    {
        $this->assertTrue($value !== null, $message);
    }

    protected function assertCount(int $expected, array $items, string $message = ''): void
    {
        $this->assertSame($expected, count($items), $message !== '' ? $message : 'Unexpected item count.');
    }

    protected function assertStringContains(string $needle, string $haystack, string $message = ''): void
    {
        $this->assertions++;
        if (!str_contains($haystack, $needle)) {
            throw new AssertionFailed(($message !== '' ? $message . ' ' : '')
                . 'Expected to find "' . $needle . '" in response.');
        }
    }

    protected function assertStringNotContains(string $needle, string $haystack, string $message = ''): void
    {
        $this->assertions++;
        if (str_contains($haystack, $needle)) {
            throw new AssertionFailed(($message !== '' ? $message . ' ' : '')
                . 'Did not expect to find "' . $needle . '" in response.');
        }
    }

    protected function assertStatus(Response $response, int $status): void
    {
        $this->assertSame($status, $response->status, 'Unexpected HTTP status. Body: '
            . mb_substr(strip_tags($response->body), 0, 300));
    }

    protected function assertRedirect(Response $response, string $path): void
    {
        $this->assertTrue($response->isRedirect(), 'Expected a redirect, got status ' . $response->status);
        $location = (string) $response->header('Location');
        $this->assertions++;
        if (!str_contains($location, $path)) {
            throw new AssertionFailed('Expected redirect to contain "' . $path . '", got "' . $location . '"');
        }
    }

    protected function assertSee(Response $response, string $text): void
    {
        $this->assertStatus($response, 200);
        $this->assertStringContains($text, $response->body);
    }

    /**
     * @param array<string,mixed> $where
     * @return array<string,mixed>|null
     */
    protected function dbRow(string $table, array $where): ?array
    {
        $conditions = implode(' AND ', array_map(static fn (string $column): string => $column . ' = ?', array_keys($where)));

        return $this->db->first('SELECT * FROM ' . $table . ' WHERE ' . $conditions . ' LIMIT 1', array_values($where));
    }

    protected function dbCount(string $table, array $where = []): int
    {
        $sql = 'SELECT COUNT(*) FROM ' . $table;
        $bindings = [];

        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', array_map(static fn (string $column): string => $column . ' = ?', array_keys($where)));
            $bindings = array_values($where);
        }

        return (int) $this->db->scalar($sql, $bindings);
    }
}
