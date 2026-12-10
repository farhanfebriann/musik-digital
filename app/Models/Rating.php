<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rating extends Model
{
    protected $table = 'ratings';

    protected $primaryKey = 'rating_id';

    protected $fillable = [
        'pendengar_id',
        'song_id',
        'score',
    ];

    public function getIdAttribute(): ?int
    {
        return isset($this->attributes['rating_id']) ? (int) $this->attributes['rating_id'] : null;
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

    public function getReviewerNameAttribute(): string
    {
        return $this->pendengar ? $this->pendengar->displayName : 'Pendengar SVARA';
    }

    public function getReviewerAvatarUrlAttribute(): string
    {
        if ($this->pendengar) {
            return $this->pendengar->avatar_url;
        }
        return 'https://ui-avatars.com/api/?name=Pendengar&background=191925&color=22D3EE';
    }
}
