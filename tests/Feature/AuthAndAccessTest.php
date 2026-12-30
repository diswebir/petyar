<?php
namespace Tests\Feature;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Doctor;
use App\Models\Pet;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
class AuthAndAccessTest extends TestCase
{
    use RefreshDatabase;
    private User $admin; private User $doctorUser; private Doctor $doctor; private User $customerUser; private Customer $customer; private Pet $pet;
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = $this->makeUser('مدیر', '09121111111', 'admin', 'admin');
        $this->doctorUser = $this->makeUser('دکتر تست', '09122222222', 'doctor1', 'doctor');
        $this->doctor = Doctor::create(['user_id' => $this->doctorUser->id, 'specialty_fa' => 'عمومی', 'is_active' => true]);
        $this->customerUser = $this->makeUser('مشتری تست', '09123333333', 'cust1', 'customer');
        $this->customer = Customer::create([
            'user_id' => $this->customerUser->id, 'customer_code' => 'CUS-2026-00001',
            'first_name' => 'مشتری', 'last_name' => 'تست', 'notes' => 'SECRET_ADMIN_NOTE_XYZ',
        ]);
        $this->pet = Pet::create(['customer_id' => $this->customer->id, 'name' => 'پیشی']);
    }
    private function makeUser(string $name, string $mobile, string $username, string $role): User
    {
        $u = User::create(['full_name' => $name, 'mobile' => $mobile, 'username' => $username, 'password' => Hash::make('password123'), 'is_active' => true]);
        $u->assignRole($role);
        return $u;
    }
    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $this->post('/login', ['identifier' => '09121111111', 'password' => 'password123'])
            ->assertRedirect('/admin/dashboard');
        $this->get('/admin/dashboard')->assertOk()->assertSee('داشبورد مدیریت');
    }
    public function test_wrong_password_and_inactive_user_are_rejected(): void
    {
        $this->post('/login', ['identifier' => '09121111111', 'password' => 'wrong-pass-1'])
            ->assertSessionHasErrors('identifier');
        $inactive = $this->makeUser('غیرفعال', '09124444444', 'inactive1', 'customer');
        $inactive->update(['is_active' => false]);
        $this->post('/login', ['identifier' => '09124444444', 'password' => 'password123'])
            ->assertSessionHasErrors('identifier');
    }
    public function test_must_change_password_gate(): void
    {
        $this->admin->update(['must_change_password' => true]);
        $this->actingAs($this->admin)->get('/admin/dashboard')->assertRedirect('/change-password');
        $this->actingAs($this->admin)->get('/change-password')->assertOk();
    }
    public function test_customer_cannot_access_admin_and_guest_redirects_to_login(): void
    {
        $this->actingAs($this->customerUser)->get('/admin/customers')->assertForbidden();
        $this->actingAs($this->customerUser)->get('/doctor/dashboard')->assertForbidden();
        \Illuminate\Support\Facades\Auth::logout();
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/')->assertRedirect('/login');
    }
    public function test_customer_sees_only_own_pets(): void
    {
        $otherUser = $this->makeUser('دیگری', '09125555555', 'other1', 'customer');
        $otherCustomer = Customer::create(['user_id' => $otherUser->id, 'customer_code' => 'CUS-2026-00002', 'first_name' => 'دیگری', 'last_name' => 'تست']);
        $otherPet = Pet::create(['customer_id' => $otherCustomer->id, 'name' => 'سگ دیگری']);
        $this->actingAs($this->customerUser)->get('/customer/pets/' . $otherPet->id)->assertNotFound();
        $this->actingAs($this->customerUser)->get('/customer/pets/' . $this->pet->id)->assertOk()->assertSee('پیشی');
    }
    public function test_doctor_sees_customer_only_with_relationship_and_without_admin_notes(): void
    {
        $this->actingAs($this->doctorUser)->get('/doctor/customers/' . $this->customer->id)->assertNotFound();
        Appointment::create([
            'customer_id' => $this->customer->id, 'pet_id' => $this->pet->id, 'doctor_id' => $this->doctor->id,
            'appointment_date' => now()->addDay()->toDateString(), 'start_time' => '10:00', 'end_time' => '10:30',
            'status' => 'confirmed',
        ]);
        $this->actingAs($this->doctorUser)->get('/doctor/customers/' . $this->customer->id)
            ->assertOk()->assertDontSee('SECRET_ADMIN_NOTE_XYZ');
    }
    public function test_admin_can_update_clinic_settings(): void
    {
        $this->actingAs($this->admin)->put('/admin/settings', [
            'clinic_name' => 'کلینیک تست',
            'clinic_phone' => '02112345678',
            'clinic_address' => '',
            'brand_color' => '#123456',
            'appointment_duration_minutes' => '30',
            'booking_notice' => 'پیام تست',
        ])->assertRedirect();
        $this->assertDatabaseHas('settings', ['key' => 'clinic_name', 'value' => 'کلینیک تست']);
    }
}
