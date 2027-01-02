<?php
declare(strict_types=1);

namespace App\Modules\Reporting;

use App\Core\Controller;
use App\Core\Response;
use App\Modules\Doctors\DoctorService;

final class ReportingController extends Controller
{
    private function filters(): array
    {
        return [
            'status' => $this->q('status'), 'date_from' => $this->jalaliQueryDate('date_from') ?? '', 'date_to' => $this->jalaliQueryDate('date_to') ?? '',
            'doctor_id' => $this->q('doctor_id'), 'customer_id' => $this->q('customer_id'),
        ];
    }

    public function index(array $params): Response
    {
        $service = new ReportingService($this->ctx->pdo);
        $isDoctor = $this->ctx->auth->hasRole('doctor');
        $view = $isDoctor ? 'doctor/reports' : 'admin/reports/index';
        return $this->view($view, [
            'rows' => $service->appointmentsReport($this->ctx->auth, $this->filters(), 200),
            'filters' => $this->filters(),
            'statusCounts' => $service->appointmentStatusCounts($this->ctx->auth),
            'statusLabels' => ReportingService::statusLabels(),
            'doctors' => $isDoctor ? [] : (new DoctorService($this->ctx->pdo))->listFor($this->ctx->auth),
        ]);
    }

    public function exportCsv(array $params): Response
    {
        $service = new ReportingService($this->ctx->pdo);
        $rows = $service->appointmentsReport($this->ctx->auth, $this->filters(), 5000);
        if ($this->q('format') === 'xlsx') {
            $xlsx = $service->appointmentsXlsx($rows);
            $this->ctx->logger?->log('activity', 'reports', 'reports.exported', 'خروجی Excel گزارش نوبت‌ها (' . count($rows) . ' ردیف)');
            return new Response(200, $xlsx, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="appointments-report.xlsx"',
            ]);
        }
        $csv = $service->appointmentsCsv($rows);
        $this->ctx->logger?->log('activity', 'reports', 'reports.exported', 'خروجی CSV گزارش نوبت‌ها (' . count($rows) . ' ردیف)');
        return new Response(200, $csv, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="appointments-report.csv"',
        ]);
    }
}
