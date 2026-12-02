<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Surat extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'surat';
    protected $primaryKey = 'id_surat';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_surat',
        'masyarakat_id',
        'jenis_surat',
        'keperluan',
        'tanggal_pengajuan',
        'status',
        'file_hasil',
    ];

    public function getIdAttribute(): ?string
    {
        return $this->attributes['id_surat'] ?? null;
    }

    public function setIdAttribute($value): void
    {
        $this->attributes['id_surat'] = $value;
    }

    protected function casts(): array
    {
        return [
            'tanggal_pengajuan' => 'date',
        ];
    }

    /**
     * Relasi ke entitas Masyarakat (N ke 1)
     * FK: masyarakat_id
     */
    public function masyarakat(): BelongsTo
    {
        return $this->belongsTo(Masyarakat::class, 'masyarakat_id', 'id_masyarakat');
    }
}
