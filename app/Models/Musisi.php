<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class Musisi extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'musisi';

    protected $primaryKey = 'musisi_id';

    protected $fillable = [
        'name',
        'stage_name',
        'username',
        'email',
        'password',
        'bio',
        'contact_number',
        'social_links',
        'location',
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
        return isset($this->attributes['musisi_id']) ? (int) $this->attributes['musisi_id'] : null;
    }

    public function getRoleAttribute(): string
    {
        return 'musisi';
    }

    public function isAdmin(): bool
    {
        return false;
    }

    public function isMusician(): bool
    {
        return true;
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
        return $this->stage_name ?: ($this->name ?: ($this->username ?: 'Musisi SVARA'));
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            return Storage::url($this->avatar);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->displayName) . '&background=8B5CF6&color=fff&size=200';
    }

    public function songs(): HasMany
    {
        return $this->hasMany(Song::class, 'musisi_id', 'musisi_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(LicenseTransaction::class, 'musisi_id', 'musisi_id');
    }
}
