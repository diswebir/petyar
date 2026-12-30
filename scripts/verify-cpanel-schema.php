<?php
/**
 * Verify a MySQL/MariaDB database imported from database/schema.sql.
 * Usage: DB_HOST=... DB_PORT=3306 DB_DATABASE=... DB_USERNAME=... DB_PASSWORD=... php scripts/verify-cpanel-schema.php
 * Exits non-zero on any failure. Used by GitHub Actions (schema-mysql job).
 */
declare(strict_types=1);
$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$db = getenv('DB_DATABASE') ?: 'petyar';
$user = getenv('DB_USERNAME') ?: 'root';
$pass = getenv('DB_PASSWORD') ?: '';
$fail = 0;
function check(bool $ok, string $label): void { global $fail; echo ($ok ? 'PASS' : 'FAIL') . ' — ' . $label . PHP_EOL; if (!$ok) $fail++; }
try {
    $pdo = new PDO("mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (Throwable $e) { fwrite(STDERR, 'CONNECT FAIL: ' . $e->getMessage() . PHP_EOL); exit(1); }
$expected = ['migrations','users','password_reset_tokens','sessions','cache','cache_locks','jobs','job_batches','failed_jobs','roles','permissions','role_permission','user_role','pet_types','settings','activity_logs','doctors','customers','pets','appointments','medical_records','uploaded_files','notifications','code_sequences','login_attempts','audit_logs'];
$tables = $pdo->query('SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()')->fetchAll(PDO::FETCH_COLUMN);
check(count(array_diff($expected, $tables)) === 0, 'all 26 tables exist (missing: ' . implode(',', array_diff($expected, $tables)) . ')');
$engines = $pdo->query("SELECT DISTINCT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()")->fetchAll(PDO::FETCH_COLUMN);
check($engines === ['InnoDB'], 'all tables InnoDB: ' . implode(',', $engines));
check((int) $pdo->query("SELECT COUNT(*) FROM roles WHERE slug IN ('admin','doctor','customer')")->fetchColumn() === 3, '3 system roles seeded');
check((int) $pdo->query("SELECT COUNT(*) FROM permissions")->fetchColumn() === 16, '16 permissions seeded');
check((int) $pdo->query("SELECT COUNT(*) FROM role_permission WHERE role_id = (SELECT id FROM roles WHERE slug='admin')")->fetchColumn() === 16, 'admin has all permissions');
check((int) $pdo->query("SELECT COUNT(*) FROM pet_types")->fetchColumn() >= 7, 'pet types seeded');
check((int) $pdo->query('SELECT COUNT(*) FROM migrations')->fetchColumn() === 15, '15 migrations marked as run');
check((int) $pdo->query("SELECT COUNT(*) FROM settings WHERE `key`='clinic_name'")->fetchColumn() === 1, 'settings seeded');
check((int) $pdo->query("SELECT COUNT(*) FROM settings WHERE `key` IN ('clinic.name','white_label.primary_color','security.admin_ip_whitelist','pet.max_unvisited_per_customer')")->fetchColumn() === 4, 'typed settings catalog seeded');
check((int) $pdo->query("SELECT COUNT(*) FROM settings WHERE is_public = 1")->fetchColumn() >= 10, 'white-label public settings seeded');
// FK smoke test inside a rolled-back transaction.
$pdo->beginTransaction();
$pdo->exec("INSERT INTO users (full_name, mobile, password, is_active, created_at, updated_at) VALUES ('تست', '09120000000', 'x', 1, NOW(), NOW())");
$uid = (int) $pdo->lastInsertId();
$pdo->exec("INSERT INTO user_role (user_id, role_id, assigned_at) VALUES ({$uid}, 3, NOW())");
$pdo->exec("INSERT INTO customers (user_id, customer_code, first_name, last_name, created_at, updated_at) VALUES ({$uid}, 'CUS-TEST-1', 'تست', 'تست', NOW(), NOW())");
$cid = (int) $pdo->lastInsertId();
$pdo->exec("INSERT INTO pets (customer_id, name, created_at, updated_at) VALUES ({$cid}, 'رکس', NOW(), NOW())");
check((int) $pdo->query('SELECT COUNT(*) FROM pets')->fetchColumn() === 1, 'FK chain user->customer->pet insert works');
$pdo->rollBack();
check((int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0, 'rollback left no test rows');
echo $fail === 0 ? "SCHEMA OK\n" : "SCHEMA FAILED ({$fail})\n";
exit($fail === 0 ? 0 : 1);
