<?php

declare(strict_types=1);

namespace Tests\Feature;

use Database\Seeders\DemoSeeder;
use Tests\Support\TestCase;

final class DemoSeederTest extends TestCase
{
    public function testDemoSeederCreatesUsableDataset(): void
    {
        DemoSeeder::run($this->db);

        $this->assertSame(2, $this->dbCount('doctors'));
        $this->assertSame(3, $this->dbCount('customers'));
        $this->assertSame(4, $this->dbCount('pets'));
        $this->assertSame(4, $this->dbCount('appointments'));
        $this->assertSame(2, $this->dbCount('visits'));
        $this->assertSame(2, $this->dbCount('appointments', ['status' => 'completed']));
    }

    public function testDemoSeederIsIdempotent(): void
    {
        DemoSeeder::run($this->db);
        DemoSeeder::run($this->db);

        $this->assertSame(2, $this->dbCount('doctors'));
        $this->assertSame(4, $this->dbCount('appointments'));
    }

    public function testDemoCustomerCanLogInAndSeePets(): void
    {
        DemoSeeder::run($this->db);
        $user = $this->dbRow('users', ['mobile' => '09350002001']);
        $this->assertNotNull($user);

        $response = $this->login([
            'mobile' => '09350002001',
            'password' => 'Demo12345',
            'id' => (int) $user['id'],
        ]);

        $this->assertRedirect($response, '/customer');
        $this->assertStatus($this->get('/customer/pets'), 200);
    }
}
