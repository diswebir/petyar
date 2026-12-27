<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Services\ReportService;
use App\Support\Jalali;

final class ReportController extends Controller
{
    public function index(Request $request): Response
    {
        [$from, $to] = $this->range($request);

        return $this->view('admin/reports', [
            'from' => $from,
            'to' => $to,
            'report' => (new ReportService($this->app))->overview($from, $to),
        ]);
    }

    public function export(Request $request): Response
    {
        [$from, $to] = $this->range($request);
        $rows = (new ReportService($this->app))->exportRows($from, $to);

        $handle = fopen('php://temp', 'w+');
        if ($handle === false) {
            return $this->redirect('/admin/reports');
        }

        // UTF-8 BOM so Excel opens Persian text correctly.
        fwrite($handle, "\xEF\xBB\xBF");
        fputcsv($handle, ['کد نوبت', 'تاریخ', 'ساعت', 'وضعیت', 'منبع', 'مشتری', 'موبایل', 'حیوان', 'نوع حیوان', 'پزشک', 'نوع مراجعه']);

        foreach ($rows as $row) {
            fputcsv($handle, [
                $row['appointment_code'],
                $row['appointment_date'],
                substr((string) $row['start_time'], 0, 5),
                appointment_status_label((string) $row['status']),
                (string) $row['source'],
                $row['customer_name'],
                $row['customer_mobile'],
                $row['pet_name'],
                $row['pet_type_name'],
                $row['doctor_name'],
                $row['visit_type_name'],
            ]);
        }

        rewind($handle);
        $csv = (string) stream_get_contents($handle);
        fclose($handle);

        return Response::download(
            $csv,
            'petyar-appointments-' . $from . '_' . $to . '.csv',
            'text/csv; charset=UTF-8'
        );
    }

    /** @return array{0:string,1:string} */
    private function range(Request $request): array
    {
        $to = parse_date_input($request->string('to')) ?? local_today();
        $jalali = Jalali::fromIsoDate($to);
        $firstOfMonth = $jalali !== null
            ? Jalali::toIsoDate([$jalali[0], $jalali[1], 1])
            : $to;
        $from = parse_date_input($request->string('from')) ?? $firstOfMonth;

        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        return [$from, $to];
    }
}
