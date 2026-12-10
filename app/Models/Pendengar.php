<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class Pendengar extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pendengar';

    protected $primaryKey = 'pendengar_id';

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
        return isset($this->attributes['pendengar_id']) ? (int) $this->attributes['pendengar_id'] : null;
    }

    public function getRoleAttribute(): string
    {
        return 'pendengar';
    }

    public function isAdmin(): bool
    {
        return false;
    }

    public function isMusician(): bool
    {
        return false;
    }

    public function isPendengar(): bool
    {
        return true;
    }

    public function isPengunjung(): bool
    {
        return true;
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->name ?: ($this->username ?: 'Pendengar SVARA');
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            return Storage::url($this->avatar);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->displayName) . '&background=22D3EE&color=fff';
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class, 'pendengar_id', 'pendengar_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'pendengar_id', 'pendengar_id');
    }
}
