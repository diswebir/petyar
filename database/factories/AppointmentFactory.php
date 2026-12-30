<?php
namespace Database\Factories;
use App\Models\Customer;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;
class AppointmentFactory extends Factory
{
    public function definition(): array
    {
        $start = now()->addDay()->setTime(10, 0);
        return [
            'customer_id' => Customer::factory(),
            'pet_id' => null,
            'doctor_id' => Doctor::factory(),
            'appointment_date' => $start->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '10:30:00',
            'status' => 'pending',
        ];
    }
}
