<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Services\DashboardService;
use App\Services\DoctorService;
use Throwable;

final class DoctorController extends Controller
{
    public function index(Request $request): Response
    {
        return $this->view('admin/doctors/index', [
            'doctors' => (new DoctorService($this->app))->all(false),
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->view('admin/doctors/form', ['doctor' => null]);
    }

    public function store(Request $request): Response
    {
        $data = $this->validate($request, [
            'full_name' => 'required|string|max:150',
            'mobile' => 'required|mobile',
            'password' => 'required|password:8|confirmed',
            'specialty' => 'nullable|string|max:120',
            'medical_code' => 'nullable|string|max:50',
            'bio' => 'nullable|string|max:2000',
            'color' => 'nullable|string|max:20',
        ], '/admin/doctors/create');

        if ($data instanceof Response) {
            return $data;
        }

        try {
            $doctor = (new DoctorService($this->app))->create($data, (int) $this->app->auth()->id());
        } catch (Throwable $e) {
            return $this->redirectWithErrors('/admin/doctors/create', ['full_name' => $e->getMessage()], 'ثبت پزشک انجام نشد.');
        }

        return $this->redirectWithSuccess('/admin/doctors/' . $doctor['id'] . '/schedule', 'پزشک ثبت شد. برنامه کاری را بررسی کنید.');
    }

    public function show(Request $request, string $id): Response
    {
        $service = new DoctorService($this->app);
        $doctor = $service->find((int) $id);

        if ($doctor === null) {
            $this->notFound('پزشک یافت نشد.');
        }

        $doctorId = (int) $doctor['id'];
        $db = $this->app->db();

        return $this->view('admin/doctors/show', [
            'doctor' => $doctor,
            'schedule' => $service->schedule($doctorId),
            'leaves' => $service->leaves($doctorId),
            'stats' => (new DashboardService($this->app))->doctor($doctorId),
            'customers' => $service->assignedCustomers($doctorId),
            'visits' => $db->select(
                'SELECT v.*, p.name AS pet_name FROM visits v INNER JOIN pets p ON p.id = v.pet_id WHERE v.doctor_id = ? ORDER BY v.id DESC LIMIT 10',
                [$doctorId]
            ),
        ]);
    }

    public function edit(Request $request, string $id): Response
    {
        $doctor = (new DoctorService($this->app))->find((int) $id);

        if ($doctor === null) {
            $this->notFound('پزشک یافت نشد.');
        }

        return $this->view('admin/doctors/form', ['doctor' => $doctor]);
    }

    public function update(Request $request, string $id): Response
    {
        $data = $this->validate($request, [
            'full_name' => 'required|string|max:150',
            'password' => 'nullable|password:8|confirmed',
            'specialty' => 'nullable|string|max:120',
            'medical_code' => 'nullable|string|max:50',
            'bio' => 'nullable|string|max:2000',
            'color' => 'nullable|string|max:20',
            'is_active' => 'nullable|boolean',
        ], '/admin/doctors/' . (int) $id . '/edit');

        if ($data instanceof Response) {
            return $data;
        }

        try {
            (new DoctorService($this->app))->update((int) $id, $data, (int) $this->app->auth()->id());
        } catch (Throwable $e) {
            return $this->redirectWithErrors('/admin/doctors/' . (int) $id . '/edit', ['full_name' => $e->getMessage()], 'ویرایش پزشک انجام نشد.');
        }

        return $this->redirectWithSuccess('/admin/doctors/' . (int) $id, 'اطلاعات پزشک به‌روزرسانی شد.');
    }

    public function schedule(Request $request, string $id): Response
    {
        $service = new DoctorService($this->app);
        $doctor = $service->find((int) $id);

        if ($doctor === null) {
            $this->notFound('پزشک یافت نشد.');
        }

        return $this->view('admin/doctors/schedule', [
            'doctor' => $doctor,
            'schedule' => $service->schedule((int) $doctor['id']),
            'leaves' => $service->leaves((int) $doctor['id']),
        ]);
    }

    public function saveSchedule(Request $request, string $id): Response
    {
        $service = new DoctorService($this->app);
        $doctor = $service->find((int) $id);

        if ($doctor === null) {
            $this->notFound('پزشک یافت نشد.');
        }

        $days = [];
        $input = $request->input('days', []);

        if (is_array($input)) {
            foreach ($input as $weekday => $row) {
                if (!is_array($row)) {
                    continue;
                }

                $days[] = [
                    'weekday' => (int) $weekday,
                    'is_active' => isset($row['is_active']) ? 1 : 0,
                    'start_time' => (string) ($row['start_time'] ?? '09:00'),
                    'end_time' => (string) ($row['end_time'] ?? '17:00'),
                    'slot_duration' => empty($row['slot_duration']) ? null : (int) $row['slot_duration'],
                ];
            }
        }

        try {
            $service->saveSchedule((int) $doctor['id'], $days, (int) $this->app->auth()->id());
        } catch (Throwable $e) {
            return $this->redirectWithErrors('/admin/doctors/' . (int) $doctor['id'] . '/schedule', [], $e->getMessage());
        }

        return $this->redirectWithSuccess('/admin/doctors/' . (int) $doctor['id'] . '/schedule', 'برنامه هفتگی پزشک ذخیره شد.');
    }

    public function addLeave(Request $request, string $id): Response
    {
        $service = new DoctorService($this->app);
        $doctor = $service->find((int) $id);

        if ($doctor === null) {
            $this->notFound('پزشک یافت نشد.');
        }

        try {
            $service->addLeave(
                (int) $doctor['id'],
                $request->string('date'),
                $request->string('reason') ?: null,
                (int) $this->app->auth()->id()
            );
        } catch (Throwable $e) {
            return $this->redirectWithErrors('/admin/doctors/' . (int) $doctor['id'] . '/schedule', [], $e->getMessage());
        }

        return $this->redirectWithSuccess('/admin/doctors/' . (int) $doctor['id'] . '/schedule', 'مرخصی ثبت شد.');
    }

    public function deleteLeave(Request $request, string $id, string $leaveId): Response
    {
        (new DoctorService($this->app))->removeLeave((int) $leaveId, (int) $id);

        return $this->redirectWithSuccess('/admin/doctors/' . (int) $id . '/schedule', 'مرخصی حذف شد.');
    }
}
