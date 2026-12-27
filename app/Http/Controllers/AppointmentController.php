<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use App\Services\BookingService;
use App\Services\CustomerService;
use App\Services\DoctorService;
use App\Services\MedicalService;
use App\Services\PetService;
use Throwable;

final class AppointmentController extends Controller
{
    public function index(Request $request): Response
    {
        $booking = new BookingService($this->app->db(), $this->app->settings());
        $date = parse_date_input($request->string('date')) ?? local_today();
        $doctorId = $request->int('doctor_id', 0) ?: null;
        $status = $request->string('status');

        $appointments = $booking->appointmentsForDate($date, $doctorId);
        if ($status !== '') {
            $appointments = array_values(array_filter(
                $appointments,
                static fn (array $row): bool => $row['status'] === $status
            ));
        }

        return $this->view('admin/appointments/index', [
            'appointments' => $appointments,
            'date' => $date,
            'doctorId' => $doctorId,
            'status' => $status,
            'doctors' => (new DoctorService($this->app))->all(),
            'statuses' => ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled', 'rejected', 'no_show', 'expired'],
        ]);
    }

    public function create(Request $request): Response
    {
        $booking = new BookingService($this->app->db(), $this->app->settings());
        $doctorId = $request->int('doctor_id', 0) ?: null;
        $visitTypeId = $request->int('visit_type_id', 0) ?: null;
        $date = parse_date_input($request->string('date')) ?? local_today();
        $customerId = $request->int('customer_id', 0) ?: null;

        $slots = ($doctorId !== null && $visitTypeId !== null)
            ? $booking->availableSlots($doctorId, $date, $visitTypeId)
            : [];

        $pets = [];
        if ($customerId !== null) {
            $pets = (new PetService($this->app))->forCustomer($customerId);
        }

        return $this->view('admin/appointments/form', [
            'doctors' => (new DoctorService($this->app))->all(),
            'visitTypes' => (new DoctorService($this->app))->visitTypes(),
            'customers' => (new CustomerService($this->app))->paginate('', 1, 300)['items'],
            'pets' => $pets,
            'slots' => $slots,
            'selected' => [
                'doctor_id' => $doctorId,
                'visit_type_id' => $visitTypeId,
                'date' => $date,
                'customer_id' => $customerId,
                'pet_id' => $request->int('pet_id', 0) ?: null,
                'start_time' => $request->string('start_time'),
            ],
        ]);
    }

    public function store(Request $request): Response
    {
        $data = $this->validate($request, [
            'customer_id' => 'required|integer|exists:customers,id',
            'pet_id' => 'required|integer|exists:pets,id',
            'doctor_id' => 'required|integer|exists:doctors,id',
            'visit_type_id' => 'required|integer|exists:visit_types,id',
            'appointment_date' => 'required|string|max:20',
            'start_time' => 'required|time',
            'customer_notes' => 'nullable|string|max:1000',
            'internal_notes' => 'nullable|string|max:1000',
        ], '/admin/appointments/create');

        if ($data instanceof Response) {
            return $data;
        }

        try {
            $appointment = (new BookingService($this->app->db(), $this->app->settings()))->book(
                $data,
                actor_context(),
                'admin_panel'
            );
        } catch (HttpException $e) {
            $this->app->session()->flash('error', $e->getMessage());
            $this->app->session()->setOld($request->only([
                'customer_id', 'pet_id', 'doctor_id', 'visit_type_id', 'appointment_date', 'start_time',
            ]));

            return $this->redirect('/admin/appointments/create?doctor_id=' . $request->int('doctor_id')
                . '&visit_type_id=' . $request->int('visit_type_id')
                . '&date=' . urlencode($request->string('appointment_date'))
                . '&customer_id=' . $request->int('customer_id')
                . '&pet_id=' . $request->int('pet_id'));
        }

        return $this->redirectWithSuccess('/admin/appointments/' . $appointment['id'], 'نوبت با کد ' . $appointment['appointment_code'] . ' ثبت شد.');
    }

    public function show(Request $request, string $id): Response
    {
        $db = $this->app->db();
        $appointment = $db->first(
            'SELECT a.*, c.full_name AS customer_name, c.mobile AS customer_mobile, c.id AS customer_id,
                    p.name AS pet_name, p.id AS pet_id, pt.name_fa AS pet_type_name,
                    d.full_name AS doctor_name, vt.name_fa AS visit_type_name
             FROM appointments a
             INNER JOIN customers c ON c.id = a.customer_id
             INNER JOIN pets p ON p.id = a.pet_id
             INNER JOIN pet_types pt ON pt.id = p.pet_type_id
             INNER JOIN doctors d ON d.id = a.doctor_id
             INNER JOIN visit_types vt ON vt.id = a.visit_type_id
             WHERE a.id = ?',
            [(int) $id]
        );

        if ($appointment === null) {
            $this->notFound('نوبت یافت نشد.');
        }

        $medical = new MedicalService($this->app);

        return $this->view('admin/appointments/show', [
            'appointment' => $appointment,
            'history' => $db->select(
                'SELECT * FROM appointment_status_history WHERE appointment_id = ? ORDER BY id ASC',
                [(int) $id]
            ),
            'visit' => $medical->findByAppointment((int) $id),
        ]);
    }

    public function status(Request $request, string $id): Response
    {
        $status = $request->string('status');
        $reason = $request->string('reason');

        try {
            (new BookingService($this->app->db(), $this->app->settings()))->transition(
                (int) $id,
                $status,
                actor_context(),
                $reason !== '' ? $reason : null
            );
        } catch (HttpException $e) {
            $this->app->session()->flash('error', $e->getMessage());

            return $this->redirect('/admin/appointments/' . (int) $id);
        }

        return $this->redirectWithSuccess('/admin/appointments/' . (int) $id, 'وضعیت نوبت به‌روزرسانی شد.');
    }

    public function recordVisit(Request $request, string $id): Response
    {
        $db = $this->app->db();
        $appointment = $db->first('SELECT * FROM appointments WHERE id = ?', [(int) $id]);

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

            return $this->redirect('/admin/appointments/' . (int) $id);
        } catch (Throwable $e) {
            $this->app->logger()->error($e);
            $this->app->session()->flash('error', 'ثبت پرونده انجام نشد.');

            return $this->redirect('/admin/appointments/' . (int) $id);
        }

        return $this->redirectWithSuccess('/admin/appointments/' . (int) $id, 'پرونده ویزیت ثبت شد. اکنون می‌توانید نوبت را تکمیل کنید.');
    }
}
