<?php
declare(strict_types=1);

namespace App\Modules\Monitoring;

use PDO;

/** Activity/audit log browsing + retention pruning. */
final class MonitoringService
{
    public function __construct(private PDO $pdo) {}

    /** @return array{rows:list<array<string,mixed>>,total:int} */
    public function activityLogs(array $filters, int $offset, int $limit): array
    {
        $where = ['1 = 1'];
        $params = [];
        foreach (['channel', 'module', 'status', 'level'] as $f) {
            if (!empty($filters[$f])) {
                $where[] = "{$f} = ?";
                $params[] = $filters[$f];
            }
        }
        if (!empty($filters['search'])) {
            $where[] = '(message LIKE ? OR action LIKE ?)';
            $like = '%' . $filters['search'] . '%';
            array_push($params, $like, $like);
        }
        if (!empty($filters['date_from'])) {
            $where[] = 'created_at >= ?';
            $params[] = $filters['date_from'] . ' 00:00:00';
        }
        if (!empty($filters['date_to'])) {
            $where[] = 'created_at <= ?';
            $params[] = $filters['date_to'] . ' 23:59:59';
        }
        $whereSql = implode(' AND ', $where);
        $count = $this->pdo->prepare('SELECT COUNT(*) FROM activity_logs WHERE ' . $whereSql);
        $count->execute($params);
        $total = (int)$count->fetchColumn();
        $stmt = $this->pdo->prepare(
            'SELECT * FROM activity_logs WHERE ' . $whereSql . ' ORDER BY id DESC LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset
        );
        $stmt->execute($params);
        return ['rows' => $stmt->fetchAll(), 'total' => $total];
    }

    /** @return list<array<string,mixed>> */
    public function auditLogs(int $limit = 100): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM audit_logs ORDER BY id DESC LIMIT ' . (int)min(500, max(1, $limit)));
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Health snapshot for admin dashboard/monitoring page. */
    public function health(): array
    {
        $checks = [];
        try {
            $checks['database'] = ['ok' => true, 'detail' => (string)$this->pdo->query('SELECT 1')->fetchColumn()];
        } catch (\Throwable $e) {
            $checks['database'] = ['ok' => false, 'detail' => $e->getMessage()];
        }
        $checks['php'] = ['ok' => version_compare(PHP_VERSION, '8.2.0', '>='), 'detail' => PHP_VERSION];
        foreach (['pdo_mysql', 'mbstring', 'openssl', 'zip', 'gd', 'fileinfo'] as $ext) {
            $checks['ext_' . $ext] = ['ok' => extension_loaded($ext), 'detail' => extension_loaded($ext) ? 'فعال' : 'غیرفعال'];
        }
        try {
            $lastBackup = $this->pdo->query("SELECT MAX(completed_at) FROM backup_records WHERE status = 'completed' AND deleted_at IS NULL")->fetchColumn();
            $checks['last_backup'] = ['ok' => $lastBackup !== false && $lastBackup !== null, 'detail' => $lastBackup ? (string)$lastBackup : '—'];
        } catch (\Throwable) {
            $checks['last_backup'] = ['ok' => false, 'detail' => '—'];
        }
        try {
            $lastCron = $this->pdo->query("SELECT MAX(created_at) FROM activity_logs WHERE channel = 'system' AND action = 'cron.heartbeat'")->fetchColumn();
            $ageOk = $lastCron !== false && $lastCron !== null && (time() - strtotime((string)$lastCron)) < 900;
            $checks['cron_heartbeat'] = ['ok' => $ageOk, 'detail' => $lastCron ? (string)$lastCron : 'ثبت نشده'];
        } catch (\Throwable) {
            $checks['cron_heartbeat'] = ['ok' => false, 'detail' => '—'];
        }
        return $checks;
    }

    public function pruneLogs(int $retentionDays = 90, int $auditRetentionDays = 365): array
    {
        $stmt = $this->pdo->prepare('DELETE FROM activity_logs WHERE created_at < ?');
        $stmt->execute([date('Y-m-d H:i:s', time() - $retentionDays * 86400)]);
        $activity = $stmt->rowCount();
        $stmt2 = $this->pdo->prepare('DELETE FROM audit_logs WHERE created_at < ?');
        $stmt2->execute([date('Y-m-d H:i:s', time() - $auditRetentionDays * 86400)]);
        $audit = $stmt2->rowCount();
        return ['activity' => $activity, 'audit' => $audit];
    }
}
