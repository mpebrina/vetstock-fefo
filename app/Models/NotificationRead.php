<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('notification_reads')]
#[Fillable([
    'user_id',
    'stok_obat_id',
    'status_snapshot',
    'read_at',
])]
class NotificationRead extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    /**
     * User yang telah membaca notifikasi ini.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Batch stok obat terkait notifikasi ini.
     *
     * @return BelongsTo<StokObat, $this>
     */
    public function stokObat(): BelongsTo
    {
        return $this->belongsTo(StokObat::class, 'stok_obat_id');
    }
}
