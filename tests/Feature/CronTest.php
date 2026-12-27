<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Services\CronService;
use Tests\Support\TestCase;

final class CronTest extends TestCase
{
    public function testExpiredPendingAppointmentIsExpired(): void
    {
        $doctor = $this->createDoctor();
        $customer = $this->createCustomer();
        $pet = $this->createPet((int) $customer['id']);
        $appointment = $this->createAppointment(
            (int) $customer['id'],
            (int) $pet['id'],
            (int) $doctor['doctor_id'],
            ['status' => 'pending']
        );

        $this->db->update(
            'appointments',
            ['expires_at' => gmdate('Y-m-d H:i:s', time() - 3600)],
            ['id' => $appointment['id']]
        );

        $result = (new CronService($this->app))->run();

        $this->assertSame(1, $result['expired']);
        $this->assertSame('expired', $this->dbRow('appointments', ['id' => $appointment['id']])['status']);
    }

    public function testMissedAppointmentBecomesNoShow(): void
    {
        $doctor = $this->createDoctor();
        $customer = $this->createCustomer();
        $pet = $this->createPet((int) $customer['id']);
        $appointment = $this->createAppointment(
            (int) $customer['id'],
            (int) $pet['id'],
            (int) $doctor['doctor_id'],
            ['status' => 'confirmed', 'appointment_date' => gmdate('Y-m-d', strtotime('-3 days'))]
        );

        $result = (new CronService($this->app))->run();

        $this->assertTrue($result['no_show'] >= 1);
        $this->assertSame('no_show', $this->dbRow('appointments', ['id' => $appointment['id']])['status']);
    }

    public function testAutomaticBackupRunsAtMostOncePerDay(): void
    {
        setting('auto_backup_enabled');
        $this->app->settings()->set('auto_backup_enabled', '1', 'backups');

        $service = new CronService($this->app);
        $first = $service->createDailyBackupIfDue();
        $second = $service->createDailyBackupIfDue();

        $this->assertNotNull($first, 'Expected the first daily backup to be created.');
        $this->assertSame(null, $second);
        $this->assertSame(1, $this->dbCount('backup_records', ['mode' => 'auto']));
    }

    public function testCronIsIdempotent(): void
    {
        $doctor = $this->createDoctor();
        $customer = $this->createCustomer();
        $pet = $this->createPet((int) $customer['id']);
        $this->createAppointment(
            (int) $customer['id'],
            (int) $pet['id'],
            (int) $doctor['doctor_id'],
            ['status' => 'confirmed', 'appointment_date' => gmdate('Y-m-d', strtotime('-2 days'))]
        );

        $service = new CronService($this->app);
        $first = $service->run();
        $second = $service->run();

        $this->assertSame(1, $first['no_show']);
        $this->assertSame(0, $second['no_show']);
    }
}
