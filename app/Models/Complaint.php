<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Complaint extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'id_complaint';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_complaint',
        'user_id',
        'ticket_number',
        'sender_name',
        'phone',
        'village_id',
        'category',
        'location',
        'review_content',
        'evidence_photo',
        'status',
        'admin_notes',
    ];

    /**
     * Kategori pengaduan yang mewajibkan unggah bukti/lampiran foto/dokumen.
     */
    public const REQUIRED_ATTACHMENT_CATEGORIES = [
        'Infrastruktur & Fasilitas Umum',
        'Penerangan Jalan Umum',
        'Kebersihan & Lingkungan Hidup',
        'Ketertiban & Keamanan Umum',
    ];

    /**
     * Menentukan apakah kategori tertentu mewajibkan lampiran bukti.
     */
    public static function isAttachmentRequired(?string $category): bool
    {
        if (empty($category)) {
            return false;
        }

        return in_array($category, self::REQUIRED_ATTACHMENT_CATEGORIES, true);
    }

    public function isAttachmentRequiredForCategory(): bool
    {
        return self::isAttachmentRequired($this->category);
    }

    public function getIdAttribute(): ?string
    {
        return $this->attributes['id_complaint'] ?? null;
    }

    public function setIdAttribute($value): void
    {
        $this->attributes['id_complaint'] = $value;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class, 'village_id', 'id_village');
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'unread' => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-rose-50 text-rose-700 border-rose-200'],
            'read' => ['label' => 'Dalam Penanganan', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
            'followed_up' => ['label' => 'Selesai Ditindaklanjuti', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            default => ['label' => $this->status, 'class' => 'bg-gray-50 text-gray-700 border-gray-200'],
        };
    }

    public function getEvidencePhotoUrlAttribute(): ?string
    {
        if (empty($this->evidence_photo)) {
            return null;
        }
        if (Str::startsWith($this->evidence_photo, ['http://', 'https://'])) {
            return $this->evidence_photo;
        }
        return asset('storage/' . $this->evidence_photo);
    }
}
