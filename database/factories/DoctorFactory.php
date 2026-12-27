<?php
namespace Database\Factories;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
class DoctorFactory extends Factory
{
    protected $model = Doctor::class;
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'specialty_fa' => 'دامپزشکی عمومی',
            'is_active' => true,
        ];
    }
}
