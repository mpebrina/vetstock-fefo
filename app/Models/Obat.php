<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('obat')]
#[Fillable([
    'kode_obat',
    'nama_obat',
    'kategori_id',
    'satuan_id',
    'deskripsi',
    'harga',
    'stok_minimum',
])]
class Obat extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'decimal:0',
            'stok_minimum' => 'float',
        ];
    }

    /**
     * Kategori obat.
     *
     * @return BelongsTo<KategoriObat, $this>
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriObat::class, 'kategori_id');
    }

    /**
     * Satuan obat.
     *
     * @return BelongsTo<SatuanObat, $this>
     */
    public function satuan(): BelongsTo
    {
        return $this->belongsTo(SatuanObat::class, 'satuan_id');
    }

    /**
     * Seluruh batch stok untuk obat ini.
     *
     * @return HasMany<StokObat, $this>
     */
    public function stokObat(): HasMany
    {
        return $this->hasMany(StokObat::class, 'obat_id');
    }

    /**
     * Batch stok layak pakai (jumlah > 0 dan belum kedaluwarsa) terurut sesuai FEFO.
     *
     * @return HasMany<StokObat, $this>
     */
    public function stokLayakPakai(): HasMany
    {
        return $this->hasMany(StokObat::class, 'obat_id')
            ->where('jumlah', '>', 0)
            ->whereDate('tanggal_expired', '>', now()->toDateString())
            ->orderBy('tanggal_expired', 'asc')
            ->orderBy('tanggal_masuk', 'asc')
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc');
    }

    /**
     * Seluruh riwayat mutasi stok untuk obat ini.
     *
     * @return HasMany<StokMutasi, $this>
     */
    public function stokMutasi(): HasMany
    {
        return $this->hasMany(StokMutasi::class, 'obat_id');
    }

    /**
     * Total jumlah stok layak pakai (belum kedaluwarsa).
     *
     * @return Attribute<float, never>
     */
    protected function totalStokLayak(): Attribute
    {
        return Attribute::get(function (): float {
            if ($this->relationLoaded('stokLayakPakai')) {
                return round((float) $this->stokLayakPakai->sum('jumlah'), 2);
            }

            return round((float) $this->stokLayakPakai()->sum('jumlah'), 2);
        });
    }

    /**
     * Total jumlah seluruh stok aktif (termasuk batch expired yang masih bersaldo).
     *
     * @return Attribute<float, never>
     */
    protected function totalStokAktif(): Attribute
    {
        return Attribute::get(function (): float {
            if ($this->relationLoaded('stokObat')) {
                return round((float) $this->stokObat->where('jumlah', '>', 0)->sum('jumlah'), 2);
            }

            return round((float) $this->stokObat()->where('jumlah', '>', 0)->sum('jumlah'), 2);
        });
    }
}
