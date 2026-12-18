<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('stok_mutasi')]
#[Fillable([
    'obat_id',
    'stok_obat_id',
    'kode_referensi',
    'tipe',
    'jumlah',
    'nomor_batch',
    'tanggal_expired',
    'keterangan',
    'user_id',
    'tanggal',
])]
class StokMutasi extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah' => 'float',
            'tanggal_expired' => 'date',
            'tanggal' => 'date',
        ];
    }

    /**
     * Obat terkait mutasi ini.
     *
     * @return BelongsTo<Obat, $this>
     */
    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }

    /**
     * Batch stok terkait mutasi ini.
     *
     * @return BelongsTo<StokObat, $this>
     */
    public function stokObat(): BelongsTo
    {
        return $this->belongsTo(StokObat::class, 'stok_obat_id');
    }

    /**
     * User yang mencatat mutasi ini.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
