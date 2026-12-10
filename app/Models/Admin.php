<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'admin';

    protected $primaryKey = 'admin_id';

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'avatar',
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

    public function getIdAttribute(): ?int
    {
        return isset($this->attributes['admin_id']) ? (int) $this->attributes['admin_id'] : null;
    }

    public function getRoleAttribute(): string
    {
        return 'admin';
    }

    public function isAdmin(): bool
    {
        return true;
    }

    public function isMusician(): bool
    {
        return false;
    }

    public function isPendengar(): bool
    {
        return false;
    }

    public function isPengunjung(): bool
    {
        return false;
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->name ?: ($this->username ?: 'Admin Kurator');
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            return Storage::url($this->avatar);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->displayName) . '&background=F59E0B&color=fff';
    }

    public function auditedTransactions(): HasMany
    {
        return $this->hasMany(LicenseTransaction::class, 'admin_id', 'admin_id');
    }
}
