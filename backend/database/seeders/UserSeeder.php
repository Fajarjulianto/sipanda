<?php

namespace Database\Seeders;

use App\Enums\PeranUser;
use App\Models\PerangkatDaerah;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed akun pengguna wajib SIPANDA.
     */
    public function run(): void
    {
        $diskominfo = PerangkatDaerah::query()->where('kode', 'DISKOMINFO')->firstOrFail();
        $dinasContohA = PerangkatDaerah::query()->where('kode', 'DINAS-A')->firstOrFail();
        $kecamatanContohB = PerangkatDaerah::query()->where('kode', 'KEC-B')->firstOrFail();

        $users = [
            [
                'nama' => 'Admin',
                'username' => 'admin',
                'email' => 'admin@sipanda.test',
                'password' => 'Admin#2026',
                'peran' => PeranUser::Admin,
                'perangkat_daerah_id' => $diskominfo->id,
            ],
            [
                'nama' => 'Developer 1',
                'username' => 'dev1',
                'email' => 'dev1@sipanda.test',
                'password' => 'Dev#2026',
                'peran' => PeranUser::Developer,
                'perangkat_daerah_id' => $diskominfo->id,
            ],
            [
                'nama' => 'Developer 2',
                'username' => 'dev2',
                'email' => 'dev2@sipanda.test',
                'password' => 'Dev#2026',
                'peran' => PeranUser::Developer,
                'perangkat_daerah_id' => $diskominfo->id,
            ],
            [
                'nama' => 'Operator Dinas',
                'username' => 'operator.dinas',
                'email' => 'operator.dinas@sipanda.test',
                'password' => 'Operator#2026',
                'peran' => PeranUser::Operator,
                'perangkat_daerah_id' => $dinasContohA->id,
            ],
            [
                'nama' => 'Operator Kecamatan',
                'username' => 'operator.kecamatan',
                'email' => 'operator.kecamatan@sipanda.test',
                'password' => 'Operator#2026',
                'peran' => PeranUser::Operator,
                'perangkat_daerah_id' => $kecamatanContohB->id,
            ],
        ];

        foreach ($users as $data) {
            User::query()->updateOrCreate(
                ['username' => $data['username']],
                [
                    ...$data,
                    'email_verified_at' => now(),
                    'password' => Hash::make($data['password']),
                ],
            );
        }
    }
}
