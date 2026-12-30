<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Services\BookingService;
use App\Services\NotificationService;
use Tests\Support\TestCase;

final class NotificationTest extends TestCase
{
    public function testBookingNotifiesAdminDoctorAndCustomer(): void
    {
        $admin = $this->createAdmin();
        $doctor = $this->createDoctor();
        $customer = $this->createCustomerWithLogin();
        $pet = $this->createPet((int) $customer['id']);
        $visitTypeId = (int) $this->db->scalar('SELECT id FROM visit_types ORDER BY id ASC LIMIT 1');
        $date = $this->nextWorkingDate();

        $slot = (new BookingService($this->db, $this->app->settings()))
            ->availableSlots((int) $doctor['doctor_id'], $date, $visitTypeId)[0]['start'];

        (new BookingService($this->db, $this->app->settings()))->book([
            'customer_id' => (int) $customer['id'],
            'pet_id' => (int) $pet['id'],
            'doctor_id' => (int) $doctor['doctor_id'],
            'visit_type_id' => $visitTypeId,
            'appointment_date' => $date,
            'start_time' => substr((string) $slot, 0, 5),
        ], ['user_id' => (int) $admin['id'], 'roles' => ['admin'], 'customer_id' => null], 'admin_panel');

        $this->assertSame(1, $this->dbCount('notifications', ['user_id' => (int) $admin['id']]), 'Admin was not notified about a new booking.');
        $this->assertSame(1, $this->dbCount('notifications', ['user_id' => (int) $doctor['id']]), 'Doctor was not notified about a new booking.');
        $this->assertSame(1, $this->dbCount('notifications', ['user_id' => (int) $customer['user_id']]), 'Customer was not notified about their booking.');
        $this->assertSame(0, (new NotificationService($this->db))->unreadCount((int) $customer['user_id']) - 1);
    }

    public function testVisitRecordNotifiesCustomer(): void
    {
        $doctor = $this->createDoctor();
        $customer = $this->createCustomerWithLogin();
        $pet = $this->createPet((int) $customer['id']);
        $appointment = $this->createAppointment((int) $customer['id'], (int) $pet['id'], (int) $doctor['doctor_id'], ['status' => 'confirmed']);

        (new \App\Services\MedicalService($this->app))->recordVisit(
            $this->dbRow('appointments', ['id' => $appointment['id']]),
            ['diagnosis' => 'التهاب پوستی خفیف', 'treatment' => 'شامپو دارویی', 'outcome' => 'follow_up'],
            ['user_id' => (int) $doctor['id'], 'roles' => ['doctor'], 'doctor_id' => (int) $doctor['doctor_id']]
        );

        $row = $this->db->first(
            "SELECT * FROM notifications WHERE user_id = ? AND type = 'visit.recorded'",
            [(int) $customer['user_id']]
        );

        $this->assertTrue($row !== null, 'Customer was not notified about the recorded visit.');
        $this->assertTrue(str_contains((string) $row['link'], '/customer/visits/'), 'Visit notification link is wrong.');
    }

    public function testStatusChangeCreatesCustomerNotification(): void
    {
        $admin = $this->createAdmin();
        $doctor = $this->createDoctor();
        $customer = $this->createCustomerWithLogin();
        $pet = $this->createPet((int) $customer['id']);
        $appointment = $this->createAppointment((int) $customer['id'], (int) $pet['id'], (int) $doctor['doctor_id'], ['status' => 'pending']);

        (new BookingService($this->db, $this->app->settings()))->transition(
            (int) $appointment['id'],
            'confirmed',
            ['user_id' => (int) $admin['id'], 'roles' => ['admin'], 'customer_id' => null]
        );

        $row = $this->db->first(
            "SELECT * FROM notifications WHERE user_id = ? AND type = 'appointment.status'",
            [(int) $customer['user_id']]
        );
        $this->assertTrue($row !== null, 'Customer did not receive a status notification.');
        $this->assertTrue(str_contains((string) $row['title'], 'تأیید'), 'Notification title does not mention the new status.');
    }

    public function testRemindersAreSentOncePerAppointment(): void
    {
        $doctor = $this->createDoctor();
        $customer = $this->createCustomerWithLogin();
        $pet = $this->createPet((int) $customer['id']);
        $tomorrow = local_now()->modify('+1 day')->format('Y-m-d');

        $this->createAppointment((int) $customer['id'], (int) $pet['id'], (int) $doctor['doctor_id'], [
            'appointment_date' => $tomorrow,
            'status' => 'confirmed',
            'start_time' => '10:00:00',
            'blocked_until' => '10:35:00',
        ]);

        $service = new NotificationService($this->db);
        $first = $service->sendReminders();
        $second = $service->sendReminders();

        $this->assertSame(2, $first, 'Expected one reminder for the customer and one for the doctor.');
        $this->assertSame(0, $second, 'Reminders must not repeat on subsequent cron runs.');
        $this->assertSame(1, $this->dbCount('notifications', ['type' => 'appointment.reminder', 'user_id' => (int) $customer['user_id']]));
    }

    public function testCronRunIncludesReminderCount(): void
    {
        $doctor = $this->createDoctor();
        $customer = $this->createCustomerWithLogin();
        $pet = $this->createPet((int) $customer['id']);
        $this->createAppointment((int) $customer['id'], (int) $pet['id'], (int) $doctor['doctor_id'], [
            'appointment_date' => local_now()->modify('+1 day')->format('Y-m-d'),
            'status' => 'confirmed',
        ]);

        $result = (new \App\Services\CronService($this->app))->run();

        $this->assertTrue(array_key_exists('reminders', $result), 'Cron result has no reminders key.');
        $this->assertSame(2, $result['reminders']);
    }

    public function testUserCanReadOwnNotificationsOnly(): void
    {
        $admin = $this->createAdmin();
        $owner = $this->createCustomerWithLogin();
        $stranger = $this->createCustomerWithLogin();

        $notificationId = (new NotificationService($this->db))->notifyUser(
            (int) $owner['user_id'],
            'appointment.created',
            'اعلان تستی',
            'متن',
            '/customer',
            null
        ) ? (int) $this->db->scalar('SELECT MAX(id) FROM notifications') : 0;

        $this->assertTrue($notificationId > 0);

        $this->login($stranger);
        $this->assertSame(404, $this->post('/notifications/' . $notificationId . '/read')->status);

        $this->login($owner);
        $response = $this->post('/notifications/' . $notificationId . '/read');
        $this->assertSame(302, $response->status);
        $this->assertTrue($this->dbRow('notifications', ['id' => $notificationId])['read_at'] !== null, 'Notification was not marked as read.');

        $this->login($admin);
        $this->assertSame(200, $this->get('/notifications')->status);
    }

    public function testBellShowsUnreadCountOnDashboard(): void
    {
        $customer = $this->createCustomerWithLogin();
        (new NotificationService($this->db))->notifyUser((int) $customer['user_id'], 'appointment.reminder', 'یادآوری نوبت', 'فردا ساعت ۱۰');

        $response = $this->login($customer)->status === 302 ? $this->get('/customer') : $this->get('/customer');

        $this->assertSame(200, $response->status);
        $this->assertTrue(str_contains($response->body, 'bell__badge'), 'Bell badge is missing when there is an unread notification.');
    }
}
