<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'avatar',
        'umkm_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function umkm()
    {
        return $this->hasOne(Umkm::class, 'user_id');
    }

    public function assignedUmkm()
    {
        return $this->belongsTo(Umkm::class, 'umkm_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'user_id');
    }

    public function communityPosts()
    {
        return $this->hasMany(CommunityPost::class, 'user_id');
    }

    public function stockHistories()
    {
        return $this->hasMany(StockHistory::class, 'user_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isKasir(): bool
    {
        return $this->role === 'kasir';
    }

    public function isPemilikUmkm(): bool
    {
        return $this->role === 'pemilik_umkm';
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'admin' => 'Administrator',
            'kasir' => 'Kasir',
            'pemilik_umkm' => 'Pemilik UMKM',
            default => 'Pengguna',
        };
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && file_exists(public_path('storage/' . $this->avatar))) {
            return asset('storage/' . $this->avatar);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=059669&color=ffffff&bold=true';
    }
}
