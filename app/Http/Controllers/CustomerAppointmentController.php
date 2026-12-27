<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use App\Services\BookingService;
use App\Services\DoctorService;
use App\Services\MedicalService;
use App\Services\PetService;
use Throwable;

final class CustomerAppointmentController extends Controller
{
    public function index(Request $request): Response
    {
        $customer = current_customer();
        $db = $this->app->db();

        return $this->view('customer/appointments/index', [
            'customer' => $customer,
            'appointments' => $db->select(
                'SELECT a.*, p.name AS pet_name, d.full_name AS doctor_name, vt.name_fa AS visit_type_name
                 FROM appointments a
                 INNER JOIN pets p ON p.id = a.pet_id
                 INNER JOIN doctors d ON d.id = a.doctor_id
                 INNER JOIN visit_types vt ON vt.id = a.visit_type_id
                 WHERE a.customer_id = ?
                 ORDER BY a.appointment_date DESC, a.start_time DESC',
                [(int) $customer['id']]
            ),
        ]);
    }

    public function book(Request $request): Response
    {
        $customer = current_customer();
        $petService = new PetService($this->app);
        $doctorService = new DoctorService($this->app);
        $booking = new BookingService($this->app->db(), $this->app->settings());

        $doctorId = $request->int('doctor_id', 0) ?: null;
        $visitTypeId = $request->int('visit_type_id', 0) ?: null;
        $date = parse_date_input($request->string('date')) ?? local_today();

        $slots = ($doctorId !== null && $visitTypeId !== null)
            ? $booking->availableSlots($doctorId, $date, $visitTypeId)
            : [];

        return $this->view('customer/appointments/book', [
            'customer' => $customer,
            'doctors' => $doctorService->all(),
            'visitTypes' => $doctorService->visitTypes(),
            'pets' => $petService->forCustomer((int) $customer['id']),
            'slots' => $slots,
            'selected' => [
                'doctor_id' => $doctorId,
                'visit_type_id' => $visitTypeId,
                'date' => $date,
                'pet_id' => $request->int('pet_id', 0) ?: null,
                'start_time' => $request->string('start_time'),
            ],
            'minNotice' => (int) setting('min_notice_minutes', 60),
        ]);
    }

    public function store(Request $request): Response
    {
        $customer = current_customer();
        $data = $this->validate($request, [
            'pet_id' => 'required|integer|exists:pets,id',
            'doctor_id' => 'required|integer|exists:doctors,id',
            'visit_type_id' => 'required|integer|exists:visit_types,id',
            'appointment_date' => 'required|string|max:20',
            'start_time' => 'required|time',
            'customer_notes' => 'nullable|string|max:1000',
        ], '/customer/book');

        if ($data instanceof Response) {
            return $data;
        }

        $data['customer_id'] = (int) $customer['id'];

        try {
            $appointment = (new BookingService($this->app->db(), $this->app->settings()))->book(
                $data,
                actor_context(),
                'customer_panel'
            );
        } catch (HttpException $e) {
            $this->app->session()->flash('error', $e->getMessage());

            return $this->redirect('/customer/book?doctor_id=' . $request->int('doctor_id')
                . '&visit_type_id=' . $request->int('visit_type_id')
                . '&date=' . urlencode($request->string('appointment_date'))
                . '&pet_id=' . $request->int('pet_id'));
        }

        $message = $appointment['status'] === 'confirmed'
            ? 'نوبت شما ثبت و تأیید شد.'
            : 'درخواست نوبت ثبت شد و پس از تأیید کلینیک نهایی می‌شود.';

        return $this->redirectWithSuccess('/customer/appointments/' . $appointment['id'], $message);
    }

    public function show(Request $request, string $id): Response
    {
        $customer = current_customer();
        $db = $this->app->db();
        $appointment = $db->first(
            'SELECT a.*, p.name AS pet_name, d.full_name AS doctor_name, vt.name_fa AS visit_type_name
             FROM appointments a
             INNER JOIN pets p ON p.id = a.pet_id
             INNER JOIN doctors d ON d.id = a.doctor_id
             INNER JOIN visit_types vt ON vt.id = a.visit_type_id
             WHERE a.id = ? AND a.customer_id = ?',
            [(int) $id, (int) $customer['id']]
        );

        if ($appointment === null) {
            $this->notFound('نوبت یافت نشد.');
        }

        return $this->view('customer/appointments/show', [
            'appointment' => $appointment,
            'visit' => (new MedicalService($this->app))->findByAppointment((int) $id),
        ]);
    }

    public function cancel(Request $request, string $id): Response
    {
        $customer = current_customer();
        $db = $this->app->db();
        $appointment = $db->first(
            'SELECT * FROM appointments WHERE id = ? AND customer_id = ?',
            [(int) $id, (int) $customer['id']]
        );

        if ($appointment === null) {
            $this->notFound('نوبت یافت نشد.');
        }

        try {
            (new BookingService($db, $this->app->settings()))->transition(
                (int) $id,
                'cancelled',
                actor_context(),
                $request->string('reason') ?: 'لغو توسط مشتری'
            );
        } catch (HttpException $e) {
            $this->app->session()->flash('error', $e->getMessage());

            return $this->redirect('/customer/appointments/' . (int) $id);
        } catch (Throwable $e) {
            $this->app->logger()->error($e);
            $this->app->session()->flash('error', 'لغو نوبت انجام نشد.');

            return $this->redirect('/customer/appointments/' . (int) $id);
        }

        return $this->redirectWithSuccess('/customer/appointments', 'نوبت شما لغو شد.');
    }

    public function visit(Request $request, string $id): Response
    {
        $customer = current_customer();
        $visit = (new MedicalService($this->app))->findVisit((int) $id);

        if ($visit === null || (int) $visit['customer_id'] !== (int) $customer['id']) {
            $this->notFound('پرونده یافت نشد.');
        }

        return $this->view('shared/visit', [
            'visit' => $visit,
            'entries' => (new MedicalService($this->app))->entriesForVisit((int) $id),
        ]);
    }
}
