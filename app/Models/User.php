<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pendengar';

    protected $primaryKey = 'pengguna_id';

    protected $fillable = [
        'name',
        'username',
        'stage_name',
        'email',
        'password',
        'role',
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
        return isset($this->attributes['pengguna_id']) ? (int) $this->attributes['pengguna_id'] : null;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMusician(): bool
    {
        return in_array($this->role, ['musisi', 'musician'], true);
    }

    public function isPengunjung(): bool
    {
        return $this->role === 'pengunjung';
    }

    public function getDisplayNameAttribute(): string
    {
        if ($this->isMusician()) {
            $stageName = $this->stage_name ?: $this->musicianProfile?->stage_name;
            if (!empty($stageName)) {
                return $stageName;
            }
        }
        return $this->name ?: ($this->username ?: 'Pengguna Svara');
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            return Storage::url($this->avatar);
        }

        if ($this->musicianProfile && $this->musicianProfile->avatar && Storage::disk('public')->exists($this->musicianProfile->avatar)) {
            return Storage::url($this->musicianProfile->avatar);
        }

        $bg = $this->isMusician() ? '8B5CF6' : ($this->isAdmin() ? 'F59E0B' : '22D3EE');
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->displayName) . '&background=' . $bg . '&color=fff';
    }

    public function musicianProfile(): HasOne
    {
        return $this->hasOne(MusicianProfile::class, 'pengguna_id', 'pengguna_id');
    }

    public function songs(): HasManyThrough
    {
        return $this->hasManyThrough(
            Song::class,
            MusicianProfile::class,
            'pengguna_id',
            'musician_profile_id',
            'pengguna_id',
            'musician_profile_id'
        );
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class, 'pengguna_id', 'pengguna_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'pengguna_id', 'pengguna_id');
    }

    public function transactions(): HasManyThrough
    {
        return $this->hasManyThrough(
            LicenseTransaction::class,
            MusicianProfile::class,
            'pengguna_id',
            'musician_profile_id',
            'pengguna_id',
            'musician_profile_id'
        );
    }

    public function auditedTransactions(): HasMany
    {
        return $this->hasMany(LicenseTransaction::class, 'pengguna_id', 'pengguna_id');
    }
}
