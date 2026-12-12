<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $name = fake()->name();

        return [
            'name' => $name,
            'company' => fake()->company(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('08##########'),
            'payment_account_name' => $name,
            'payment_account_holder' => fake()->randomElement([
                'BCA',
                'BRI',
                'BNI',
                'Mandiri',
                'BSI',
            ]),
            'payment_account_number' => fake()->numerify('############'),
            // 'name' => fake()->name(),
            // 'name' => "Admin Zebua",
            // 'email' => fake()->unique()->safeEmail(),
            // 'email' => fake()->unique()->safeEmail(),
            // 'email_verified_at' => now(),
            'role' => "user",
            'password' => static::$password ??= Hash::make('admin@gmail.com'),
            // 'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
