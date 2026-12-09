<?php

namespace App\Enums;

enum PrioritasPermintaan: string
{
    case Rendah = 'rendah';
    case Sedang = 'sedang';
    case Tinggi = 'tinggi';

    public function label(): string
    {
        return match ($this) {
            self::Rendah => 'Rendah',
            self::Sedang => 'Sedang',
            self::Tinggi => 'Tinggi',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Rendah => 'light',
            self::Sedang => 'warning',
            self::Tinggi => 'danger',
        };
    }
}
