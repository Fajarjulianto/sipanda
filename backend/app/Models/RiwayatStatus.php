<?php

namespace App\Models;

use Database\Factories\RiwayatStatusFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $permintaan_id
 * @property int $user_id
 * @property string|null $status_dari
 * @property string $status_ke
 * @property string|null $catatan
 * @property Carbon $waktu
 */
#[Fillable(['permintaan_id', 'user_id', 'status_dari', 'status_ke', 'catatan', 'waktu'])]
class RiwayatStatus extends Model
{
    /** @use HasFactory<RiwayatStatusFactory> */
    use HasFactory;

    protected $table = 'riwayat_status';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'waktu' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Permintaan, $this>
     */
    public function permintaan(): BelongsTo
    {
        return $this->belongsTo(Permintaan::class);
    }

    /**
     * User yang melakukan perubahan status.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
