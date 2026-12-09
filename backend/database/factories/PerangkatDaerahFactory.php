<?php

namespace Database\Factories;

use App\Enums\JenisPerangkatDaerah;
use App\Models\PerangkatDaerah;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PerangkatDaerah>
 */
class PerangkatDaerahFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode' => 'PD-'.fake()->unique()->numerify('####'),
            'nama' => 'Dinas '.fake()->unique()->company(),
            'jenis' => JenisPerangkatDaerah::Dinas,
        ];
    }
}
