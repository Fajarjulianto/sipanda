<?php

namespace Database\Seeders;

use App\Models\Permintaan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LampiranSeeder extends Seeder
{
    /**
     * Seed lampiran fiktif untuk permintaan yang ada.
     */
    public function run(): void
    {
        Permintaan::query()->each(function (Permintaan $permintaan): void {
            if ($permintaan->lampiran()->exists()) {
                return;
            }

            $namaFile = 'dokumen-pendukung-'.$permintaan->nomor.'.pdf';

            $permintaan->lampiran()->create([
                'nama_file' => $namaFile,
                'path' => 'lampiran/'.Str::uuid().'.pdf',
                'ukuran' => 102_400,
                'tipe' => 'application/pdf',
            ]);
        });
    }
}
