<?php

namespace Database\Factories;

use App\Enums\JenisPermintaan;
use App\Enums\StatusPermintaan;
use App\Models\PerangkatDaerah;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Permintaan>
 */
class PermintaanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nomor' => 'PM-'.now()->format('Ymd').'-'.fake()->unique()->numerify('####'),
            'perangkat_daerah_id' => PerangkatDaerah::factory(),
            'pemohon_id' => User::factory()->operator(),
            'developer_id' => null,
            'judul' => fake()->sentence(4),
            'jenis' => fake()->randomElement(JenisPermintaan::cases()),
            'deskripsi' => fake()->paragraph(),
            'target_tanggal' => fake()->dateTimeBetween('now', '+3 months')->format('Y-m-d'),
            'prioritas' => null,
            'status' => StatusPermintaan::Diajukan,
        ];
    }
}
