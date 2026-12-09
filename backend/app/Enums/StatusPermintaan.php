<?php

namespace App\Enums;

enum StatusPermintaan: string
{
    case Diajukan = 'diajukan';
    case Diverifikasi = 'diverifikasi';
    case Ditolak = 'ditolak';
    case Disetujui = 'disetujui';
    case Dikerjakan = 'dikerjakan';
    case Selesai = 'selesai';

    public function label(): string
    {
        return match ($this) {
            self::Diajukan => 'Diajukan',
            self::Diverifikasi => 'Diverifikasi',
            self::Ditolak => 'Ditolak',
            self::Disetujui => 'Disetujui',
            self::Dikerjakan => 'Dikerjakan',
            self::Selesai => 'Selesai',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Diajukan => 'warning',
            self::Diverifikasi => 'info',
            self::Ditolak => 'danger',
            self::Disetujui => 'primary',
            self::Dikerjakan => 'secondary',
            self::Selesai => 'success',
        };
    }

    /**
     * Perpindahan status yang diizinkan oleh workflow.
     *
     * @return array<int, self>
     */
    public function transisiDiizinkan(): array
    {
        return match ($this) {
            self::Diajukan => [self::Diverifikasi, self::Ditolak],
            self::Diverifikasi => [self::Disetujui],
            self::Disetujui => [self::Dikerjakan],
            self::Dikerjakan => [self::Selesai],
            self::Ditolak, self::Selesai => [],
        };
    }

    public function bisaBerpindahKe(self $tujuan): bool
    {
        return in_array($tujuan, $this->transisiDiizinkan(), true);
    }
}
