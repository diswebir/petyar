<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use App\Services\BookingService;
use App\Services\MedicalService;
use Throwable;

final class DoctorAppointmentController extends Controller
{
    public function index(Request $request): Response
    {
        $doctor = current_doctor();
        $db = $this->app->db();
        $date = parse_date_input($request->string('date')) ?? local_today();
        $status = $request->string('status');

        $sql = 'SELECT a.*, c.full_name AS customer_name, c.mobile AS customer_mobile,
                       p.name AS pet_name, pt.name_fa AS pet_type_name, vt.name_fa AS visit_type_name
                FROM appointments a
                INNER JOIN customers c ON c.id = a.customer_id
                INNER JOIN pets p ON p.id = a.pet_id
                INNER JOIN pet_types pt ON pt.id = p.pet_type_id
                INNER JOIN visit_types vt ON vt.id = a.visit_type_id
                WHERE a.doctor_id = ? AND a.appointment_date = ?';
        $bindings = [(int) $doctor['id'], $date];

        if ($status !== '') {
            $sql .= ' AND a.status = ?';
            $bindings[] = $status;
        }

        $sql .= ' ORDER BY a.start_time ASC';

        return $this->view('doctor/appointments', [
            'appointments' => $db->select($sql, $bindings),
            'date' => $date,
            'status' => $status,
            'today' => local_today(),
        ]);
    }

    public function show(Request $request, string $id): Response
    {
        $doctor = current_doctor();
        $db = $this->app->db();
        $appointment = $db->first(
            'SELECT a.*, c.full_name AS customer_name, c.mobile AS customer_mobile,
                    p.name AS pet_name, p.gender AS pet_gender, pt.name_fa AS pet_type_name,
                    vt.name_fa AS visit_type_name, d.full_name AS doctor_name
             FROM appointments a
             INNER JOIN customers c ON c.id = a.customer_id
             INNER JOIN pets p ON p.id = a.pet_id
             INNER JOIN pet_types pt ON pt.id = p.pet_type_id
             INNER JOIN visit_types vt ON vt.id = a.visit_type_id
             INNER JOIN doctors d ON d.id = a.doctor_id
             WHERE a.id = ? AND a.doctor_id = ?',
            [(int) $id, (int) $doctor['id']]
        );

        if ($appointment === null) {
            $this->notFound('نوبت یافت نشد.');
        }

        $medical = new MedicalService($this->app);

        return $this->view('doctor/appointment', [
            'appointment' => $appointment,
            'visit' => $medical->findByAppointment((int) $id),
            'documents' => (new \App\Services\DocumentService($this->app))->forPet((int) $appointment['pet_id']),
            'history' => $db->select(
                'SELECT * FROM appointment_status_history WHERE appointment_id = ? ORDER BY id ASC',
                [(int) $id]
            ),
            'petVisits' => $db->select(
                'SELECT v.*, d.full_name AS doctor_name FROM visits v INNER JOIN doctors d ON d.id = v.doctor_id WHERE v.pet_id = ? ORDER BY v.visit_date DESC LIMIT 10',
                [(int) $appointment['pet_id']]
            ),
        ]);
    }

    public function status(Request $request, string $id): Response
    {
        $doctor = current_doctor();
        $reason = $request->string('reason');

        try {
            (new BookingService($this->app->db(), $this->app->settings()))->transition(
                (int) $id,
                $request->string('status'),
                actor_context(),
                $reason !== '' ? $reason : null
            );
        } catch (HttpException $e) {
            $this->app->session()->flash('error', $e->getMessage());

            return $this->redirect('/doctor/appointments/' . (int) $id);
        }

        return $this->redirectWithSuccess('/doctor/appointments/' . (int) $id, 'وضعیت نوبت به‌روزرسانی شد.');
    }

    public function recordVisit(Request $request, string $id): Response
    {
        $doctor = current_doctor();
        $appointment = $this->app->db()->first(
            'SELECT * FROM appointments WHERE id = ? AND doctor_id = ?',
            [(int) $id, (int) $doctor['id']]
        );

        if ($appointment === null) {
            $this->notFound('نوبت یافت نشد.');
        }

        try {
            (new MedicalService($this->app))->recordVisit($appointment, $request->post, actor_context());

            if ($request->input('complete') !== null) {
                (new BookingService($this->app->db(), $this->app->settings()))->transition(
                    (int) $id,
                    'completed',
                    actor_context(),
                    'تکمیل پس از ثبت ویزیت'
                );
            }
        } catch (HttpException $e) {
            $this->app->session()->flash('error', $e->getMessage());

            return $this->redirect('/doctor/appointments/' . (int) $id);
        } catch (Throwable $e) {
            $this->app->logger()->error($e);
            $this->app->session()->flash('error', 'ثبت پرونده انجام نشد.');

            return $this->redirect('/doctor/appointments/' . (int) $id);
        }

        return $this->redirectWithSuccess('/doctor/appointments/' . (int) $id, 'پرونده ویزیت ثبت شد.');
    }

    public function visit(Request $request, string $id): Response
    {
        $doctor = current_doctor();
        $visit = (new MedicalService($this->app))->findVisit((int) $id);

        if ($visit === null || (int) $visit['doctor_id'] !== (int) $doctor['id']) {
            $this->notFound('پرونده یافت نشد.');
        }

        return $this->view('shared/visit', [
            'visit' => $visit,
            'entries' => (new MedicalService($this->app))->entriesForVisit((int) $id),
        ]);
    }
}
