<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class LicenseTransaction extends Model
{
    protected $table = 'license_transactions';

    protected $primaryKey = 'license_id';

    protected $fillable = [
        'transaction_number',
        'musisi_id',
        'song_id',
        'admin_id',
        'agreement_type',
        'license_status',
        'agreed_at',
        'reviewed_at',
        'issued_at',
        'certificate_number',
        'certificate_pdf_path',
        'admin_notes',
    ];

    protected $casts = [
        'agreed_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'issued_at' => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (LicenseTransaction $tx) {
            if (empty($tx->transaction_number)) {
                do {
                    $number = 'TXN-' . date('Ymd') . '-' . strtoupper(Str::random(5));
                } while (static::where('transaction_number', $number)->exists());
                $tx->transaction_number = $number;
            }
            if (empty($tx->agreed_at)) {
                $tx->agreed_at = now();
            }
        });
    }

    public static function generateCertificateNumber(): string
    {
        do {
            $number = 'CERT-' . date('Ymd') . '-' . strtoupper(Str::random(5));
        } while (static::where('certificate_number', $number)->exists());

        return $number;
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

    public function song(): BelongsTo
    {
        return $this->belongsTo(Song::class, 'song_id', 'song_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(self::class, 'license_id', 'license_id');
    }

    // ── Accessors ────────────────────────────────────────────────────────

    public function getIdAttribute(): ?int
    {
        return isset($this->attributes['license_id']) ? (int) $this->attributes['license_id'] : null;
    }

    public function getStatusAttribute(): ?string
    {
        return $this->attributes['license_status'] ?? null;
    }

    public function getSubmissionTypeAttribute(): ?string
    {
        return $this->attributes['agreement_type'] ?? null;
    }

    public function getNotesAttribute(): ?string
    {
        return $this->attributes['admin_notes'] ?? null;
    }

    public function getDecisionAtAttribute()
    {
        return $this->reviewed_at;
    }

    public function getPdfPathAttribute(): ?string
    {
        return $this->attributes['certificate_pdf_path'] ?? null;
    }
}
