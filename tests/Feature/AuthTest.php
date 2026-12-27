<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\Support\TestCase;

final class AuthTest extends TestCase
{
    public function testLoginPageRenders(): void
    {
        $response = $this->get('/login');

        $this->assertStatus($response, 200);
        $this->assertStringContains('ورود به سامانه', $response->body);
        $this->assertStringContains('name="_token"', $response->body);
    }

    public function testAdminCanLoginAndSeeDashboard(): void
    {
        $admin = $this->createAdmin(['full_name' => 'مدیر کلینیک']);

        $response = $this->login($admin);
        $this->assertRedirect($response, '/admin');

        $dashboard = $this->get('/admin');
        $this->assertStatus($dashboard, 200);
        $this->assertStringContains('مدیر کلینیک', $dashboard->body);
        $this->assertStringContains('مشتریان', $dashboard->body);
    }

    public function testWrongPasswordIsRejected(): void
    {
        $admin = $this->createAdmin();

        $response = $this->post('/login', [
            'identifier' => $admin['mobile'],
            'password' => 'WrongPassword1',
        ]);

        $this->assertRedirect($response, '/login');
        $this->assertSame(1, $this->dbCount('login_attempts', ['successful' => 0]));
        $this->assertRedirect($this->get('/admin'), '/login');
    }

    public function testInactiveUserCannotLogin(): void
    {
        $admin = $this->createAdmin();
        $this->db->update('users', ['is_active' => 0], ['id' => $admin['id']]);

        $this->assertRedirect($this->login($admin), '/login');
    }

    public function testGuestIsRedirectedToLogin(): void
    {
        $this->assertRedirect($this->get('/admin'), '/login');
        $this->assertRedirect($this->get('/doctor'), '/login');
        $this->assertRedirect($this->get('/customer'), '/login');
    }

    public function testRoleSeparationByMiddleware(): void
    {
        $doctor = $this->createDoctor();
        $this->login($doctor);

        $this->assertStatus($this->get('/doctor'), 200);
        $this->assertStatus($this->get('/admin'), 403);
        $this->assertStatus($this->get('/customer'), 403);
    }

    public function testCustomerSeesOwnPanel(): void
    {
        $customer = $this->createCustomerWithLogin(['full_name' => 'مشتری یک']);
        $this->login($customer);

        $response = $this->get('/customer');
        $this->assertStatus($response, 200);
        $this->assertStringContains('حیوانات من', $response->body);
    }

    public function testCsrfProtectionRejectsInvalidToken(): void
    {
        $admin = $this->createAdmin();
        $this->get('/login');

        $response = $this->post('/login', [
            '_token' => 'invalid-token',
            'identifier' => $admin['mobile'],
            'password' => $admin['password'],
        ]);

        $this->assertStatus($response, 419);
        $this->assertSame(0, $this->dbCount('sessions', ['user_id' => $admin['id']]) > 0 ? 1 : 0);
    }

    public function testSuccessfulLoginRedirectsToRoleHome(): void
    {
        $doctor = $this->createDoctor();
        $this->assertRedirect($this->login($doctor), '/doctor');

        $this->post('/logout');
        $customer = $this->createCustomerWithLogin();
        $this->assertRedirect($this->login($customer), '/customer');
    }

    public function testLoginIsRateLimitedAfterFiveFailures(): void
    {
        $admin = $this->createAdmin();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['identifier' => $admin['mobile'], 'password' => 'nope']);
        }

        $response = $this->post('/login', [
            'identifier' => $admin['mobile'],
            'password' => $admin['password'],
        ]);

        $this->assertRedirect($response, '/login');
        $this->assertSame(0, (int) $this->db->scalar('SELECT COUNT(*) FROM sessions WHERE user_id = ?', [$admin['id']]));
    }

    public function testProfilePasswordChange(): void
    {
        $admin = $this->createAdmin();
        $this->login($admin);

        $response = $this->post('/profile', [
            'full_name' => 'مدیر جدید',
            'current_password' => $admin['password'],
            'password' => 'NewPassword123',
            'password_confirmation' => 'NewPassword123',
        ]);

        $this->assertRedirect($response, '/profile');
        $user = $this->dbRow('users', ['id' => $admin['id']]);
        $this->assertSame('مدیر جدید', $user['full_name']);
        $this->assertTrue(password_verify('NewPassword123', (string) $user['password']));
    }
}
