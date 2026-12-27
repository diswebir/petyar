<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Services\CustomerService;
use App\Services\DoctorService;
use App\Services\PetService;

final class DoctorPatientController extends Controller
{
    public function index(Request $request): Response
    {
        $doctor = current_doctor();

        return $this->view('doctor/patients', [
            'customers' => (new DoctorService($this->app))->assignedCustomers((int) $doctor['id']),
        ]);
    }

    public function show(Request $request, string $id): Response
    {
        $doctor = current_doctor();
        $db = $this->app->db();

        $assigned = (int) $db->scalar(
            'SELECT COUNT(*) FROM doctor_customer_assignments WHERE customer_id = ? AND doctor_id = ? AND is_current = 1',
            [(int) $id, (int) $doctor['id']]
        );

        $hasAppointment = (int) $db->scalar(
            'SELECT COUNT(*) FROM appointments WHERE customer_id = ? AND doctor_id = ?',
            [(int) $id, (int) $doctor['id']]
        );

        if ($assigned === 0 && $hasAppointment === 0) {
            $this->abort(403, 'این مشتری به شما اختصاص داده نشده است.');
        }

        $customer = (new CustomerService($this->app))->find((int) $id);
        if ($customer === null) {
            $this->notFound('مشتری یافت نشد.');
        }

        return $this->view('doctor/patient', [
            'customer' => $customer,
            'pets' => (new PetService($this->app))->forCustomer((int) $id),
            'appointments' => $db->select(
                'SELECT a.*, p.name AS pet_name, vt.name_fa AS visit_type_name
                 FROM appointments a
                 INNER JOIN pets p ON p.id = a.pet_id
                 INNER JOIN visit_types vt ON vt.id = a.visit_type_id
                 WHERE a.customer_id = ? AND a.doctor_id = ?
                 ORDER BY a.appointment_date DESC, a.start_time DESC LIMIT 20',
                [(int) $id, (int) $doctor['id']]
            ),
        ]);
    }
}
