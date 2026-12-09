<?php

namespace Database\Seeders;

use App\Enums\JenisPermintaan;
use App\Enums\PrioritasPermintaan;
use App\Enums\StatusPermintaan;
use App\Models\PerangkatDaerah;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Database\Seeder;

class PermintaanSeeder extends Seeder
{
    /**
     * Seed data permintaan fiktif beserta riwayat status dan lampiran.
     */
    public function run(): void
    {
        $operatorDinas = User::query()->where('username', 'operator.dinas')->firstOrFail();
        $operatorKecamatan = User::query()->where('username', 'operator.kecamatan')->firstOrFail();
        $dev1 = User::query()->where('username', 'dev1')->firstOrFail();
        $admin = User::query()->where('username', 'admin')->firstOrFail();

        $dinasContohA = PerangkatDaerah::query()->where('kode', 'DINAS-A')->firstOrFail();
        $kecamatanContohB = PerangkatDaerah::query()->where('kode', 'KEC-B')->firstOrFail();

        $data = [
            [
                'nomor' => 'PM-2026-0001',
                'perangkat_daerah_id' => $dinasContohA->id,
                'pemohon_id' => $operatorDinas->id,
                'developer_id' => null,
                'judul' => 'Aplikasi Pencatatan Surat Masuk',
                'jenis' => JenisPermintaan::AplikasiBaru,
                'deskripsi' => 'Membutuhkan aplikasi untuk mencatat surat masuk dan keluar secara digital.',
                'target_tanggal' => now()->addMonths(2)->toDateString(),
                'prioritas' => PrioritasPermintaan::Sedang,
                'status' => StatusPermintaan::Diajukan,
                'riwayat' => [
                    ['user_id' => $operatorDinas->id, 'dari' => null, 'ke' => 'diajukan', 'catatan' => 'Pengajuan awal.'],
                ],
            ],
            [
                'nomor' => 'PM-2026-0002',
                'perangkat_daerah_id' => $kecamatanContohB->id,
                'pemohon_id' => $operatorKecamatan->id,
                'developer_id' => $dev1->id,
                'judul' => 'Perbaikan Halaman Laporan Bulanan',
                'jenis' => JenisPermintaan::PerbaikanBug,
                'deskripsi' => 'Halaman laporan bulanan gagal menampilkan data setelah filter tanggal.',
                'target_tanggal' => now()->addWeeks(2)->toDateString(),
                'prioritas' => PrioritasPermintaan::Tinggi,
                'status' => StatusPermintaan::Dikerjakan,
                'riwayat' => [
                    ['user_id' => $operatorKecamatan->id, 'dari' => null, 'ke' => 'diajukan', 'catatan' => 'Pengajuan awal.'],
                    ['user_id' => $admin->id, 'dari' => 'diajukan', 'ke' => 'diverifikasi', 'catatan' => 'Dokumen lengkap.'],
                    ['user_id' => $admin->id, 'dari' => 'diverifikasi', 'ke' => 'disetujui', 'catatan' => 'Disetujui untuk dikerjakan.'],
                    ['user_id' => $dev1->id, 'dari' => 'disetujui', 'ke' => 'dikerjakan', 'catatan' => 'Sedang dikerjakan.'],
                ],
            ],
        ];

        foreach ($data as $item) {
            $riwayat = $item['riwayat'];
            unset($item['riwayat']);

            $permintaan = Permintaan::query()->updateOrCreate(
                ['nomor' => $item['nomor']],
                $item,
            );

            $permintaan->riwayatStatus()->delete();

            foreach ($riwayat as $index => $baris) {
                $permintaan->riwayatStatus()->create([
                    'user_id' => $baris['user_id'],
                    'status_dari' => $baris['dari'],
                    'status_ke' => $baris['ke'],
                    'catatan' => $baris['catatan'],
                    'waktu' => now()->addDays($index),
                ]);
            }
        }
    }
}
