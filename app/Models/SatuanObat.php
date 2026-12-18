<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('satuan_obat')]
#[Fillable(['nama'])]
class SatuanObat extends Model
{
    /**
     * Daftar obat yang menggunakan satuan ini.
     *
     * @return HasMany<Obat, $this>
     */
    public function obat(): HasMany
    {
        return $this->hasMany(Obat::class, 'satuan_id');
    }
}
