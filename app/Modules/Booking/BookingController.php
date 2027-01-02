<?php
declare(strict_types=1);

namespace App\Modules\Booking;

use App\Core\Controller;
use App\Core\Jalali;
use App\Core\Response;
use App\Core\Validator;
use App\Modules\Core\AccessPolicy;
use App\Modules\Customers\CustomerService;
use App\Modules\Doctors\DoctorService;
use App\Modules\Pets\PetService;
use App\Modules\Scheduling\SchedulingService;

final class BookingController extends Controller
{
    private function service(): BookingService
    {
        return new BookingService($this->ctx->pdo, $this->ctx->settings, new AccessPolicy($this->ctx->pdo), $this->ctx->logger);
    }

    private function actorRole(): string
    {
        $auth = $this->ctx->auth;
        if ($auth->hasRole('admin')) {
            return 'admin';
        }
        if ($auth->hasRole('doctor')) {
            return 'doctor';
        }
        return 'customer';
    }

    private function minNoticeForStaff(): int
    {
        if ($this->ctx->auth->can('appointments.override_notice_window')) {
            return 0;
        }
        return $this->ctx->settings->int('booking.min_notice_minutes', 60);
    }

    // ---------- Slots API ----------
    public function slots(array $params): Response
    {
        $doctorId = (int)$this->q('doctor_id');
        $date = $this->q('date');
        $visitTypeId = (int)$this->q('visit_type_id');
        if ($doctorId <= 0 || preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) !== 1) {
            return $this->jsonError('پزشک و تاریخ معتبر لازم است.');
        }
        $service = $this->service();
        $doctor = $service->findDoctor($doctorId);
        if ($doctor === null) {
            return $this->jsonError('پزشک یافت نشد.', 404);
        }
        if ($this->ctx->auth->hasRole('customer') && !in_array($doctorId, array_map(static fn($d) => (int)$d['id'], (new DoctorService($this->ctx->pdo))->listFor($this->ctx->auth, true)), true)
            && !$this->ctx->settings->bool('booking.allow_non_assigned_doctor', true)) {
            return $this->jsonError('این پزشک برای رزرو فعال نیست.', 403);
        }
        $visitType = $visitTypeId > 0 ? $service->findVisitType($visitTypeId) : null;
        if ($visitTypeId > 0 && $visitType === null) {
            return $this->jsonError('نوع مراجعه یافت نشد.');
        }
        if ($visitType !== null && $this->ctx->auth->hasRole('customer') && (int)$visitType['allow_customer_booking'] !== 1) {
            return $this->jsonError('این نوع مراجعه توسط مشتری قابل رزرو نیست.', 403);
        }
        [$duration, $buffer] = $visitType !== null
            ? $service->resolveDurationBuffer($doctor, $visitType)
            : [(int)$doctor['default_visit_duration_minutes'], (int)$doctor['default_buffer_minutes']];
        $minNotice = $this->ctx->auth->hasRole('customer')
            ? $this->ctx->settings->int('booking.min_notice_minutes', 60)
            : $this->minNoticeForStaff();
        $slots = $service->availability($doctorId, $date, $duration, $buffer, $minNotice);
        return $this->jsonOk([
            'date' => $date,
            'jalali' => Jalali::format($date, 'Y/m/d'),
            'duration_minutes' => $duration,
            'buffer_minutes' => $buffer,
            'slots' => array_map(static fn($s) => [
                'start' => substr($s['start'], 0, 5),
                'end' => substr($s['end'], 0, 5),
                'blocked_until' => substr($s['blocked_until'], 0, 5),
            ], $slots),
        ]);
    }

    // ---------- Shared appointment reads ----------
    private function filters(): array
    {
        return [
            'status' => $this->q('status'), 'date_from' => $this->jalaliQueryDate('date_from') ?? '', 'date_to' => $this->jalaliQueryDate('date_to') ?? '',
            'doctor_id' => $this->q('doctor_id'), 'customer_id' => $this->q('customer_id'),
            'pet_id' => $this->q('pet_id'), 'search' => $this->q('search'),
        ];
    }

    private function assertCanView(int $id): Response|array
    {
        $appointment = $this->service()->getAppointment($id);
        if ($appointment === null) {
            return $this->abort(404, 'نوبت یافت نشد.');
        }
        if (!$this->service()->canView($this->ctx->auth, $appointment)) {
            return $this->abort(403, 'دسترسی به این نوبت مجاز نیست.');
        }
        return $appointment;
    }

    // ---------- Admin ----------
    public function adminIndex(array $params): Response
    {
        if ($this->q('export') === 'csv' && $this->ctx->auth->can('appointments.export')) {
            $rows = $this->service()->listFor($this->ctx->auth, $this->filters(), 0, 5000)['rows'];
            $csv = (new \App\Modules\Reporting\ReportingService($this->ctx->pdo))->appointmentsCsv($rows);
            return (new Response(200, $csv, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="appointments.csv"',
            ]));
        }
        [$page, $perPage, $offset] = $this->pagination();
        $result = $this->service()->listFor($this->ctx->auth, $this->filters(), $offset, $perPage);
        return $this->view('admin/appointments/index', [
            'appointments' => $result['rows'], 'total' => $result['total'], 'page' => $page, 'perPage' => $perPage,
            'filters' => $this->filters(),
            'doctors' => (new DoctorService($this->ctx->pdo))->listFor($this->ctx->auth),
            'statusLabels' => \App\Modules\Reporting\ReportingService::statusLabels(),
        ]);
    }

    public function adminCreate(array $params): Response
    {
        return $this->view('admin/appointments/form', $this->bookingFormData());
    }

    public function adminStore(array $params): Response
    {
        return $this->storeBooking('/admin/appointments/create', '/admin/appointments', false);
    }

    public function adminShow(array $params): Response
    {
        $appointment = $this->assertCanView((int)$params['id']);
        if ($appointment instanceof Response) {
            return $appointment;
        }
        return $this->view('admin/appointments/show', [
            'appointment' => $appointment,
            'history' => $this->service()->statusHistory((int)$params['id']),
            'statusLabels' => \App\Modules\Reporting\ReportingService::statusLabels(),
            'isCustomerView' => false,
        ]);
    }

    // ---------- Doctor ----------
    /** Admin-only reschedule (P11-T010). Customers/doctors cannot use this endpoint. */
    public function adminReschedule(array $params): Response
    {
        if (!$this->ctx->auth->hasRole('admin')) {
            return $this->abort(403, 'تغییر زمان نوبت فقط توسط مدیر انجام می‌شود.');
        }
        $id = (int)$params['id'];
        $date = $this->jalaliDateInput('appointment_date');
        $time = $this->nullableStr('start_time');
        if ($date === null || $time === null || $time === '') {
            return $this->backWithError('تاریخ و ساعت جدید را انتخاب کنید.', '/admin/appointments/' . $id);
        }
        try {
            $this->service()->reschedule($id, $date, (string)$time, (int)$this->ctx->auth->id(), 'admin', [
                'min_notice_minutes' => $this->minNoticeForStaff(),
            ]);
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/appointments/' . $id);
        }
        return $this->withSuccess($this->redirect('/admin/appointments/' . $id), 'زمان نوبت تغییر کرد.');
    }

    public function doctorIndex(array $params): Response
    {
        [$page, $perPage, $offset] = $this->pagination();
        $result = $this->service()->listFor($this->ctx->auth, $this->filters(), $offset, $perPage);
        return $this->view('doctor/appointments/index', [
            'appointments' => $result['rows'], 'total' => $result['total'], 'page' => $page, 'perPage' => $perPage,
            'filters' => $this->filters(), 'statusLabels' => \App\Modules\Reporting\ReportingService::statusLabels(),
        ]);
    }

    public function doctorShow(array $params): Response
    {
        $appointment = $this->assertCanView((int)$params['id']);
        if ($appointment instanceof Response) {
            return $appointment;
        }
        return $this->view('admin/appointments/show', [
            'appointment' => $appointment,
            'history' => $this->service()->statusHistory((int)$params['id']),
            'statusLabels' => \App\Modules\Reporting\ReportingService::statusLabels(),
            'isCustomerView' => false,
        ]);
    }

    public function doctorCreate(array $params): Response
    {
        return $this->view('admin/appointments/form', $this->bookingFormData(true));
    }

    public function doctorStore(array $params): Response
    {
        return $this->storeBooking('/doctor/appointments/create', '/doctor/appointments');
    }

    // ---------- Customer ----------
    /** Customer-panel routes are for the customer role only (defense in depth beyond route permission). */
    private function requireCustomer(): ?Response
    {
        return $this->ctx->auth->hasRole('customer') ? null : $this->abort(403, 'دسترسی مجاز نیست.');
    }

    public function customerBookForm(array $params): Response
    {
        if ($blocked = $this->requireCustomer()) {
            return $blocked;
        }
        $customerId = (int)$this->ctx->auth->customerId();
        $pets = $this->ctx->pdo->prepare('SELECT * FROM pets WHERE customer_id = ? AND deleted_at IS NULL ORDER BY name');
        $pets->execute([$customerId]);
        $doctors = new DoctorService($this->ctx->pdo);
        $assignment = $doctors->activeAssignment($customerId);
        return $this->view('customer/book', [
            'pets' => $pets->fetchAll(),
            'doctors' => $doctors->listFor($this->ctx->auth, true),
            'assignedDoctorId' => $assignment['doctor_id'] ?? null,
            'visitTypes' => (new SchedulingService($this->ctx->pdo))->visitTypes(true),
            'allowNonAssigned' => $this->ctx->settings->bool('booking.allow_non_assigned_doctor', true),
        ]);
    }

    public function customerBookStore(array $params): Response
    {
        if ($blocked = $this->requireCustomer()) {
            return $blocked;
        }
        $customerId = (int)$this->ctx->auth->customerId();
        $data = $this->bookingPayload();
        $data['customer_id'] = $customerId;
        // Customer may only book for own pets (service verifies pet-customer match).
        $v = $this->bookingValidator($data);
        if ($v->fails()) {
            return $this->backWithErrors($v, '/customer/book');
        }
        try {
            if (($this->ctx->request->body['recurring_weekly'] ?? '') === '1') {
                $weeks = max(2, min(52, (int)($this->ctx->request->body['recurring_weeks'] ?? 4)));
                $result = $this->service()->createRecurring(array_merge($data, [
                    'recurrence_type' => 'weekly', 'interval_value' => 1, 'max_occurrences' => $weeks,
                    'preferred_start_time' => $data['start_time'], 'series_mode' => 'confirmed_booking',
                    'conflict_policy' => 'skip', 'start_date' => $data['appointment_date'],
                ]), (int)$this->ctx->auth->id(), 'customer', ['source' => 'customer_panel', 'initial_status' => 'pending', 'min_notice_minutes' => $this->ctx->settings->int('booking.min_notice_minutes', 60)]);
                $msg = 'رزرو دوره‌ای ثبت شد؛ ' . count($result['created']) . ' نوبت ایجاد و ' . count($result['skipped']) . ' مورد به علت تداخل رد شد.';
                return $this->withSuccess($this->redirect('/customer/appointments'), $msg);
            }
            $appt = $this->service()->createAppointment($data, (int)$this->ctx->auth->id(), 'customer', [
                'source' => 'customer_panel', 'initial_status' => 'pending',
                'min_notice_minutes' => $this->ctx->settings->int('booking.min_notice_minutes', 60),
            ]);
        } catch (\Throwable $e) {
            $v->fail('start_time', $e->getMessage());
            return $this->backWithErrors($v, '/customer/book');
        }
        return $this->withSuccess($this->redirect('/customer/appointments/' . $appt['id']), 'درخواست نوبت شما ثبت شد و پس از تأیید پزشک نهایی می‌شود.');
    }

    public function customerIndex(array $params): Response
    {
        if ($blocked = $this->requireCustomer()) {
            return $blocked;
        }
        [$page, $perPage, $offset] = $this->pagination();
        $result = $this->service()->listFor($this->ctx->auth, $this->filters(), $offset, $perPage);
        return $this->view('customer/appointments/index', [
            'appointments' => $result['rows'], 'total' => $result['total'], 'page' => $page, 'perPage' => $perPage,
            'statusLabels' => \App\Modules\Reporting\ReportingService::statusLabels(),
        ]);
    }

    public function customerShow(array $params): Response
    {
        if ($blocked = $this->requireCustomer()) {
            return $blocked;
        }
        $appointment = $this->assertCanView((int)$params['id']);
        if ($appointment instanceof Response) {
            return $appointment;
        }
        return $this->view('admin/appointments/show', [
            'appointment' => $appointment,
            'history' => $this->service()->statusHistory((int)$params['id']),
            'statusLabels' => \App\Modules\Reporting\ReportingService::statusLabels(),
            'isCustomerView' => true,
        ]);
    }

    // ---------- Transitions ----------
    private function doTransition(array $params, string $toStatus, string $fallback): Response|array
    {
        $id = (int)$params['id'];
        $appointment = $this->assertCanView($id);
        if ($appointment instanceof Response) {
            return $appointment;
        }
        try {
            return $this->service()->transition($id, $toStatus, (int)$this->ctx->auth->id(), $this->actorRole(), $this->nullableStr('reason', 500));
        } catch (\Throwable $e) {
            if ($this->ctx->request->expectsJson()) {
                return $this->jsonError($e->getMessage(), 422);
            }
            return $this->backWithError($e->getMessage(), $fallback . '/' . $id);
        }
    }

    public function confirm(array $params): Response
    {
        $back = $this->ctx->auth->hasRole('customer') ? '/customer/appointments' : ($this->ctx->auth->hasRole('doctor') ? '/doctor/appointments' : '/admin/appointments');
        $result = $this->doTransition($params, 'confirmed', $back);
        if ($result instanceof Response) {
            return $result;
        }
        return $this->withSuccess($this->redirect($back . '/' . $params['id']), 'نوبت تأیید شد.');
    }

    public function reject(array $params): Response
    {
        $back = $this->ctx->auth->hasRole('doctor') ? '/doctor/appointments' : '/admin/appointments';
        $result = $this->doTransition($params, 'rejected', $back);
        if ($result instanceof Response) {
            return $result;
        }
        return $this->withSuccess($this->redirect($back . '/' . $params['id']), 'نوبت رد شد.');
    }

    public function cancel(array $params): Response
    {
        $back = $this->ctx->auth->hasRole('customer') ? '/customer/appointments' : ($this->ctx->auth->hasRole('doctor') ? '/doctor/appointments' : '/admin/appointments');
        $result = $this->doTransition($params, 'cancelled', $back);
        if ($result instanceof Response) {
            return $result;
        }
        return $this->withSuccess($this->redirect($back . '/' . $params['id']), 'نوبت لغو شد.');
    }

    public function start(array $params): Response
    {
        $back = $this->ctx->auth->hasRole('doctor') ? '/doctor/appointments' : '/admin/appointments';
        $result = $this->doTransition($params, 'in_progress', $back);
        if ($result instanceof Response) {
            return $result;
        }
        return $this->withSuccess($this->redirect($back . '/' . $params['id'] . '/complete'), 'ویزیت شروع شد؛ فرم تکمیل ویزیت را پر کنید.');
    }

    public function noShow(array $params): Response
    {
        $back = $this->ctx->auth->hasRole('doctor') ? '/doctor/appointments' : '/admin/appointments';
        $result = $this->doTransition($params, 'no_show', $back);
        if ($result instanceof Response) {
            return $result;
        }
        return $this->withSuccess($this->redirect($back . '/' . $params['id']), 'عدم حضور ثبت شد.');
    }

    // ---------- Calendars ----------
    public function adminCalendar(array $params): Response
    {
        return $this->monthCalendar('admin/calendar', $this->q('doctor_id') !== '' ? (int)$this->q('doctor_id') : null, null);
    }

    public function doctorCalendar(array $params): Response
    {
        return $this->monthCalendar('doctor/calendar', (int)$this->ctx->auth->doctorId(), null);
    }

    private function monthCalendar(string $view, ?int $doctorId, ?int $customerId): Response
    {
        $todayJ = Jalali::toJalaali((int)date('Y'), (int)date('m'), (int)date('d'));
        $jy = $this->q('jy') !== '' ? (int)$this->q('jy') : $todayJ['jy'];
        $jm = $this->q('jm') !== '' ? max(1, min(12, (int)$this->q('jm'))) : $todayJ['jm'];
        $counts = $this->service()->calendarCounts($jy, $jm, $doctorId, $customerId);
        $prev = $jm === 1 ? ['jy' => $jy - 1, 'jm' => 12] : ['jy' => $jy, 'jm' => $jm - 1];
        $next = $jm === 12 ? ['jy' => $jy + 1, 'jm' => 1] : ['jy' => $jy, 'jm' => $jm + 1];
        return $this->view($view, [
            'jy' => $jy, 'jm' => $jm, 'monthName' => Jalali::monthName($jm),
            'monthLength' => Jalali::monthLength($jy, $jm),
            'counts' => $counts, 'prev' => $prev, 'next' => $next,
            'todayJalali' => $todayJ,
            'doctors' => $this->ctx->auth->hasRole('admin') ? (new DoctorService($this->ctx->pdo))->listFor($this->ctx->auth) : [],
            'selectedDoctorId' => $doctorId,
            'firstWeekday' => Jalali::weekdaySaturdayFirst(Jalali::jalaliToGregorianString($jy, $jm, 1)),
        ]);
    }

    // ---------- Recurring lists ----------
    public function adminRecurring(array $params): Response
    {
        return $this->view('admin/recurring/index', ['series' => $this->service()->seriesList($this->ctx->auth)]);
    }

    public function doctorRecurring(array $params): Response
    {
        return $this->view('admin/recurring/index', ['series' => $this->service()->seriesList($this->ctx->auth)]);
    }

    public function customerRecurring(array $params): Response
    {
        if ($blocked = $this->requireCustomer()) {
            return $blocked;
        }
        return $this->view('customer/recurring', ['series' => $this->service()->seriesList($this->ctx->auth)]);
    }

    public function cancelSeries(array $params): Response
    {
        try {
            $n = $this->service()->cancelSeries((int)$params['id'], (int)$this->ctx->auth->id(), $this->actorRole(), $this->nullableStr('reason', 500));
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/recurring');
        }
        $target = $this->ctx->auth->hasRole('customer') ? '/customer/recurring' : ($this->ctx->auth->hasRole('doctor') ? '/doctor/recurring' : '/admin/recurring');
        return $this->withSuccess($this->redirect($target), 'سری دوره‌ای لغو شد؛ ' . $n . ' نوبت آینده لغو شد.');
    }

    // ---------- Helpers ----------
    /** @return array<string,mixed> */
    private function bookingFormData(bool $doctorSelf = false): array
    {
        $customers = (new CustomerService($this->ctx->pdo, new AccessPolicy($this->ctx->pdo)))
            ->listFor($this->ctx->auth, '', 0, 500)['rows'];
        $doctors = new DoctorService($this->ctx->pdo);
        return [
            'customers' => $customers,
            'doctors' => $doctors->listFor($this->ctx->auth, !$doctorSelf),
            'visitTypes' => (new SchedulingService($this->ctx->pdo))->visitTypes(true),
            'petsByCustomer' => $this->petsByCustomer(array_map(static fn($c) => (int)$c['id'], $customers)),
            'ownDoctorId' => $doctorSelf ? $this->ctx->auth->doctorId() : null,
        ];
    }

    /** @param list<int> $customerIds @return array<int,list<array<string,mixed>>> */
    private function petsByCustomer(array $customerIds): array
    {
        if ($customerIds === []) {
            return [];
        }
        $in = implode(',', array_map('intval', $customerIds));
        $rows = $this->ctx->pdo->query("SELECT * FROM pets WHERE deleted_at IS NULL AND customer_id IN ({$in}) ORDER BY name")->fetchAll();
        $out = [];
        foreach ($rows as $r) {
            $out[(int)$r['customer_id']][] = $r;
        }
        return $out;
    }

    /** @return array<string,mixed> */
    private function bookingPayload(): array
    {
        $date = $this->jalaliDateInput('appointment_date');
        return [
            'customer_id' => $this->intInput('customer_id'),
            'pet_id' => $this->intInput('pet_id'),
            'doctor_id' => $this->intInput('doctor_id'),
            'visit_type_id' => $this->intInput('visit_type_id'),
            'appointment_date' => $date,
            'start_time' => $this->nullableStr('start_time'),
            'customer_notes' => $this->nullableStr('customer_notes', 2000),
            'internal_notes' => $this->nullableStr('internal_notes', 2000),
            'is_reminder_only' => isset($this->ctx->request->body['is_reminder_only']) ? 1 : 0,
        ];
    }

    private function bookingValidator(array $data): Validator
    {
        $v = new Validator($this->ctx->request->body);
        if ((int)$data['customer_id'] <= 0) {
            $v->fail('customer_id', 'مشتری را انتخاب کنید.');
        }
        if ((int)$data['pet_id'] <= 0) {
            $v->fail('pet_id', 'حیوان را انتخاب کنید.');
        }
        if ((int)$data['doctor_id'] <= 0) {
            $v->fail('doctor_id', 'پزشک را انتخاب کنید.');
        }
        if ((int)$data['visit_type_id'] <= 0) {
            $v->fail('visit_type_id', 'نوع مراجعه را انتخاب کنید.');
        }
        if (($data['appointment_date'] ?? null) === null) {
            $v->fail('appointment_date', 'تاریخ نوبت معتبر نیست.');
        }
        if (empty($data['start_time'])) {
            $v->fail('start_time', 'ساعت شروع را انتخاب کنید.');
        }
        return $v;
    }

    private function storeBooking(string $formUrl, string $listUrl, ?bool $doctorSelf = null): Response
    {
        $data = $this->bookingPayload();
        $v = $this->bookingValidator($data);
        if ($v->fails()) {
            return $this->backWithErrors($v, $formUrl);
        }
        $isDoctor = $this->ctx->auth->hasRole('doctor');
        if ($isDoctor && (int)$this->ctx->auth->doctorId() !== (int)$data['doctor_id']) {
            return $this->backWithError('پزشک فقط می‌تواند برای خودش نوبت ثبت کند.', $formUrl);
        }
        $source = $isDoctor ? 'doctor_panel' : 'admin_panel';
        try {
            if (($this->ctx->request->body['recurring_weekly'] ?? '') === '1') {
                $weeks = max(2, min(52, (int)($this->ctx->request->body['recurring_weeks'] ?? 4)));
                $result = $this->service()->createRecurring(array_merge($data, [
                    'recurrence_type' => 'weekly', 'interval_value' => 1, 'max_occurrences' => $weeks,
                    'preferred_start_time' => $data['start_time'], 'series_mode' => !empty($data['is_reminder_only']) ? 'reminder_only' : 'confirmed_booking',
                    'conflict_policy' => 'skip', 'start_date' => $data['appointment_date'],
                ]), (int)$this->ctx->auth->id(), $this->actorRole(), [
                    'source' => $source, 'initial_status' => 'confirmed', 'min_notice_minutes' => $this->minNoticeForStaff(),
                ]);
                $msg = 'رزرو دوره‌ای ثبت شد؛ ' . count($result['created']) . ' نوبت ایجاد و ' . count($result['skipped']) . ' مورد رد شد.';
                return $this->withSuccess($this->redirect($listUrl), $msg);
            }
            $appt = $this->service()->createAppointment($data, (int)$this->ctx->auth->id(), $this->actorRole(), [
                'source' => $source, 'initial_status' => 'confirmed', 'min_notice_minutes' => $this->minNoticeForStaff(),
            ]);
        } catch (\Throwable $e) {
            $v->fail('start_time', $e->getMessage());
            return $this->backWithErrors($v, $formUrl);
        }
        return $this->withSuccess($this->redirect($listUrl . '/' . $appt['id']), 'نوبت با موفقیت ثبت شد.');
    }
}
