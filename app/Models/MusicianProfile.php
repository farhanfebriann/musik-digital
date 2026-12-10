<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class MusicianProfile extends Model
{
    protected $table = 'musician_profiles';

    protected $primaryKey = 'musician_profile_id';

    protected $fillable = [
        'pengguna_id',
        'stage_name',
        'bio',
        'contact_number',
        'social_links',
        'avatar',
        'location',
    ];

    public function getIdAttribute(): ?int
    {
        return isset($this->attributes['musician_profile_id']) ? (int) $this->attributes['musician_profile_id'] : null;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengguna_id', 'pengguna_id');
    }

    public function songs(): HasMany
    {
        return $this->hasMany(Song::class, 'musician_profile_id', 'musician_profile_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(LicenseTransaction::class, 'musician_profile_id', 'musician_profile_id');
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            return Storage::url($this->avatar);
        }
        $name = urlencode($this->stage_name ?: ($this->user->name ?? 'User'));
        return "https://ui-avatars.com/api/?name={$name}&background=8B5CF6&color=fff&size=200";
    }
}
