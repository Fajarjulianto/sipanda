<?php

namespace Database\Factories;

use App\Models\Permintaan;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RiwayatStatus>
 */
class RiwayatStatusFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'permintaan_id' => Permintaan::factory(),
            'user_id' => User::factory(),
            'status_dari' => null,
            'status_ke' => 'diajukan',
            'catatan' => fake()->optional()->sentence(),
            'waktu' => now(),
        ];
    }
}
