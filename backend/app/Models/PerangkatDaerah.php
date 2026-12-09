<?php

namespace App\Models;

use App\Enums\JenisPerangkatDaerah;
use Database\Factories\PerangkatDaerahFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $kode
 * @property string $nama
 * @property JenisPerangkatDaerah $jenis
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['kode', 'nama', 'jenis'])]
class PerangkatDaerah extends Model
{
    /** @use HasFactory<PerangkatDaerahFactory> */
    use HasFactory;

    protected $table = 'perangkat_daerah';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jenis' => JenisPerangkatDaerah::class,
        ];
    }

    /**
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * @return HasMany<Permintaan, $this>
     */
    public function permintaan(): HasMany
    {
        return $this->hasMany(Permintaan::class);
    }
}
