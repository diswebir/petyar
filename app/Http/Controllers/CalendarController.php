<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Support\Jalali;

final class CalendarController extends Controller
{
    public function index(Request $request): Response
    {
        $today = jalali_today();
        $year = $request->int('year', $today['year']);
        $month = $request->int('month', $today['month']);

        if ($month < 1 || $month > 12) {
            $month = $today['month'];
        }

        if ($year < 1300 || $year > 1500) {
            $year = $today['year'];
        }

        $grid = Jalali::monthGrid($year, $month);
        $db = $this->app->db();
        $counts = [];

        foreach ($grid['days'] as $day) {
            $counts[$day['iso']] = (int) $db->scalar(
                "SELECT COUNT(*) FROM appointments WHERE appointment_date = ? AND status NOT IN ('cancelled', 'expired', 'rejected')",
                [$day['iso']]
            );
        }

        $selected = parse_date_input($request->string('date')) ?? local_today();
        $appointments = (new \App\Services\BookingService($db, $this->app->settings()))->appointmentsForDate($selected);

        $prev = $month === 1 ? ['year' => $year - 1, 'month' => 12] : ['year' => $year, 'month' => $month - 1];
        $next = $month === 12 ? ['year' => $year + 1, 'month' => 1] : ['year' => $year, 'month' => $month + 1];

        return $this->view('admin/calendar', [
            'year' => $year,
            'month' => $month,
            'monthName' => Jalali::monthName($month),
            'cells' => $grid['cells'],
            'counts' => $counts,
            'today' => local_today(),
            'selected' => $selected,
            'appointments' => $appointments,
            'prev' => $prev,
            'next' => $next,
            'weekHeader' => Jalali::WEEK_HEADER,
        ]);
    }
}
