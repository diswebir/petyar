<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class UserFactory extends Factory
{
    protected static ?string $password;
    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'mobile' => '0912' . str_pad((string) fake()->unique()->numberBetween(0, 9999999), 7, '0', STR_PAD_LEFT),
            'username' => 'u' . Str::random(8),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'is_active' => true,
            'must_change_password' => false,
            'remember_token' => Str::random(10),
        ];
    }
    public function inactive(): static { return $this->state(fn () => ['is_active' => false]); }
}
