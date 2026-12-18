<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('stok_obat')]
#[Fillable([
    'obat_id',
    'nomor_batch',
    'jumlah',
    'tanggal_masuk',
    'tanggal_expired',
])]
class StokObat extends Model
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
            'tanggal_masuk' => 'date',
            'tanggal_expired' => 'date',
        ];
    }

    /**
     * Obat pemilik batch stok ini.
     *
     * @return BelongsTo<Obat, $this>
     */
    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }

    /**
     * Riwayat mutasi yang terkait dengan batch stok ini.
     *
     * @return HasMany<StokMutasi, $this>
     */
    public function stokMutasi(): HasMany
    {
        return $this->hasMany(StokMutasi::class, 'stok_obat_id');
    }

    /**
     * Catatan pembacaan notifikasi untuk batch stok ini.
     *
     * @return HasMany<NotificationRead, $this>
     */
    public function notificationReads(): HasMany
    {
        return $this->hasMany(NotificationRead::class, 'stok_obat_id');
    }

    /**
     * Scope untuk batch yang masih bersaldo (jumlah > 0).
     *
     * @param  Builder<StokObat>  $query
     */
    public function scopeAktif(Builder $query): void
    {
        $query->where('jumlah', '>', 0);
    }

    /**
     * Scope untuk batch layak pakai (jumlah > 0 dan tanggal_expired > hari ini).
     *
     * @param  Builder<StokObat>  $query
     */
    public function scopeLayakPakai(Builder $query): void
    {
        $query->where('jumlah', '>', 0)
            ->where('tanggal_expired', '>', now()->toDateString());
    }

    /**
     * Scope urutan prioritas algoritma FEFO (tanggal_expired ASC, tanggal_masuk ASC, id ASC).
     *
     * @param  Builder<StokObat>  $query
     */
    public function scopeUrutanFefo(Builder $query): void
    {
        $query->orderBy('tanggal_expired', 'asc')
            ->orderBy('tanggal_masuk', 'asc')
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc');
    }

    /**
     * Sisa hari menuju tanggal kedaluwarsa (tanggal_expired - hari ini).
     *
     * @return Attribute<int, never>
     */
    protected function sisaHari(): Attribute
    {
        return Attribute::get(fn (): int => (int) now()->startOfDay()->diffInDays(
            $this->tanggal_expired->copy()->startOfDay(),
            false
        ));
    }

    /**
     * Klasifikasi kedaluwarsa 3 tingkat: expired (<= 0), warning (1..30), aman (> 30).
     *
     * @return Attribute<string, never>
     */
    protected function statusKedaluwarsa(): Attribute
    {
        return Attribute::get(function (): string {
            $sisaHari = $this->sisa_hari;

            if ($sisaHari <= 0) {
                return 'expired';
            }

            if ($sisaHari <= 30) {
                return 'warning';
            }

            return 'aman';
        });
    }
}
