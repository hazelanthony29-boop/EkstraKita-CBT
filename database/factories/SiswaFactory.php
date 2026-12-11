<?php

namespace Database\Factories;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<Siswa>
 */
class SiswaFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'nis' => (string) fake()->unique()->numerify('126#####'),
            'rombel' => 'PPLG X-1',
            'kelas' => 'X',
            'remember_token' => Str::random(10),
        ];
    }
}
