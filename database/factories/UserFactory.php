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
        $email = fake()->unique()->safeEmail();

        return [
            'nama' => fake()->name(),
            'alamat_email' => $email,
            'email' => $email,
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'masyarakat',
            'no_wa' => fake()->phoneNumber(),
            'alamat' => fake()->address(),
            'tempat_lahir' => fake()->city(),
            'tanggal_lahir' => fake()->date('Y-m-d', '-20 years'),
            'agama' => fake()->randomElement(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha']),
            'pekerjaan' => fake()->jobTitle(),
            'desa_kelurahan' => fake()->randomElement(['Palanro', 'Mallawa', 'Bojo Baru', 'Cilellang', 'Nepo', 'Bojo', 'Kupa', 'Manuba']),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * State untuk admin
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
        ]);
    }
}
