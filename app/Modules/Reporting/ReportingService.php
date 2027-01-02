<?php
declare(strict_types=1);

namespace App\Modules\Reporting;

use App\Core\Auth;
use PDO;

/** Reporting queries + CSV export (UTF-8 BOM, formula-injection safe). */
final class ReportingService
{
    public function __construct(private PDO $pdo) {}

    /**
     * Appointments report rows (scoped like BookingService::listFor but without pagination cap for export when $limit=null).
     * @param array<string,mixed> $filters status,date_from,date_to,doctor_id,customer_id
     * @return list<array<string,mixed>>
     */
    public function appointmentsReport(Auth $auth, array $filters, ?int $limit = 500): array
    {
        $where = ['1 = 1'];
        $params = [];
        if ($auth->hasRole('doctor')) {
            $where[] = 'a.doctor_id = ?';
            $params[] = $auth->doctorId();
        } elseif ($auth->hasRole('customer')) {
            $where[] = 'a.customer_id = ?';
            $params[] = $auth->customerId();
        }
        if (!empty($filters['status'])) {
            $where[] = 'a.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['date_from'])) {
            $where[] = 'a.appointment_date >= ?';
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = 'a.appointment_date <= ?';
            $params[] = $filters['date_to'];
        }
        if (!empty($filters['doctor_id'])) {
            $where[] = 'a.doctor_id = ?';
            $params[] = (int)$filters['doctor_id'];
        }
        if (!empty($filters['customer_id'])) {
            $where[] = 'a.customer_id = ?';
            $params[] = (int)$filters['customer_id'];
        }
        $whereSql = implode(' AND ', $where);
        $sql = 'SELECT a.appointment_code, a.appointment_date, a.start_time, a.end_time, a.status, a.source,
                       vt.name_fa AS visit_type_name,
                       c.first_name AS customer_first_name, c.last_name AS customer_last_name, c.customer_code,
                       p.name AS pet_name, p.pet_code,
                       d.first_name AS doctor_first_name, d.last_name AS doctor_last_name
                FROM appointments a
                JOIN visit_types vt ON vt.id = a.visit_type_id
                JOIN customers c ON c.id = a.customer_id
                JOIN pets p ON p.id = a.pet_id
                JOIN doctors d ON d.id = a.doctor_id
                WHERE ' . $whereSql . ' ORDER BY a.appointment_date DESC, a.start_time DESC';
        if ($limit !== null) {
            $sql .= ' LIMIT ' . (int)$limit;
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Status labels (fa) shared by reports and views. */
    /**
     * XLSX export of appointment report rows (same fields as appointmentsCsv).
     * @param list<array<string,mixed>> $rows
     */
    public function appointmentsXlsx(array $rows): string
    {
        $labels = self::statusLabels();
        $headers = ['کد نوبت', 'تاریخ', 'شروع', 'پایان', 'وضعیت', 'منبع', 'نوع مراجعه', 'مشتری', 'کد مشتری', 'حیوان', 'کد حیوان', 'پزشک'];
        $data = [];
        foreach ($rows as $r) {
            $data[] = [
                $r['appointment_code'] ?? '', $r['appointment_date'] ?? '', $r['start_time'] ?? '', $r['end_time'] ?? '',
                $labels[$r['status'] ?? ''] ?? ($r['status'] ?? ''), $r['source'] ?? '', $r['visit_type_name'] ?? '',
                trim(($r['customer_first_name'] ?? '') . ' ' . ($r['customer_last_name'] ?? '')), $r['customer_code'] ?? '',
                $r['pet_name'] ?? '', $r['pet_code'] ?? '',
                trim(($r['doctor_first_name'] ?? '') . ' ' . ($r['doctor_last_name'] ?? '')),
            ];
        }
        return \App\Core\XlsxWriter::build($headers, $data, 'گزارش نوبت‌ها');
    }

    public static function statusLabels(): array
    {
        return [
            'pending' => 'در انتظار تأیید',
            'confirmed' => 'تأییدشده',
            'in_progress' => 'در حال انجام',
            'completed' => 'تکمیل‌شده',
            'cancelled' => 'لغوشده',
            'rejected' => 'ردشده',
            'no_show' => 'عدم حضور',
            'expired' => 'منقضی',
        ];
    }

    /**
     * Build CSV (UTF-8 BOM) from report rows.
     * @param list<array<string,mixed>> $rows
     */
    public function appointmentsCsv(array $rows): string
    {
        $labels = self::statusLabels();
        $out = "\xEF\xBB\xBF";
        $out .= "کد نوبت,تاریخ شمسی,شروع,پایان,وضعیت,نوع مراجعه,مشتری,کد مشتری,حیوان,کد حیوان,پزشک,منبع\r\n";
        foreach ($rows as $r) {
            $cells = [
                $r['appointment_code'],
                jalali((string)$r['appointment_date'], 'Y/m/d'),
                substr((string)$r['start_time'], 0, 5),
                substr((string)$r['end_time'], 0, 5),
                $labels[$r['status']] ?? $r['status'],
                $r['visit_type_name'],
                trim((string)$r['customer_first_name'] . ' ' . (string)$r['customer_last_name']),
                $r['customer_code'],
                $r['pet_name'],
                $r['pet_code'],
                trim((string)$r['doctor_first_name'] . ' ' . (string)$r['doctor_last_name']),
                $r['source'],
            ];
            $out .= implode(',', array_map(static fn($c) => self::csvCell((string)$c), $cells)) . "\r\n";
        }
        return $out;
    }

    /** Quote + neutralize formula injection (=, +, -, @, tab/CR prefixes). */
    public static function csvCell(string $value): string
    {
        if ($value !== '' && preg_match('/^\s*[=+\-@\t\r]/', $value) === 1) {
            $value = "'" . $value;
        }
        return '"' . str_replace('"', '""', $value) . '"';
    }

    /** @return array<string,int> counts by status */
    public function appointmentStatusCounts(Auth $auth): array
    {
        $where = '1 = 1';
        $params = [];
        if ($auth->hasRole('doctor')) {
            $where .= ' AND doctor_id = ?';
            $params[] = $auth->doctorId();
        } elseif ($auth->hasRole('customer')) {
            $where .= ' AND customer_id = ?';
            $params[] = $auth->customerId();
        }
        $stmt = $this->pdo->prepare("SELECT status, COUNT(*) AS c FROM appointments WHERE {$where} GROUP BY status");
        $stmt->execute($params);
        $out = [];
        foreach ($stmt->fetchAll() as $r) {
            $out[(string)$r['status']] = (int)$r['c'];
        }
        return $out;
    }
}
