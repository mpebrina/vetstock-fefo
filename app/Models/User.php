<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Riwayat mutasi stok yang dicatat oleh user ini.
     *
     * @return HasMany<StokMutasi, $this>
     */
    public function stokMutasi(): HasMany
    {
        return $this->hasMany(StokMutasi::class, 'user_id');
    }

    /**
     * Daftar catatan notifikasi kedaluwarsa yang sudah dibaca user ini.
     *
     * @return HasMany<NotificationRead, $this>
     */
    public function notificationReads(): HasMany
    {
        return $this->hasMany(NotificationRead::class, 'user_id');
    }

    /**
     * Cek apakah user memiliki role manager.
     */
    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    /**
     * Cek apakah user memiliki role staff_admin.
     */
    public function isStaffAdmin(): bool
    {
        return $this->role === 'staff_admin';
    }
}
