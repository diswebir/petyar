<?php
declare(strict_types=1);

namespace App\Modules\Doctors;

use App\Core\Controller;
use App\Core\Response;
use App\Core\Validator;

final class DoctorController extends Controller
{
    private function service(): DoctorService
    {
        return new DoctorService($this->ctx->pdo);
    }

    public function index(array $params): Response
    {
        return $this->view('admin/doctors/index', [
            'doctors' => $this->service()->listFor($this->ctx->auth),
            'archived' => $this->q('archived') === '1',
        ]);
    }

    public function create(array $params): Response
    {
        return $this->view('admin/doctors/form', ['doctor' => null]);
    }

    public function store(array $params): Response
    {
        $data = $this->ctx->request->body;
        $data['is_accepting_bookings'] = isset($data['is_accepting_bookings']) ? 1 : 0;
        $v = (new Validator($data))
            ->required('first_name', 'نام')->required('last_name', 'نام خانوادگی')->required('specialty', 'تخصص')
            ->required('mobile', 'شماره موبایل')->mobile('mobile')
            ->required('password', 'رمز اولیه')->minLength('password', 10, 'رمز اولیه')
            ->integerIn('default_visit_duration_minutes', 5, 480, 'مدت ویزیت')
            ->integerIn('default_buffer_minutes', 0, 180, 'فاصله استراحت');
        if ($v->fails()) {
            return $this->backWithErrors($v, '/admin/doctors/create');
        }
        try {
            $doctor = $this->service()->createByAdmin($data, (int)$this->ctx->auth->id());
        } catch (\Throwable $e) {
            $v->fail('mobile', $e->getMessage());
            return $this->backWithErrors($v, '/admin/doctors/create');
        }
        $this->ctx->logger?->audit('created', 'doctor', (int)$doctor['id'], [], ['doctor_code' => $doctor['doctor_code']]);
        return $this->withSuccess($this->redirect('/admin/doctors/' . $doctor['id']), 'پزشک با موفقیت ایجاد شد.');
    }

    public function show(array $params): Response
    {
        $doctor = $this->service()->find((int)$params['id'], true);
        if ($doctor === null) {
            return $this->abort(404, 'پزشک یافت نشد.');
        }
        $stmt = $this->ctx->pdo->prepare('SELECT COUNT(*) FROM doctor_customer_assignments WHERE doctor_id = ? AND is_active = 1');
        $stmt->execute([(int)$doctor['id']]);
        $assignedCount = (int)$stmt->fetchColumn();
        $stmt = $this->ctx->pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND status IN ('pending','confirmed','in_progress') AND appointment_date >= ?");
        $stmt->execute([(int)$doctor['id'], date('Y-m-d')]);
        $upcoming = (int)$stmt->fetchColumn();
        return $this->view('admin/doctors/show', ['doctor' => $doctor, 'assignedCount' => $assignedCount, 'upcomingCount' => $upcoming]);
    }

    public function edit(array $params): Response
    {
        $doctor = $this->service()->find((int)$params['id'], true);
        if ($doctor === null) {
            return $this->abort(404, 'پزشک یافت نشد.');
        }
        return $this->view('admin/doctors/form', ['doctor' => $doctor]);
    }

    public function update(array $params): Response
    {
        $id = (int)$params['id'];
        $data = $this->ctx->request->body;
        $data['is_accepting_bookings'] = isset($data['is_accepting_bookings']) ? 1 : 0;
        $v = (new Validator($data))->required('first_name', 'نام')->required('last_name', 'نام خانوادگی')->required('specialty', 'تخصص')
            ->integerIn('default_visit_duration_minutes', 5, 480, 'مدت ویزیت')
            ->integerIn('default_buffer_minutes', 0, 180, 'فاصله استراحت');
        if ($v->fails()) {
            return $this->backWithErrors($v, '/admin/doctors/' . $id . '/edit');
        }
        try {
            $this->service()->update($id, $data);
        } catch (\Throwable $e) {
            $v->fail('mobile', $e->getMessage());
            return $this->backWithErrors($v, '/admin/doctors/' . $id . '/edit');
        }
        $this->ctx->logger?->audit('updated', 'doctor', $id);
        return $this->withSuccess($this->redirect('/admin/doctors/' . $id), 'تغییرات پزشک ذخیره شد.');
    }

    public function archive(array $params): Response
    {
        $id = (int)$params['id'];
        try {
            $this->service()->archive($id);
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/doctors/' . $id);
        }
        return $this->withSuccess($this->redirect('/admin/doctors'), 'پزشک بایگانی شد.');
    }

    public function restore(array $params): Response
    {
        $id = (int)$params['id'];
        try {
            $this->service()->restore($id);
        } catch (\Throwable $e) {
            return $this->backWithError($e->getMessage(), '/admin/doctors?archived=1');
        }
        return $this->withSuccess($this->redirect('/admin/doctors/' . $id), 'پزشک بازیابی شد.');
    }
}
