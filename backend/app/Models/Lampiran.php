<?php

namespace App\Models;

use Database\Factories\LampiranFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $permintaan_id
 * @property string $nama_file
 * @property string $path
 * @property int $ukuran
 * @property string $tipe
 */
#[Fillable(['permintaan_id', 'nama_file', 'path', 'ukuran', 'tipe'])]
class Lampiran extends Model
{
    /** @use HasFactory<LampiranFactory> */
    use HasFactory;

    protected $table = 'lampiran';

    /**
     * @return BelongsTo<Permintaan, $this>
     */
    public function permintaan(): BelongsTo
    {
        return $this->belongsTo(Permintaan::class);
    }
}
