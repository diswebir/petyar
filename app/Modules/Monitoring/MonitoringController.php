<?php
declare(strict_types=1);

namespace App\Modules\Monitoring;

use App\Core\Controller;
use App\Core\Response;

final class MonitoringController extends Controller
{
    public function index(array $params): Response
    {
        [$page, $perPage, $offset] = $this->pagination();
        $filters = [
            'channel' => $this->q('channel'), 'module' => $this->q('module'), 'status' => $this->q('status'),
            'level' => $this->q('level'), 'search' => $this->q('search'),
            'date_from' => $this->jalaliQueryDate('date_from') ?? '', 'date_to' => $this->jalaliQueryDate('date_to') ?? '',
        ];
        $service = new MonitoringService($this->ctx->pdo);
        $result = $service->activityLogs($filters, $offset, $perPage);
        return $this->view('admin/logs/index', [
            'logs' => $result['rows'], 'total' => $result['total'], 'page' => $page, 'perPage' => $perPage,
            'filters' => $filters, 'auditLogs' => $service->auditLogs(50), 'health' => $service->health(),
        ]);
    }

    public function exportCsv(array $params): Response
    {
        $filters = [
            'channel' => $this->q('channel'), 'module' => $this->q('module'), 'status' => $this->q('status'),
            'level' => $this->q('level'), 'search' => $this->q('search'),
            'date_from' => $this->jalaliQueryDate('date_from') ?? '', 'date_to' => $this->jalaliQueryDate('date_to') ?? '',
        ];
        $result = (new MonitoringService($this->ctx->pdo))->activityLogs($filters, 0, 5000);
        $out = "\xEF\xBB\xBF" . "زمان,کانال,ماژول,عملیات,وضعیت,سطح,کاربر,پیام\r\n";
        foreach ($result['rows'] as $row) {
            $cells = [
                jalali((string)$row['created_at'], 'Y/m/d H:i'), $row['channel'], $row['module'], $row['action'],
                $row['status'], $row['level'], $row['actor_role'], $row['message'],
            ];
            $out .= implode(',', array_map(static fn($v) => ReportingCsv::cell((string)$v), $cells)) . "\r\n";
        }
        return new Response(200, $out, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="activity-logs.csv"',
        ]);
    }
}

/** Local CSV cell helper (delegates to ReportingService guard). */
final class ReportingCsv
{
    public static function cell(string $value): string
    {
        return \App\Modules\Reporting\ReportingService::csvCell($value);
    }
}
