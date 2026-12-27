<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Services\DoctorService;
use Throwable;

final class DoctorScheduleController extends Controller
{
    public function edit(Request $request): Response
    {
        $doctor = current_doctor();
        $service = new DoctorService($this->app);

        return $this->view('doctor/schedule', [
            'doctor' => $doctor,
            'schedule' => $service->schedule((int) $doctor['id']),
            'leaves' => $service->leaves((int) $doctor['id']),
        ]);
    }

    public function update(Request $request): Response
    {
        $doctor = current_doctor();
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
            (new DoctorService($this->app))->saveSchedule((int) $doctor['id'], $days, (int) $this->app->auth()->id());
        } catch (Throwable $e) {
            return $this->redirectWithErrors('/doctor/schedule', [], $e->getMessage());
        }

        return $this->redirectWithSuccess('/doctor/schedule', 'برنامه کاری شما ذخیره شد.');
    }

    public function addLeave(Request $request): Response
    {
        $doctor = current_doctor();

        try {
            (new DoctorService($this->app))->addLeave(
                (int) $doctor['id'],
                $request->string('date'),
                $request->string('reason') ?: null,
                (int) $this->app->auth()->id()
            );
        } catch (Throwable $e) {
            return $this->redirectWithErrors('/doctor/schedule', [], $e->getMessage());
        }

        return $this->redirectWithSuccess('/doctor/schedule', 'مرخصی ثبت شد.');
    }

    public function deleteLeave(Request $request, string $id): Response
    {
        $doctor = current_doctor();
        (new DoctorService($this->app))->removeLeave((int) $id, (int) $doctor['id']);

        return $this->redirectWithSuccess('/doctor/schedule', 'مرخصی حذف شد.');
    }
}
