<?php
namespace App\Controllers;

use App\Models\AppointmentModel;
use App\Models\PetModel;
use App\Models\UserModel;
use App\Models\SettingModel;
use App\Services\BookingService;
use App\Services\NotificationService;

class AppointmentController
{
    private function appts(): AppointmentModel { return new AppointmentModel(db()); }

    private function roleBase(): string
    {
        return match (current_role()) {
            'admin' => '/admin/appointments',
            'doctor' => '/doctor/appointments',
            'customer' => '/customer/appointments',
            default => '/login',
        };
    }

    private function filtersFromGet(): array
    {
        $f = [];
        $jalali = trim(get_param('jalali_date'));
        if ($jalali !== '') {
            $g = \Jalali::parseInput($jalali);
            if ($g !== null) $f['date'] = $g;
        }
        if (!empty($_GET['date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$_GET['date'])) $f['date'] = (string)$_GET['date'];
        $status = get_param('status');
        if (in_array($status, ['pending','confirmed','completed','cancelled','no_show'], true)) $f['status'] = $status;
        if (get_param('doctor_id') !== '') $f['doctor_id'] = (int)get_param('doctor_id');
        return $f;
    }

    public function indexAdmin(): void
    {
        require_role(['admin']); require_perm('appointments.view');
        $f = $this->filtersFromGet();
        view('appointments/list', [
            'title' => 'نوبت‌ها', 'appointments' => $this->appts()->listFiltered($f),
            'filters' => $f, 'doctors' => (new UserModel(db()))->listAllDoctors(), 'role' => 'admin',
        ]);
    }

    public function indexDoctor(): void
    {
        $u = require_role(['doctor']); require_perm('appointments.view');
        $f = $this->filtersFromGet();
        $f['doctor_id'] = (int)$u['id'];
        view('appointments/list', ['title' => 'نوبت‌های من', 'appointments' => $this->appts()->listFiltered($f), 'filters' => $f, 'doctors' => [], 'role' => 'doctor']);
    }

    public function indexCustomer(): void
    {
        $u = require_role(['customer']); require_perm('appointments.view');
        $f = $this->filtersFromGet();
        $f['customer_id'] = (int)$u['id'];
        view('appointments/list', ['title' => 'نوبت‌های من', 'appointments' => $this->appts()->listFiltered($f), 'filters' => $f, 'doctors' => [], 'role' => 'customer']);
    }

    private function createForm(string $role): void
    {
        $pdo = db();
        $users = new UserModel($pdo);
        $me = current_user();
        $selCustomer = null; $selDoctor = null; $selService = null; $selDateGreg = null; $selDateJalali = '';

        if ($role === 'customer') { $selCustomer = (int)$me['id']; $selDoctor = (int)get_param('doctor_id') ?: null; }
        elseif ($role === 'doctor') { $selDoctor = (int)$me['id']; $selCustomer = (int)get_param('customer_id') ?: null; }
        else { $selCustomer = (int)get_param('customer_id') ?: null; $selDoctor = (int)get_param('doctor_id') ?: null; }

        $selService = (int)get_param('service_id') ?: null;
        $selDateJalali = get_param('jalali_date');
        if ($selDateJalali !== '') $selDateGreg = \Jalali::parseInput($selDateJalali);

        $customers = [];
        if ($role === 'admin') $customers = $users->listByRole('customer', '', 200);
        elseif ($role === 'doctor') {
            $ids = $users->customerIdsForDoctor((int)$me['id']);
            if ($ids) {
                $ph = implode(',', array_map('intval', $ids));
                $customers = $pdo->query("SELECT u.* FROM users u WHERE u.id IN ($ph) ORDER BY u.full_name")->fetchAll();
            }
        } else {
            $customers = [$users->findById((int)$me['id'])];
        }

        $pets = [];
        if ($selCustomer) $pets = (new PetModel($pdo))->listForOwner($selCustomer);

        $slots = null;
        $availabilityNote = null;
        if ($selDoctor && $selDateGreg) {
            $settings = (new SettingModel($pdo))->all();
            $booking = new BookingService($pdo, $settings);
            $slots = $booking->slotsFor($selDoctor, $selService, $selDateGreg);
            $availabilityNote = $booking->availabilityNote($selDoctor, $selDateGreg);
        }

        view('appointments/appointment_form', [
            'title' => 'ثبت نوبت جدید',
            'role' => $role,
            'customers' => $customers,
            'doctors' => $users->listBookableDoctors(),
            'services' => (new PetModel($pdo))->serviceTypes(),
            'pets' => $pets,
            'slots' => $slots,
            'selCustomer' => $selCustomer, 'selDoctor' => $selDoctor, 'selService' => $selService,
            'selDateGreg' => $selDateGreg, 'selDateJalali' => $selDateJalali, 'availabilityNote' => $availabilityNote,
        ]);
    }

    public function createAdmin(): void { require_role(['admin']); require_perm('appointments.create'); $this->createForm('admin'); }
    public function createDoctor(): void { require_role(['doctor']); require_perm('appointments.create'); $this->createForm('doctor'); }
    public function createCustomer(): void { require_role(['customer']); require_perm('appointments.create'); $this->createForm('customer'); }

    public function store(): void
    {
        $u = require_auth(); require_perm('appointments.create');
        $role = current_role();
        $customerId = $role === 'customer' ? (int)$u['id'] : (int)post('customer_id');
        $doctorId = $role === 'doctor' ? (int)$u['id'] : (int)post('doctor_id');
        $petId = (int)post('pet_id');
        $serviceId = post('service_type_id') === '' ? null : (int)post('service_type_id');
        $slot = post('slot_start');
        $gregDate = \Jalali::parseInput(post('jalali_date'));

        $back = match ($role) { 'admin' => '/admin/appointments/create', 'doctor' => '/doctor/appointments/create', default => '/customer/appointments/create' };
        if (!$customerId || !$doctorId || !$petId || !$gregDate || !preg_match('/^\d{2}:\d{2}$/', $slot)) {
            fail_with('همه فیلدهای نوبت (مشتری، حیوان، پزشک، تاریخ و ساعت) را کامل کنید.', $back);
        }
        if ($role === 'doctor') {
            $allowed = (new UserModel(db()))->customerIdsForDoctor((int)$u['id']);
            if (!in_array($customerId, $allowed, true)) {
                fail_with('این مشتری در محدوده دسترسی شما نیست.', $back);
            }
        }

        $settings = (new SettingModel(db()))->all();
        $freq = post('recurrence_freq', 'none');
        if (in_array($freq, ['weekly', 'biweekly'], true)) {
            $rec = (new BookingService(db(), $settings))->bookRecurring([
                'customer_user_id' => $customerId, 'pet_id' => $petId, 'doctor_user_id' => $doctorId,
                'service_type_id' => $serviceId, 'local_start' => $gregDate . ' ' . $slot,
                'source' => $role, 'notes' => post('notes') ?: null, 'created_by' => (int)$u['id'],
            ], $freq, (int)post('recurrence_count', '2'));
            $okCount = 0;
            foreach ($rec['results'] as $r) if ($r['ok']) $okCount++;
            audit_log('appointment_recurring_created', 'appointment', $rec['results'][0]['id'] ?? null, "رزرو دوره‌ای: $okCount از " . count($rec['results']) . ' نوبت ثبت شد');
            if ($okCount > 0) {
                $firstOkId = null;
                foreach ($rec['results'] as $rr) if ($rr['ok'] && !empty($rr['id'])) { $firstOkId = (int)$rr['id']; break; }
                $firstAppt = $firstOkId ? $this->appts()->findDetailed($firstOkId) : null;
                if ($firstAppt) {
                    $svcN = new NotificationService(db(), setting_all());
                    $this->notifyText('created', $svcN->appointmentMessage('created', $firstAppt) . "\n\nتعداد نوبت‌های این سری: " . fa_digits((string)$okCount), (int)$firstAppt['id']);
                }
            }
            view('appointments/recurring_result', [
                'title' => 'نتیجه رزرو دوره‌ای', 'results' => $rec['results'],
                'groupId' => $rec['group_id'], 'listUrl' => $this->roleBase(),
            ]);
            return;
        }
        $result = (new BookingService(db(), $settings))->book([
            'customer_user_id' => $customerId,
            'pet_id' => $petId,
            'doctor_user_id' => $doctorId,
            'service_type_id' => $serviceId,
            'local_start' => $gregDate . ' ' . $slot,
            'source' => $role,
            'notes' => post('notes') ?: null,
            'created_by' => (int)$u['id'],
        ]);
        if (!$result['ok']) fail_with($result['message'], $back);
        audit_log('appointment_created', 'appointment', $result['id'], 'ثبت نوبت (' . $role . ')');
        $this->notifyAppt('created', $this->appts()->findDetailed((int)$result['id']));
        success_with('نوبت با موفقیت ثبت شد و در وضعیت «در انتظار تأیید» قرار گرفت.', $this->roleBase());
    }

    public function updateStatus(string $id): void
    {
        $u = require_auth();
        $id = (int)$id;
        $appt = $this->appts()->findDetailed($id);
        if (!$appt) throw new \HttpNotFound('نوبت یافت نشد.');
        $newStatus = post('new_status');
        $role = current_role();

        if ($role === 'admin') {
            require_perm('appointments.edit_status');
        } elseif ($role === 'doctor') {
            require_perm('appointments.edit_status');
            if ((int)$appt['doctor_user_id'] !== (int)$u['id']) throw new \HttpForbidden('این نوبت برای شما نیست.');
        } elseif ($role === 'customer') {
            if ((int)$appt['customer_user_id'] !== (int)$u['id']) throw new \HttpForbidden('دسترسی ندارید.');
            if ($newStatus !== 'cancelled') throw new \HttpForbidden('مشتری فقط می‌تواند نوبت آینده را لغو کند.');
        } else {
            throw new \HttpForbidden('دسترسی ندارید.');
        }

        try {
            $this->appts()->changeStatus($id, $newStatus, (int)$u['id'], post('notes') ?: null);
        } catch (\Throwable $e) {
            fail_with($e->getMessage(), $this->roleBase());
        }
        audit_log('appointment_status_changed', 'appointment', $id, "تغییر وضعیت به $newStatus");
        if (in_array($newStatus, ['confirmed', 'cancelled', 'completed'], true)) {
            $this->notifyAppt($newStatus, $this->appts()->findDetailed($id));
        }
        success_with('وضعیت نوبت به‌روز شد.', $this->roleBase());
    }


    public function cancelSeries(string $id): void
    {
        $u = require_auth();
        $id = (int)$id;
        $appt = $this->appts()->findDetailed($id);
        if (!$appt) throw new \HttpNotFound('نوبت یافت نشد.');
        $role = current_role();
        if ($role === 'admin') {
            require_perm('appointments.edit_status');
        } elseif ($role === 'doctor') {
            require_perm('appointments.edit_status');
            if ((int)$appt['doctor_user_id'] !== (int)$u['id']) throw new \HttpForbidden('این نوبت برای شما نیست.');
        } elseif ($role === 'customer') {
            if ((int)$appt['customer_user_id'] !== (int)$u['id']) throw new \HttpForbidden('دسترسی ندارید.');
        } else {
            throw new \HttpForbidden('دسترسی ندارید.');
        }
        $group = $appt['recurrence_group_id'] ?? null;
        if (!$group) fail_with('این نوبت جزئی از یک سری دوره‌ای نیست.', $this->roleBase());
        try {
            $n = $this->appts()->cancelSeries((string)$group, (int)$u['id']);
        } catch (\Throwable $e) {
            fail_with($e->getMessage(), $this->roleBase());
        }
        audit_log('appointment_series_cancelled', 'appointment', $id, "لغو کل سری دوره‌ای ($n نوبت آینده)");
        $this->notifyText('cancelled', "کل سری دوره‌ای لغو شد؛ " . fa_digits((string)$n) . ' نوبت آینده لغو گردید.', $id);
        success_with('کل سری دوره‌ای لغو شد؛ ' . fa_digits((string)$n) . ' نوبت آینده لغو گردید.', $this->roleBase());
    }


    /** Notify configured messengers about an appointment event — never breaks the flow. */
    private function notifyAppt(string $event, ?array $appt): void
    {
        if (!$appt) return;
        try {
            (new NotificationService(db(), setting_all()))->notifyAppointment($event, $appt);
        } catch (\Throwable $e) {
            // intentionally swallowed: notifications are best-effort
        }
    }

    private function notifyText(string $event, string $message, ?int $appointmentId): void
    {
        try {
            (new NotificationService(db(), setting_all()))->notify($event, $message, $appointmentId);
        } catch (\Throwable $e) {
            // intentionally swallowed
        }
    }

    public function calendar(): void
    {
        $u = require_auth();
        require_perm('appointments.view');
        if ($u['role_name'] === 'customer') throw new \HttpForbidden('دسترسی ندارید.');

        $todayGreg = today_local_date();
        [$ty, $tm, $td] = array_map('intval', explode('-', $todayGreg));
        [$cjy, $cjm] = \Jalali::fromGregorian($ty, $tm, $td);
        $jy = (int)get_param('jy', (string)$cjy);
        $jm = (int)get_param('jm', (string)$cjm);
        if ($jm < 1 || $jm > 12) $jm = $cjm;

        [$gy1, $gm1, $gd1] = \Jalali::toGregorian($jy, $jm, 1);
        $start = sprintf('%04d-%02d-%02d', $gy1, $gm1, $gd1);
        [$ny, $nm] = \Jalali::nextMonth($jy, $jm);
        [$gy2, $gm2, $gd2] = \Jalali::toGregorian($ny, $nm, 1);
        $end = sprintf('%04d-%02d-%02d', $gy2, $gm2, $gd2);

        $sql = "SELECT appointment_date, COUNT(*) c FROM appointments WHERE appointment_date>=? AND appointment_date<?";
        $args = [$start, $end];
        if ($u['role_name'] === 'doctor') { $sql .= " AND doctor_user_id=?"; $args[] = (int)$u['id']; }
        $sql .= " GROUP BY appointment_date";
        $s = db()->prepare($sql); $s->execute($args);
        $counts = [];
        foreach ($s->fetchAll() as $r) $counts[$r['appointment_date']] = (int)$r['c'];

        [$py, $pm] = \Jalali::prevMonth($jy, $jm);
        view('appointments/calendar', [
            'title' => 'تقویم نوبت‌ها',
            'jy' => $jy, 'jm' => $jm,
            'grid' => \Jalali::monthGrid($jy, $jm),
            'counts' => $counts,
            'prev' => [$py, $pm], 'next' => [$ny, $nm],
            'role' => $u['role_name'],
        ]);
    }

    public function day(): void
    {
        $u = require_auth();
        require_perm('appointments.view');
        if ($u['role_name'] === 'customer') throw new \HttpForbidden('دسترسی ندارید.');
        $date = get_param('date');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) throw new \HttpNotFound('تاریخ مشخص نیست.');
        $f = ['date' => $date];
        if ($u['role_name'] === 'doctor') $f['doctor_id'] = (int)$u['id'];
        if (get_param('doctor_id') !== '' && $u['role_name'] === 'admin') $f['doctor_id'] = (int)get_param('doctor_id');
        $items = $this->appts()->listFiltered($f);
        $histories = [];
        foreach ($items as $a) $histories[(int)$a['id']] = $this->appts()->historyFor((int)$a['id']);
        view('appointments/day', [
            'title' => 'برنامه روز',
            'dateGreg' => $date,
            'appointments' => $items,
            'histories' => $histories,
            'doctors' => $u['role_name'] === 'admin' ? (new UserModel(db()))->listAllDoctors() : [],
            'role' => $u['role_name'],
        ]);
    }
}
