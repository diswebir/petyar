<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\Support\TestCase;

/**
 * Renders every panel page once. Catches missing views, undefined variables and
 * template fatals that unit tests cannot see.
 */
final class PanelSmokeTest extends TestCase
{
    /** @var array<string,array<string,mixed>> */
    private array $fixtures = [];

    private function seedFixtures(): void
    {
        $admin = $this->createAdmin(['full_name' => 'مدیر کلینیک']);
        $doctor = $this->createDoctor(['full_name' => 'دکتر آزمون']);
        $customer = $this->createCustomerWithLogin(['full_name' => 'مشتری آزمون']);
        $pet = $this->createPet((int) $customer['id'], ['name' => 'پت آزمون']);
        $appointment = $this->createAppointment((int) $customer['id'], (int) $pet['id'], (int) $doctor['doctor_id']);

        $visitId = $this->db->insert('visits', [
            'appointment_id' => $appointment['id'],
            'customer_id' => $customer['id'],
            'pet_id' => $pet['id'],
            'doctor_id' => $doctor['doctor_id'],
            'visit_date' => $appointment['appointment_date'],
            'chief_complaint' => 'بی‌اشتهایی',
            'examination' => 'دمای بدن طبیعی',
            'diagnosis' => 'کم‌آبی خفیف',
            'treatment' => 'مایع‌درمانی',
            'prescription' => 'محلول او آر اس',
            'weight' => 4.2,
            'outcome' => 'treated',
            'created_by' => $doctor['id'],
            'created_at' => gmdate('Y-m-d H:i:s'),
        ]);

        $this->db->update('appointments', ['status' => 'completed'], ['id' => $appointment['id']]);
        $this->db->update('pets', ['visit_status' => 'visited'], ['id' => $pet['id']]);

        $this->fixtures = compact('admin', 'doctor', 'customer', 'pet', 'appointment', 'visitId');
    }

    public function testAdminPanelPagesRender(): void
    {
        $this->seedFixtures();
        $f = $this->fixtures;
        $this->login($f['admin']);

        $routes = [
            '/admin',
            '/admin/calendar',
            '/admin/customers',
            '/admin/customers/create',
            '/admin/customers/' . $f['customer']['id'],
            '/admin/customers/' . $f['customer']['id'] . '/edit',
            '/admin/pets',
            '/admin/pets/create',
            '/admin/pets/' . $f['pet']['id'],
            '/admin/pets/' . $f['pet']['id'] . '/edit',
            '/admin/doctors',
            '/admin/doctors/create',
            '/admin/doctors/' . $f['doctor']['doctor_id'],
            '/admin/doctors/' . $f['doctor']['doctor_id'] . '/edit',
            '/admin/doctors/' . $f['doctor']['doctor_id'] . '/schedule',
            '/admin/appointments',
            '/admin/appointments/create',
            '/admin/appointments/' . $f['appointment']['id'],
            '/admin/reports',
            '/admin/settings',
            '/admin/activity',
            '/admin/backups',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $this->assertStatus($response, 200);
            $this->assertStringNotContains('Fatal error', $response->body, 'Fatal error on ' . $route);
            $this->assertStringNotContains('Undefined variable', $response->body, 'Undefined variable on ' . $route);
        }
    }

    public function testDoctorPanelPagesRender(): void
    {
        $this->seedFixtures();
        $f = $this->fixtures;
        $this->login($f['doctor']);

        $routes = [
            '/doctor',
            '/doctor/appointments',
            '/doctor/appointments/' . $f['appointment']['id'],
            '/doctor/patients',
            '/doctor/patients/' . $f['customer']['id'],
            '/doctor/schedule',
            '/doctor/visits/' . $f['visitId'],
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $this->assertStatus($response, 200);
            $this->assertStringNotContains('Fatal error', $response->body, 'Fatal error on ' . $route);
        }
    }

    public function testCustomerPanelPagesRender(): void
    {
        $this->seedFixtures();
        $f = $this->fixtures;
        $this->login($f['customer']);

        $routes = [
            '/customer',
            '/customer/pets',
            '/customer/pets/create',
            '/customer/pets/' . $f['pet']['id'],
            '/customer/pets/' . $f['pet']['id'] . '/edit',
            '/customer/appointments',
            '/customer/book',
            '/customer/appointments/' . $f['appointment']['id'],
            '/customer/visits/' . $f['visitId'],
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $this->assertStatus($response, 200);
            $this->assertStringNotContains('Fatal error', $response->body, 'Fatal error on ' . $route);
        }
    }

    public function testReportExportReturnsCsv(): void
    {
        $this->seedFixtures();
        $this->login($this->fixtures['admin']);

        $day = jdate((string) $this->fixtures['appointment']['appointment_date'], 'Y/m/d', false);
        $response = $this->get('/admin/reports/export', ['from' => $day, 'to' => $day]);

        $this->assertStatus($response, 200);
        $this->assertStringContains('text/csv', (string) $response->header('Content-Type'));
        $this->assertStringContains('attachment;', (string) $response->header('Content-Disposition'));
        $this->assertStringContains('کد نوبت', $response->body);
        $this->assertStringContains("\xEF\xBB\xBF", $response->body);

        $row = $this->dbRow('appointments', ['id' => $this->fixtures['appointment']['id']]);
        $this->assertNotNull($row);
        $this->assertStringContains((string) $row['appointment_code'], $response->body, 'CSV body: ' . mb_substr($response->body, 0, 400));
    }

    public function testFinanceModuleIsNotPartOfTheMvp(): void
    {
        $this->seedFixtures();
        $this->login($this->fixtures['admin']);

        // Finance/accounting is explicitly out of MVP scope; this guards against
        // half-wired navigation links to a controller that does not exist.
        $this->assertStatus($this->get('/admin/finance'), 404);
    }
}
