<?php
namespace Tests\Feature;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Pet;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
class MedicalRecordTest extends TestCase
{
    use RefreshDatabase;
    public function test_doctor_visit_completes_appointment_and_record_is_append_only(): void
    {
        $this->seed(DatabaseSeeder::class);
        $du = User::create(['full_name' => 'دکتر', 'mobile' => '09128888881', 'password' => Hash::make('password123')]);
        $du->assignRole('doctor');
        $doctor = Doctor::create(['user_id' => $du->id, 'is_active' => true]);
        $cu = User::create(['full_name' => 'مشتری', 'mobile' => '09128888882', 'password' => Hash::make('password123')]);
        $cu->assignRole('customer');
        $customer = Customer::create(['user_id' => $cu->id, 'customer_code' => 'CUS-2026-00001', 'first_name' => 'مشتری', 'last_name' => 'تست']);
        $pet = Pet::create(['customer_id' => $customer->id, 'name' => 'رکس']);
        $appointment = Appointment::create([
            'customer_id' => $customer->id, 'pet_id' => $pet->id, 'doctor_id' => $doctor->id,
            'appointment_date' => now()->addDay()->toDateString(), 'start_time' => '09:00', 'end_time' => '09:30', 'status' => 'confirmed',
        ]);
        $this->actingAs($du)->post('/doctor/medical-records', [
            'appointment_id' => $appointment->id, 'pet_id' => $pet->id,
            'chief_complaint' => 'بی‌اشتهایی', 'diagnosis' => 'عفونت خفیف', 'treatment' => 'آنتی‌بیوتیک ۵ روز',
        ])->assertRedirect();
        $this->assertSame('completed', $appointment->fresh()->status);
        $record = MedicalRecord::firstOrFail();
        $this->assertSame('عفونت خفیف', $record->diagnosis);
        // No edit route is exposed for medical records (append-only in MVP).
        $this->actingAs($du)->get('/doctor/medical-records/' . $record->id . '/edit')->assertNotFound();
        // Owner customer can read the record through the pet history.
        $this->actingAs($cu)->get('/customer/pets/' . $pet->id)->assertOk()->assertSee('عفونت خفیف');
        // Another customer cannot.
        $ou = User::create(['full_name' => 'دیگری', 'mobile' => '09128888883', 'password' => Hash::make('password123')]);
        $ou->assignRole('customer');
        Customer::create(['user_id' => $ou->id, 'customer_code' => 'CUS-2026-00002', 'first_name' => 'دیگری', 'last_name' => 'تست']);
        $this->actingAs($ou)->get('/customer/pets/' . $pet->id)->assertNotFound();
    }
}
