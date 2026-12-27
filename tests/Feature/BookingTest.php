<?php
namespace Tests\Feature;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Doctor;
use App\Models\Pet;
use App\Models\User;
use App\Services\BookingService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;
class BookingTest extends TestCase
{
    use RefreshDatabase;
    private Doctor $doctor; private Doctor $doctor2; private Customer $customer; private Pet $pet; private User $customerUser;
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $mkDoctor = function (string $mobile) {
            $u = User::create(['full_name' => 'پزشک ' . $mobile, 'mobile' => $mobile, 'password' => Hash::make('password123'), 'is_active' => true]);
            $u->assignRole('doctor');
            return Doctor::create(['user_id' => $u->id, 'is_active' => true]);
        };
        $this->doctor = $mkDoctor('09126666661');
        $this->doctor2 = $mkDoctor('09126666662');
        $this->customerUser = User::create(['full_name' => 'مشتری', 'mobile' => '09127777777', 'password' => Hash::make('password123'), 'is_active' => true]);
        $this->customerUser->assignRole('customer');
        $this->customer = Customer::create(['user_id' => $this->customerUser->id, 'customer_code' => 'CUS-2026-00001', 'first_name' => 'مشتری', 'last_name' => 'تست', 'preferred_doctor_id' => $this->doctor->id]);
        $this->pet = Pet::create(['customer_id' => $this->customer->id, 'name' => 'رکس']);
    }
    private function payload(array $over = []): array
    {
        return array_merge([
            'customer_id' => $this->customer->id, 'pet_id' => $this->pet->id, 'doctor_id' => $this->doctor->id,
            'appointment_date' => now()->addDay()->toDateString(), 'start_time' => '10:00', 'end_time' => '10:30', 'status' => 'confirmed',
        ], $over);
    }
    public function test_overlapping_doctor_booking_is_rejected_and_cancelled_frees_slot(): void
    {
        $svc = app(BookingService::class);
        $svc->book($this->payload());
        try {
            $svc->book($this->payload());
            $this->fail('تداخل پزشک باید رد شود.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('start_time', $e->errors());
        }
        // Adjacent slot is fine.
        $this->assertNotNull($svc->book($this->payload(['start_time' => '10:30', 'end_time' => '11:00'])));
        // Same pet with another doctor at same time is also a conflict.
        try {
            $svc->book($this->payload(['doctor_id' => $this->doctor2->id]));
            $this->fail('تداخل حیوان باید رد شود.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('start_time', $e->errors());
        }
        // Cancel everything, then the original slot is free again.
        Appointment::query()->update(['status' => 'cancelled']);
        $this->assertNotNull($svc->book($this->payload()));
    }
    public function test_customer_http_booking_is_pending_and_conflict_returns_error(): void
    {
        $date = now()->addDay()->toDateString();
        $this->actingAs($this->customerUser)->post('/customer/appointments', [
            'pet_id' => $this->pet->id, 'doctor_id' => $this->doctor->id,
            'appointment_date' => $date, 'start_time' => '12:00', 'reason' => 'چکاپ',
        ])->assertRedirect();
        $this->assertDatabaseHas('appointments', ['customer_id' => $this->customer->id, 'status' => 'pending', 'start_time' => '12:00']);
        $this->actingAs($this->customerUser)->post('/customer/appointments', [
            'pet_id' => $this->pet->id, 'doctor_id' => $this->doctor->id,
            'appointment_date' => $date, 'start_time' => '12:00',
        ])->assertSessionHasErrors('start_time');
        // Availability endpoint reports the busy range.
        $this->actingAs($this->customerUser)
            ->getJson('/customer/appointments/availability?doctor_id=' . $this->doctor->id . '&date=' . $date)
            ->assertOk()->assertJsonFragment(['start' => '12:00']);
    }
    public function test_past_date_booking_is_rejected_by_service(): void
    {
        $this->expectException(ValidationException::class);
        app(BookingService::class)->book($this->payload(['appointment_date' => now()->subDay()->toDateString()]));
    }
}
