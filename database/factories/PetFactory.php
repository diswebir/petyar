<?php
namespace Database\Factories;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;
class PetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'pet_type_id' => null,
            'name' => fake()->firstName(),
            'gender' => 'unknown',
            'is_archived' => false,
        ];
    }
}
