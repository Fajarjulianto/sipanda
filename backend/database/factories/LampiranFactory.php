<?php

namespace Database\Factories;

use App\Models\Lampiran;
use App\Models\Permintaan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Lampiran>
 */
class LampiranFactory extends Factory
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
            'nama_file' => fake()->word().'.pdf',
            'path' => 'lampiran/'.Str::uuid().'.pdf',
            'ukuran' => fake()->numberBetween(50_000, 5_000_000),
            'tipe' => 'application/pdf',
        ];
    }
}
