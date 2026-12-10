<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Song extends Model
{
    protected $table = 'songs';

    protected $primaryKey = 'song_id';

    protected $fillable = [
        'musisi_id',
        'title',
        'slug',
        'genre',
        'release_year',
        'description',
        'artist_name',
        'audio_path',
        'cover_path',
        'duration',
        'song_status',
        'license_type',
        'ownership_declaration',
        'terms_accepted',
        'copyright_info',
        'plays_count',
        'average_rating',
    ];

    protected $casts = [
        'ownership_declaration' => 'boolean',
        'terms_accepted' => 'boolean',
        'average_rating' => 'decimal:2',
        'release_year' => 'integer',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Song $song) {
            if (empty($song->slug)) {
                $base = Str::slug($song->title);
                if (empty($base)) {
                    $ascii = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $song->title);
                    $base = Str::slug($ascii ?: 'karya') ?: 'karya-' . Str::random(5);
                }
                $slug = $base;
                $i = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $song->slug = $slug;
            }
            if (empty($song->release_year)) {
                $song->release_year = (int) date('Y');
            }
        });
    }

    // ── Relationships ────────────────────────────────────────────────────

    public function musisi(): BelongsTo
    {
        return $this->belongsTo(Musisi::class, 'musisi_id', 'musisi_id');
    }

    public function musician(): BelongsTo
    {
        return $this->belongsTo(Musisi::class, 'musisi_id', 'musisi_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(LicenseTransaction::class, 'song_id', 'song_id');
    }

    public function latestTransaction(): HasOne
    {
        return $this->hasOne(LicenseTransaction::class, 'song_id', 'song_id')->latestOfMany('license_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(LicenseTransaction::class, 'song_id', 'song_id')
            ->whereNotNull('reviewed_at')
            ->latest('reviewed_at');
    }

    public function certificate(): HasOne
    {
        return $this->hasOne(LicenseTransaction::class, 'song_id', 'song_id')
            ->whereNotNull('certificate_number')
            ->latestOfMany('license_id');
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class, 'song_id', 'song_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'song_id', 'song_id')->where('is_approved', true)->latest();
    }

    public function allComments(): HasMany
    {
        return $this->hasMany(Comment::class, 'song_id', 'song_id')->latest();
    }

    // ── Scopes ───────────────────────────────────────────────────────────

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('song_status', 'published');
    }

    public function scopePendingReview(Builder $query): Builder
    {
        return $query->where('song_status', 'pending_review');
    }

    public function scopeUnderReview(Builder $query): Builder
    {
        return $query->where('song_status', 'under_review');
    }

    // ── Accessors ────────────────────────────────────────────────────────

    public function getIdAttribute(): ?int
    {
        return isset($this->attributes['song_id']) ? (int) $this->attributes['song_id'] : null;
    }

    public function getStatusAttribute(): ?string
    {
        return $this->attributes['song_status'] ?? null;
    }

    public function getPlayCountAttribute(): int
    {
        return (int) ($this->attributes['plays_count'] ?? 0);
    }

    public function getMusicianIdAttribute(): ?int
    {
        return isset($this->attributes['musisi_id']) ? (int) $this->attributes['musisi_id'] : null;
    }

    public function getCoverUrlAttribute(): string
    {
        if ($this->cover_path && Storage::disk('public')->exists($this->cover_path)) {
            return Storage::url($this->cover_path);
        }
        return asset('images/default-cover.svg');
    }

    public function getAudioUrlAttribute(): ?string
    {
        if ($this->audio_path) {
            return route('audio.stream', $this->song_id);
        }
        return null;
    }

    // ── Helpers ──────────────────────────────────────────────────────────

    public function isPublished(): bool
    {
        return $this->song_status === 'published';
    }

    public function isPending(): bool
    {
        return in_array($this->song_status, ['pending_review', 'under_review']);
    }

    public function isRejected(): bool
    {
        return $this->song_status === 'rejected';
    }

    public function needsRevision(): bool
    {
        return $this->song_status === 'revision_required';
    }
}
