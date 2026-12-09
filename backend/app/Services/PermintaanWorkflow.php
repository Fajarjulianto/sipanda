<?php

namespace App\Services;

use App\Enums\PrioritasPermintaan;
use App\Enums\StatusPermintaan;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PermintaanWorkflow
{
    public function nomorBerikutnya(): string
    {
        $prefix = 'REQ-'.now()->format('Y').'-';

        $terakhir = Permintaan::withTrashed()
            ->where('nomor', 'like', $prefix.'%')
            ->lockForUpdate()
            ->orderByDesc('nomor')
            ->value('nomor');

        $urutan = $terakhir === null ? 1 : ((int) substr($terakhir, -4)) + 1;

        return $prefix.str_pad((string) $urutan, 4, '0', STR_PAD_LEFT);
    }

    public function diajukan(Permintaan $permintaan, User $user): void
    {
        DB::transaction(function () use ($permintaan, $user): void {
            $this->catat($permintaan, $user, null, StatusPermintaan::Diajukan);
        });
    }

    public function verifikasi(Permintaan $permintaan, User $user): void
    {
        $this->ubahStatus($permintaan, $user, StatusPermintaan::Diverifikasi);
    }

    public function tolak(Permintaan $permintaan, User $user, string $alasan): void
    {
        $this->ubahStatus($permintaan, $user, StatusPermintaan::Ditolak, $alasan);
    }

    public function setujui(Permintaan $permintaan, User $user, PrioritasPermintaan $prioritas, User $developer): void
    {
        DB::transaction(function () use ($permintaan, $user, $prioritas, $developer): void {
            $permintaan->update([
                'status' => StatusPermintaan::Disetujui,
                'prioritas' => $prioritas,
                'developer_id' => $developer->id,
            ]);

            $this->catat($permintaan, $user, StatusPermintaan::Diverifikasi, StatusPermintaan::Disetujui);
        });
    }

    public function kerjakan(Permintaan $permintaan, User $user): void
    {
        $this->ubahStatus($permintaan, $user, StatusPermintaan::Dikerjakan);
    }

    public function selesai(Permintaan $permintaan, User $user, string $catatan): void
    {
        $this->ubahStatus($permintaan, $user, StatusPermintaan::Selesai, $catatan);
    }

    public function catatProgres(Permintaan $permintaan, User $user, string $catatan): void
    {
        DB::transaction(function () use ($permintaan, $user, $catatan): void {
            $this->catat($permintaan, $user, $permintaan->status, $permintaan->status, $catatan);
        });
    }

    private function ubahStatus(Permintaan $permintaan, User $user, StatusPermintaan $tujuan, ?string $catatan = null): void
    {
        DB::transaction(function () use ($permintaan, $user, $tujuan, $catatan): void {
            $dari = $permintaan->status;

            $permintaan->update(['status' => $tujuan]);

            $this->catat($permintaan, $user, $dari, $tujuan, $catatan);
        });
    }

    private function catat(
        Permintaan $permintaan,
        User $user,
        ?StatusPermintaan $dari,
        StatusPermintaan $ke,
        ?string $catatan = null,
    ): void {
        $permintaan->riwayatStatus()->create([
            'user_id' => $user->id,
            'status_dari' => $dari?->value,
            'status_ke' => $ke->value,
            'catatan' => $catatan,
            'waktu' => now(),
        ]);
    }
}
