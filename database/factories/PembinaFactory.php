<?php

namespace Database\Factories;

use App\Models\Pembina;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<Pembina>
 */
class PembinaFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'nip' => (string) fake()->unique()->numerify('1988#######'),
            'remember_token' => Str::random(10),
        ];
    }
}
