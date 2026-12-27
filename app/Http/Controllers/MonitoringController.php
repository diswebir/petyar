<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

final class MonitoringController extends Controller
{
    public function index(Request $request): Response
    {
        $db = $this->app->db();
        $page = max(1, $request->int('page', 1));
        $perPage = 40;
        $offset = ($page - 1) * $perPage;
        $channel = $request->string('channel');

        $where = [];
        $bindings = [];

        if ($channel !== '') {
            $where[] = 'l.channel = ?';
            $bindings[] = $channel;
        }

        $whereSql = $where === [] ? '' : 'WHERE ' . implode(' AND ', $where);
        $total = (int) $db->scalar('SELECT COUNT(*) FROM activity_logs l ' . $whereSql, $bindings);

        $logs = $db->select(
            'SELECT l.*, u.full_name AS user_name
             FROM activity_logs l
             LEFT JOIN users u ON u.id = l.user_id
             ' . $whereSql . '
             ORDER BY l.id DESC
             LIMIT ' . $perPage . ' OFFSET ' . $offset,
            $bindings
        );

        $failedLogins = (int) $db->scalar(
            'SELECT COUNT(*) FROM login_attempts WHERE successful = 0 AND attempted_at >= ?',
            [gmdate('Y-m-d H:i:s', time() - 86400)]
        );

        return $this->view('admin/monitoring', [
            'logs' => $logs,
            'page' => $page,
            'pages' => max(1, (int) ceil($total / $perPage)),
            'total' => $total,
            'channel' => $channel,
            'channels' => ['auth', 'crm', 'pets', 'booking', 'medical', 'doctors', 'settings', 'backup'],
            'failedLogins' => $failedLogins,
            'recentAudit' => $db->select('SELECT * FROM audit_logs ORDER BY id DESC LIMIT 20'),
        ]);
    }
}
