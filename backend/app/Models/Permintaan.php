<?php

namespace App\Models;

use App\Enums\JenisPermintaan;
use App\Enums\PrioritasPermintaan;
use App\Enums\StatusPermintaan;
use App\Policies\PermintaanPolicy;
use Database\Factories\PermintaanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $nomor
 * @property int $perangkat_daerah_id
 * @property int $pemohon_id
 * @property int|null $developer_id
 * @property string $judul
 * @property JenisPermintaan $jenis
 * @property string $deskripsi
 * @property Carbon|null $target_tanggal
 * @property PrioritasPermintaan|null $prioritas
 * @property StatusPermintaan $status
 * @property Carbon|null $deleted_at
 */
#[Fillable([
    'nomor',
    'perangkat_daerah_id',
    'pemohon_id',
    'developer_id',
    'judul',
    'jenis',
    'deskripsi',
    'target_tanggal',
    'prioritas',
    'status',
])]
#[UsePolicy(PermintaanPolicy::class)]
class Permintaan extends Model
{
    /** @use HasFactory<PermintaanFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'permintaan';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jenis' => JenisPermintaan::class,
            'prioritas' => PrioritasPermintaan::class,
            'status' => StatusPermintaan::class,
            'target_tanggal' => 'date',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<PerangkatDaerah, $this>
     */
    public function perangkatDaerah(): BelongsTo
    {
        return $this->belongsTo(PerangkatDaerah::class);
    }

    /**
     * User operator yang mengajukan permintaan.
     *
     * @return BelongsTo<User, $this>
     */
    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemohon_id');
    }

    /**
     * User developer yang menangani permintaan.
     *
     * @return BelongsTo<User, $this>
     */
    public function developer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'developer_id');
    }

    /**
     * @return HasMany<RiwayatStatus, $this>
     */
    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatus::class);
    }

    /**
     * @return HasMany<Lampiran, $this>
     */
    public function lampiran(): HasMany
    {
        return $this->hasMany(Lampiran::class);
    }
}
