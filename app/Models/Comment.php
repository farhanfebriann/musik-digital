<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    protected $table = 'comments';

    protected $primaryKey = 'comment_id';

    protected $fillable = [
        'pendengar_id',
        'song_id',
        'content',
        'is_approved',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

    public function getIdAttribute(): ?int
    {
        return isset($this->attributes['comment_id']) ? (int) $this->attributes['comment_id'] : null;
    }

    public function getBodyAttribute(): ?string
    {
        return $this->attributes['content'] ?? null;
    }

    public function pendengar(): BelongsTo
    {
        return $this->belongsTo(Pendengar::class, 'pendengar_id', 'pendengar_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(Pendengar::class, 'pendengar_id', 'pendengar_id');
    }

    public function song(): BelongsTo
    {
        return $this->belongsTo(Song::class, 'song_id', 'song_id');
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('is_approved', true);
    }

    public function getAuthorNameAttribute(): string
    {
        return $this->pendengar ? $this->pendengar->displayName : 'Pendengar SVARA';
    }

    public function getAuthorUsernameAttribute(): ?string
    {
        return $this->pendengar ? $this->pendengar->username : null;
    }

    public function getAuthorAvatarUrlAttribute(): string
    {
        if ($this->pendengar) {
            return $this->pendengar->avatar_url;
        }
        return 'https://ui-avatars.com/api/?name=Pendengar&background=191925&color=22D3EE';
    }

    public function getAuthorRoleBadgeAttribute(): string
    {
        return 'Pendengar';
    }
}
