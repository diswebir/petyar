<?php
declare(strict_types=1);

namespace App\Modules\Scheduling;

use App\Core\Controller;
use App\Core\Response;
use App\Core\Validator;
use App\Modules\Doctors\DoctorService;

final class SchedulingController extends Controller
{
    private function service(): SchedulingService
    {
        return new SchedulingService($this->ctx->pdo);
    }

    private function scheduleData(): array
    {
        $data = $this->ctx->request->body;
        $data['is_active'] = isset($data['is_active']) ? 1 : 0;
        return $data;
    }

    // ---------- Admin clinic ----------
    public function adminClinic(array $params): Response
    {
        return $this->view('admin/schedules/index', [
            'clinicSchedules' => $this->service()->clinicSchedules(),
            'holidays' => $this->service()->holidays(),
            'visitTypes' => $this->service()->visitTypes(false),
            'doctors' => (new DoctorService($this->ctx->pdo))->listFor($this->ctx->auth),
        ]);
    }

    public function createClinic(array $params): Response
    {
        $v = (new Validator($this->ctx->request->body))->required('day_of_week', 'روز هفته')->required('start_time', 'شروع')->required('end_time', 'پایان')
            ->integerIn('day_of_week', 0, 6, 'روز هفته')->timeValue('start_time', 'شروع')->timeValue('end_time', 'پایان');
        if ($v->fails()) {
            return $this->backWithErrors($v, '/admin/schedules');
        }
        try {
            $this->service()->createClinicSchedule($this->scheduleData());
        } catch (\Throwable $e) {
            $v->fail('start_time', $e->getMessage());
            return $this->backWithErrors($v, '/admin/schedules');
        }
        return $this->withSuccess($this->redirect('/admin/schedules'), 'شیفت کلینیک اضافه شد.');
    }

    public function updateClinic(array $params): Response
    {
        try {
            $this->service()->updateClinicSchedule((int)$params['id'], $this->scheduleData());
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/schedules');
        }
        return $this->withSuccess($this->redirect('/admin/schedules'), 'شیفت کلینیک به‌روز شد.');
    }

    public function deleteClinic(array $params): Response
    {
        $this->service()->deleteClinicSchedule((int)$params['id']);
        return $this->withSuccess($this->redirect('/admin/schedules'), 'شیفت کلینیک حذف شد.');
    }

    public function createHoliday(array $params): Response
    {
        $date = $this->jalaliDateInput('exception_date');
        $v = (new Validator($this->ctx->request->body))->required('exception_type', 'نوع')->required('title', 'عنوان');
        if ($date === null) {
            $v->fail('exception_date', 'تاریخ معتبر نیست.');
        }
        if ($v->fails()) {
            return $this->backWithErrors($v, '/admin/schedules');
        }
        try {
            $this->service()->createHoliday(array_merge($this->ctx->request->body, [
                'exception_date' => $date,
                'start_time' => $this->nullableStr('start_time'),
                'end_time' => $this->nullableStr('end_time'),
            ]), (int)$this->ctx->auth->id());
        } catch (\Throwable $e) {
            $v->fail('title', $e->getMessage());
            return $this->backWithErrors($v, '/admin/schedules');
        }
        return $this->withSuccess($this->redirect('/admin/schedules'), 'تعطیلی/استثنا ثبت شد.');
    }

    public function deleteHoliday(array $params): Response
    {
        $this->service()->deleteHoliday((int)$params['id']);
        return $this->withSuccess($this->redirect('/admin/schedules'), 'حذف شد.');
    }

    public function saveVisitType(array $params): Response
    {
        $id = isset($params['id']) ? (int)$params['id'] : null;
        $data = $this->ctx->request->body;
        $data['is_clinical'] = isset($data['is_clinical']) ? 1 : 0;
        $data['allow_customer_booking'] = isset($data['allow_customer_booking']) ? 1 : 0;
        $data['is_active'] = isset($data['is_active']) ? 1 : 0;
        if (trim((string)($data['name_fa'] ?? '')) === '') {
            return $this->backWithError('نام نوع مراجعه الزامی است.', '/admin/schedules');
        }
        try {
            $this->service()->saveVisitType($id, $data);
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/schedules');
        }
        return $this->withSuccess($this->redirect('/admin/schedules'), 'نوع مراجعه ذخیره شد.');
    }

    public function deleteVisitType(array $params): Response
    {
        try {
            $this->service()->deleteVisitType((int)$params['id']);
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/schedules');
        }
        return $this->withSuccess($this->redirect('/admin/schedules'), 'نوع مراجعه حذف شد.');
    }

    // ---------- Admin doctor schedules ----------
    public function adminDoctorSchedule(array $params): Response
    {
        $doctorId = (int)$params['id'];
        $doctor = (new DoctorService($this->ctx->pdo))->find($doctorId, true);
        if ($doctor === null) {
            return $this->abort(404, 'پزشک یافت نشد.');
        }
        return $this->view('admin/schedules/doctor', [
            'doctor' => $doctor,
            'schedules' => $this->service()->doctorSchedules($doctorId),
            'leaves' => $this->service()->doctorLeaves($doctorId),
        ]);
    }

    public function adminDoctorScheduleStore(array $params): Response
    {
        $data = $this->scheduleData();
        $data['doctor_id'] = (int)$params['id'];
        $data['approval_status'] = (string)($this->ctx->request->body['approval_status'] ?? 'approved');
        try {
            $this->service()->createDoctorSchedule($data, $data['approval_status']);
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/doctors/' . $params['id'] . '/schedule');
        }
        return $this->withSuccess($this->redirect('/admin/doctors/' . $params['id'] . '/schedule'), 'شیفت پزشک اضافه شد.');
    }

    public function adminDoctorScheduleUpdate(array $params): Response
    {
        try {
            $this->service()->updateDoctorSchedule((int)$params['id'], $this->scheduleData());
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/schedules');
        }
        $ref = (string)($this->ctx->request->server['HTTP_REFERER'] ?? '');
        $path = parse_url($ref, PHP_URL_PATH);
        return $this->withSuccess($this->redirect(is_string($path) && $path !== '' ? $path : '/admin/schedules'), 'شیفت پزشک به‌روز شد.');
    }

    public function adminDoctorScheduleDelete(array $params): Response
    {
        $this->service()->deleteDoctorSchedule((int)$params['id']);
        $ref = (string)($this->ctx->request->server['HTTP_REFERER'] ?? '');
        $path = parse_url($ref, PHP_URL_PATH);
        return $this->withSuccess($this->redirect(is_string($path) && $path !== '' ? $path : '/admin/schedules'), 'شیفت حذف شد.');
    }

    // ---------- Doctor own ----------
    public function doctorOwn(array $params): Response
    {
        $doctorId = (int)$this->ctx->auth->doctorId();
        return $this->view('doctor/schedule', [
            'doctor' => (new DoctorService($this->ctx->pdo))->find($doctorId, true),
            'schedules' => $this->service()->doctorSchedules($doctorId),
            'leaves' => $this->service()->doctorLeaves($doctorId),
            'clinicSchedules' => $this->service()->clinicSchedules(),
        ]);
    }

    private function approvalForDoctorCreate(): string
    {
        // MVP: doctor schedules need approval only if admin configured it (setting default false -> approved).
        // Setting key is not in MVP defaults; treat absence as no-approval-required.
        return 'approved';
    }

    public function doctorScheduleStore(array $params): Response
    {
        $data = $this->scheduleData();
        $data['doctor_id'] = (int)$this->ctx->auth->doctorId();
        try {
            $this->service()->createDoctorSchedule($data, $this->approvalForDoctorCreate());
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/doctor/schedule');
        }
        return $this->withSuccess($this->redirect('/doctor/schedule'), 'شیفت شما ثبت شد.');
    }

    public function doctorScheduleUpdate(array $params): Response
    {
        if (!$this->ownsSchedule((int)$params['id'])) {
            return $this->abort(403, 'این شیفت متعلق به شما نیست.');
        }
        try {
            $this->service()->updateDoctorSchedule((int)$params['id'], $this->scheduleData());
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/doctor/schedule');
        }
        return $this->withSuccess($this->redirect('/doctor/schedule'), 'شیفت شما به‌روز شد.');
    }

    public function doctorScheduleDelete(array $params): Response
    {
        if (!$this->ownsSchedule((int)$params['id'])) {
            return $this->abort(403, 'این شیفت متعلق به شما نیست.');
        }
        $this->service()->deleteDoctorSchedule((int)$params['id']);
        return $this->withSuccess($this->redirect('/doctor/schedule'), 'شیفت حذف شد.');
    }

    public function adminLeaveStore(array $params): Response
    {
        $start = $this->jalaliDateInput('start_date');
        $end = $this->jalaliDateInput('end_date') ?? $start;
        if ($start === null) {
            return $this->backWithError('تاریخ مرخصی معتبر نیست.', '/admin/doctors/' . $params['id'] . '/schedule');
        }
        try {
            $this->service()->createDoctorLeave(array_merge($this->ctx->request->body, [
                'doctor_id' => (int)$params['id'],
                'start_date' => $start, 'end_date' => $end,
                'start_time' => $this->nullableStr('start_time'), 'end_time' => $this->nullableStr('end_time'),
            ]), 'approved');
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/doctors/' . $params['id'] . '/schedule');
        }
        return $this->withSuccess($this->redirect('/admin/doctors/' . $params['id'] . '/schedule'), 'مرخصی پزشک ثبت شد.');
    }

    public function adminLeaveDelete(array $params): Response
    {
        $this->service()->deleteDoctorLeave((int)$params['id']);
        $ref = (string)($this->ctx->request->server['HTTP_REFERER'] ?? '');
        $path = parse_url($ref, PHP_URL_PATH);
        return $this->withSuccess($this->redirect(is_string($path) && $path !== '' ? $path : '/admin/schedules'), 'حذف شد.');
    }

    public function doctorLeaveStore(array $params): Response
    {
        $start = $this->jalaliDateInput('start_date');
        $end = $this->jalaliDateInput('end_date') ?? $start;
        if ($start === null) {
            return $this->backWithError('تاریخ مرخصی معتبر نیست.', '/doctor/schedule');
        }
        try {
            $this->service()->createDoctorLeave(array_merge($this->ctx->request->body, [
                'doctor_id' => (int)$this->ctx->auth->doctorId(),
                'start_date' => $start, 'end_date' => $end,
                'start_time' => $this->nullableStr('start_time'), 'end_time' => $this->nullableStr('end_time'),
            ]), $this->approvalForDoctorCreate());
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/doctor/schedule');
        }
        return $this->withSuccess($this->redirect('/doctor/schedule'), 'مرخصی ثبت شد.');
    }

    public function doctorLeaveDelete(array $params): Response
    {
        $stmt = $this->ctx->pdo->prepare('SELECT doctor_id FROM doctor_leaves_and_exceptions WHERE id = ?');
        $stmt->execute([(int)$params['id']]);
        $owner = $stmt->fetchColumn();
        if ($owner === false || (int)$owner !== (int)$this->ctx->auth->doctorId()) {
            return $this->abort(403, 'این مرخصی متعلق به شما نیست.');
        }
        $this->service()->deleteDoctorLeave((int)$params['id']);
        return $this->withSuccess($this->redirect('/doctor/schedule'), 'مرخصی حذف شد.');
    }

    private function ownsSchedule(int $scheduleId): bool
    {
        $stmt = $this->ctx->pdo->prepare('SELECT doctor_id FROM doctor_schedules WHERE id = ?');
        $stmt->execute([$scheduleId]);
        $owner = $stmt->fetchColumn();
        return $owner !== false && (int)$owner === (int)$this->ctx->auth->doctorId();
    }
}
