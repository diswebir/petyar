<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
class PetTypeFactory extends Factory
{
    public function definition(): array { return ['name_fa' => fake()->unique()->word() . ' ' . fake()->unique()->numberBetween(1, 999999), 'is_active' => true]; }
}
