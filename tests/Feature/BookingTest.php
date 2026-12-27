<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Services\BookingService;
use Tests\Support\TestCase;

final class BookingTest extends TestCase
{
    /** @return array{0:array<string,mixed>,1:array<string,mixed>,2:array<string,mixed>,3:string,4:string,5:int} */
    private function scenario(): array
    {
        $doctor = $this->createDoctor();
        $customer = $this->createCustomerWithLogin();
        $pet = $this->createPet((int) $customer['id']);
        $date = $this->nextWorkingDate();
        $visitTypeId = (int) $this->db->scalar('SELECT id FROM visit_types ORDER BY id ASC LIMIT 1');

        $slots = (new BookingService($this->db, $this->app->settings()))
            ->availableSlots((int) $doctor['doctor_id'], $date, $visitTypeId);

        $this->assertTrue($slots !== [], 'Expected at least one available slot on ' . $date);

        return [$doctor, $customer, $pet, $date, $slots[0]['start'], $visitTypeId];
    }

    public function testCustomerCanBookAnAvailableSlot(): void
    {
        [$doctor, $customer, $pet, $date, $start, $visitTypeId] = $this->scenario();
        $this->login($customer);

        $response = $this->post('/customer/book', [
            'pet_id' => $pet['id'],
            'doctor_id' => $doctor['doctor_id'],
            'visit_type_id' => $visitTypeId,
            'appointment_date' => $date,
            'start_time' => $start,
            'customer_notes' => 'سرفه خشک',
        ]);

        $this->assertRedirect($response, '/customer/appointments/');

        $appointment = $this->dbRow('appointments', ['pet_id' => $pet['id']]);
        $this->assertNotNull($appointment, 'Appointment was not stored.');
        $this->assertSame('pending', $appointment['status']);
        $this->assertSame('customer_panel', $appointment['source']);
        $this->assertSame($date, $appointment['appointment_date']);
    }

    public function testDoubleBookingTheSameSlotIsRejected(): void
    {
        [$doctor, $customer, $pet, $date, $start, $visitTypeId] = $this->scenario();
        $secondPet = $this->createPet((int) $customer['id'], ['name' => 'پت دوم']);
        $this->login($customer);

        $payload = [
            'doctor_id' => $doctor['doctor_id'],
            'visit_type_id' => $visitTypeId,
            'appointment_date' => $date,
            'start_time' => $start,
        ];

        $this->post('/customer/book', $payload + ['pet_id' => $pet['id']]);
        $this->assertSame(1, $this->dbCount('appointments'));

        $second = $this->post('/customer/book', $payload + ['pet_id' => $secondPet['id']]);
        $this->assertRedirect($second, '/customer/book');
        $this->assertSame(1, $this->dbCount('appointments'), 'Overlapping appointment was stored.');
    }

    public function testCustomerCannotBookForAnotherCustomersPet(): void
    {
        [$doctor, $customer, , $date, $start, $visitTypeId] = $this->scenario();
        $stranger = $this->createCustomer();
        $strangerPet = $this->createPet((int) $stranger['id']);

        $this->login($customer);

        $response = $this->post('/customer/book', [
            'pet_id' => $strangerPet['id'],
            'doctor_id' => $doctor['doctor_id'],
            'visit_type_id' => $visitTypeId,
            'appointment_date' => $date,
            'start_time' => $start,
        ]);

        $this->assertRedirect($response, '/customer/book');
        $this->assertSame(0, $this->dbCount('appointments'), 'Foreign pet appointment was stored.');
    }

    public function testAdminCanApproveAndDoctorCanCompleteWithVisit(): void
    {
        $doctor = $this->createDoctor();
        $customer = $this->createCustomerWithLogin();
        $pet = $this->createPet((int) $customer['id']);
        $appointment = $this->createAppointment(
            (int) $customer['id'],
            (int) $pet['id'],
            (int) $doctor['doctor_id'],
            ['status' => 'pending', 'created_by' => $customer['user_id']]
        );

        $this->login($this->createAdmin());
        $this->post('/admin/appointments/' . $appointment['id'] . '/status', ['status' => 'confirmed']);
        $this->assertSame('confirmed', $this->dbRow('appointments', ['id' => $appointment['id']])['status']);

        $this->logout();
        $this->login($doctor);

        $response = $this->post('/doctor/appointments/' . $appointment['id'] . '/visit', [
            'diagnosis' => 'عفونت گوش',
            'treatment' => 'آنتی‌بیوتیک',
            'outcome' => 'treated',
            'complete' => '1',
        ]);
        $this->assertRedirect($response, '/doctor/appointments/' . $appointment['id']);

        $this->assertSame('completed', $this->dbRow('appointments', ['id' => $appointment['id']])['status']);
        $this->assertSame(1, $this->dbCount('visits', ['appointment_id' => $appointment['id']]));
        $this->assertSame('visited', $this->dbRow('pets', ['id' => $pet['id']])['visit_status']);
    }

    public function testCompletingWithoutAVisitIsRejected(): void
    {
        $doctor = $this->createDoctor();
        $customer = $this->createCustomer();
        $pet = $this->createPet((int) $customer['id']);
        $appointment = $this->createAppointment(
            (int) $customer['id'],
            (int) $pet['id'],
            (int) $doctor['doctor_id'],
            ['status' => 'confirmed']
        );

        $this->login($this->createAdmin());
        $response = $this->post('/admin/appointments/' . $appointment['id'] . '/status', ['status' => 'completed']);

        $this->assertRedirect($response, '/admin/appointments/' . $appointment['id']);
        $this->assertSame('confirmed', $this->dbRow('appointments', ['id' => $appointment['id']])['status']);
        $this->assertSee($this->get('/admin/appointments/' . $appointment['id']), 'باید ویزیت و پرونده ثبت شود');
    }

    public function testCancelledSlotBecomesAvailableAgain(): void
    {
        [$doctor, $customer, $pet, $date, $start, $visitTypeId] = $this->scenario();
        $appointment = $this->createAppointment(
            (int) $customer['id'],
            (int) $pet['id'],
            (int) $doctor['doctor_id'],
            ['appointment_date' => $date, 'start_time' => $start . ':00']
        );

        $this->login($customer);
        $this->post('/customer/appointments/' . $appointment['id'] . '/cancel', ['reason' => 'سفر']);
        $this->assertSame('cancelled', $this->dbRow('appointments', ['id' => $appointment['id']])['status']);

        $slotsAfter = (new BookingService($this->db, $this->app->settings()))
            ->availableSlots((int) $doctor['doctor_id'], $date, $visitTypeId);
        $starts = array_column($slotsAfter, 'start');
        $this->assertTrue(in_array(substr($start, 0, 5), $starts, true), 'Cancelled slot was not released.');
    }

    public function testTerminalStatusCannotBeChangedAgain(): void
    {
        $doctor = $this->createDoctor();
        $customer = $this->createCustomer();
        $pet = $this->createPet((int) $customer['id']);
        $appointment = $this->createAppointment(
            (int) $customer['id'],
            (int) $pet['id'],
            (int) $doctor['doctor_id'],
            ['status' => 'cancelled']
        );

        $this->login($this->createAdmin());
        $this->post('/admin/appointments/' . $appointment['id'] . '/status', ['status' => 'confirmed']);

        $this->assertSame('cancelled', $this->dbRow('appointments', ['id' => $appointment['id']])['status']);
    }

    public function testUnvisitedPetLimitIsEnforced(): void
    {
        $customer = $this->createCustomerWithLogin();
        $limit = (int) setting('max_unvisited_pets', 3);

        for ($i = 1; $i <= $limit; $i++) {
            $this->createPet((int) $customer['id'], ['name' => 'پت ' . $i]);
        }

        $this->login($customer);

        $response = $this->post('/customer/pets', [
            'name' => 'پت اضافه',
            'pet_type_id' => (int) $this->db->scalar('SELECT id FROM pet_types ORDER BY id ASC LIMIT 1'),
            'gender' => 'male',
        ]);

        $this->assertRedirect($response, '/customer/pets');
        $this->assertSame($limit, $this->dbCount('pets', ['customer_id' => $customer['id']]));
    }

    public function testDoctorCannotOpenAnotherDoctorsAppointment(): void
    {
        $owner = $this->createDoctor(['full_name' => 'دکتر اول']);
        $other = $this->createDoctor(['full_name' => 'دکتر دوم']);
        $customer = $this->createCustomer();
        $pet = $this->createPet((int) $customer['id']);
        $appointment = $this->createAppointment(
            (int) $customer['id'],
            (int) $pet['id'],
            (int) $owner['doctor_id']
        );

        $this->login($other);

        $this->assertStatus($this->get('/doctor/appointments/' . $appointment['id']), 404);
    }

    public function testCustomerCannotOpenAnotherCustomersAppointment(): void
    {
        $doctor = $this->createDoctor();
        $owner = $this->createCustomer();
        $pet = $this->createPet((int) $owner['id']);
        $appointment = $this->createAppointment(
            (int) $owner['id'],
            (int) $pet['id'],
            (int) $doctor['doctor_id']
        );

        $intruder = $this->createCustomerWithLogin();
        $this->login($intruder);

        $this->assertStatus($this->get('/customer/appointments/' . $appointment['id']), 404);
    }
}
