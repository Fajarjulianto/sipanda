<?php

namespace Database\Seeders;

use App\Enums\JenisPerangkatDaerah;
use App\Models\PerangkatDaerah;
use Illuminate\Database\Seeder;

class PerangkatDaerahSeeder extends Seeder
{
    /**
     * Seed perangkat daerah fiktif untuk SIPANDA.
     */
    public function run(): void
    {
        $perangkatDaerah = [
            [
                'kode' => 'DISKOMINFO',
                'nama' => 'Dinas Komunikasi dan Informatika',
                'jenis' => JenisPerangkatDaerah::Dinas,
            ],
            [
                'kode' => 'DINAS-A',
                'nama' => 'Dinas Contoh A',
                'jenis' => JenisPerangkatDaerah::Dinas,
            ],
            [
                'kode' => 'DINKES',
                'nama' => 'Dinas Kesehatan',
                'jenis' => JenisPerangkatDaerah::Dinas,
            ],
            [
                'kode' => 'DISDIK',
                'nama' => 'Dinas Pendidikan',
                'jenis' => JenisPerangkatDaerah::Dinas,
            ],
            [
                'kode' => 'KEC-B',
                'nama' => 'Kecamatan Contoh B',
                'jenis' => JenisPerangkatDaerah::Kecamatan,
            ],
        ];

        foreach ($perangkatDaerah as $data) {
            PerangkatDaerah::query()->updateOrCreate(
                ['kode' => $data['kode']],
                $data,
            );
        }
    }
}
