<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\App;

/**
 * Read-only operational reports. Aggregations are written in portable SQL
 * (no MySQL-only date functions) so they run on both MySQL and SQLite.
 */
final class ReportService
{
    public function __construct(private readonly App $app)
    {
    }

    /**
     * @return array<string,mixed>
     */
    public function overview(string $from, string $to): array
    {
        $db = $this->app->db();
        $range = [$from, $to];
        $fromDateTime = $from . ' 00:00:00';
        $toDateTime = $to . ' 23:59:59';

        $statusCounts = [];
        foreach ($db->select(
            'SELECT status, COUNT(*) AS total FROM appointments
             WHERE appointment_date BETWEEN ? AND ?
             GROUP BY status',
            $range
        ) as $row) {
            $statusCounts[(string) $row['status']] = (int) $row['total'];
        }

        $appointmentsTotal = array_sum($statusCounts);

        $visitsTotal = (int) $db->scalar(
            'SELECT COUNT(*) FROM visits WHERE visit_date BETWEEN ? AND ?',
            $range
        );

        $completed = $statusCounts['completed'] ?? 0;
        $noShow = ($statusCounts['no_show'] ?? 0) + ($statusCounts['expired'] ?? 0);

        return [
            'from' => $from,
            'to' => $to,
            'appointments_total' => $appointmentsTotal,
            'visits_total' => $visitsTotal,
            'status_counts' => $statusCounts,
            'completion_rate' => $appointmentsTotal > 0 ? round($completed / $appointmentsTotal * 100, 1) : 0.0,
            'no_show_rate' => $appointmentsTotal > 0 ? round($noShow / $appointmentsTotal * 100, 1) : 0.0,
            'new_customers' => (int) $db->scalar(
                'SELECT COUNT(*) FROM customers WHERE created_at BETWEEN ? AND ?',
                [$fromDateTime, $toDateTime]
            ),
            'new_pets' => (int) $db->scalar(
                'SELECT COUNT(*) FROM pets WHERE created_at BETWEEN ? AND ?',
                [$fromDateTime, $toDateTime]
            ),
            'unvisited_pets' => (int) $db->scalar(
                "SELECT COUNT(*) FROM pets WHERE visit_status = 'unvisited' AND is_active = 1 AND deleted_at IS NULL"
            ),
            'doctor_load' => $db->select(
                'SELECT d.full_name, COUNT(a.id) AS total
                 FROM appointments a
                 INNER JOIN doctors d ON d.id = a.doctor_id
                 WHERE a.appointment_date BETWEEN ? AND ?
                 GROUP BY d.id, d.full_name
                 ORDER BY total DESC, d.full_name ASC
                 LIMIT 10',
                $range
            ),
            'visit_type_mix' => $db->select(
                'SELECT vt.name_fa, COUNT(a.id) AS total
                 FROM appointments a
                 INNER JOIN visit_types vt ON vt.id = a.visit_type_id
                 WHERE a.appointment_date BETWEEN ? AND ?
                 GROUP BY vt.id, vt.name_fa
                 ORDER BY total DESC',
                $range
            ),
            'busiest_days' => $db->select(
                'SELECT appointment_date, COUNT(*) AS total
                 FROM appointments
                 WHERE appointment_date BETWEEN ? AND ?
                 GROUP BY appointment_date
                 ORDER BY total DESC, appointment_date ASC
                 LIMIT 7',
                $range
            ),
            'outcomes' => $db->select(
                'SELECT outcome, COUNT(*) AS total
                 FROM visits
                 WHERE visit_date BETWEEN ? AND ?
                 GROUP BY outcome',
                $range
            ),
            'sources' => $db->select(
                'SELECT source, COUNT(*) AS total
                 FROM appointments
                 WHERE appointment_date BETWEEN ? AND ?
                 GROUP BY source',
                $range
            ),
        ];
    }

    /**
     * Flat appointment list for CSV export.
     *
     * @return array<int,array<string,mixed>>
     */
    public function exportRows(string $from, string $to): array
    {
        return $this->app->db()->select(
            'SELECT a.appointment_code, a.appointment_date, a.start_time, a.status, a.source,
                    c.full_name AS customer_name, c.mobile AS customer_mobile,
                    p.name AS pet_name, pt.name_fa AS pet_type_name,
                    d.full_name AS doctor_name, vt.name_fa AS visit_type_name
             FROM appointments a
             INNER JOIN customers c ON c.id = a.customer_id
             INNER JOIN pets p ON p.id = a.pet_id
             INNER JOIN pet_types pt ON pt.id = p.pet_type_id
             INNER JOIN doctors d ON d.id = a.doctor_id
             INNER JOIN visit_types vt ON vt.id = a.visit_type_id
             WHERE a.appointment_date BETWEEN ? AND ?
             ORDER BY a.appointment_date ASC, a.start_time ASC',
            [$from, $to]
        );
    }
}
