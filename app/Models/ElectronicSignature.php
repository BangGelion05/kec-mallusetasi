<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ElectronicSignature extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'id_signature';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_signature',
        'tte_id',
        'letter_request_id',
        'letter_number',
        'letter_title',
        'applicant_name',
        'applicant_nik',
        'signer_name',
        'signer_position',
        'signer_nip',
        'work_unit',
        'institution',
        'signed_at',
        'sha256_hash',
        'file_size',
        'pdf_path',
        'original_pdf_path',
        'verification_url',
        'status',
        'revoked_at',
        'revocation_reason',
        'certification_authority',
        'notes',
    ];

    public function getIdAttribute(): ?string
    {
        return $this->attributes['id_signature'] ?? null;
    }

    public function setIdAttribute($value): void
    {
        $this->attributes['id_signature'] = $value;
    }

    protected static function booted(): void
    {
        static::creating(function ($signature) {
            if (empty($signature->verification_url) && ! empty($signature->tte_id)) {
                $signature->verification_url = route('verify-tte', ['hash' => $signature->tte_id]);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'signed_at' => 'datetime',
            'revoked_at' => 'datetime',
            'file_size' => 'integer',
        ];
    }

    public function letterRequest(): BelongsTo
    {
        return $this->belongsTo(LetterRequest::class, 'letter_request_id', 'id_letter_request');
    }

    public function isValid(): bool
    {
        return $this->status === 'valid';
    }

    public function getFormattedSignedAtAttribute(): string
    {
        return $this->signed_at
            ? $this->signed_at->translatedFormat('l, d F Y, H:i:s') . ' WITA'
            : '-';
    }

    public function getFormattedFileSizeAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }

        return $bytes . ' B';
    }

    /**
     * Generate unique TTE ID string (e.g. TTE-MLS-20261120-A1B2)
     */
    public static function generateUniqueTteId(): string
    {
        $datePart = date('Ymd');
        do {
            $randomPart = strtoupper(Str::random(4));
            $tteId = "TTE-MLS-{$datePart}-{$randomPart}";
        } while (self::where('tte_id', $tteId)->exists());

        return $tteId;
    }

    /**
     * Uji integritas file secara riil dengan menghitung ulang hash SHA-256
     */
    public function verifyFileIntegrity(string $filePath): bool
    {
        if (! file_exists($filePath)) {
            return false;
        }

        $calculatedHash = hash_file('sha256', $filePath);

        return hash_equals(strtolower($this->sha256_hash), strtolower($calculatedHash));
    }
}
