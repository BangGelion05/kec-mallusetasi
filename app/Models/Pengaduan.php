<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengaduan extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'pengaduan';
    protected $primaryKey = 'id_pengaduan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_pengaduan',
        'masyarakat_id',
        'judul',
        'isi',
        'lokasi_kejadian',
        'tanggal_pengaduan',
        'status',
        'tanggapan',
        'lampiran',
    ];

    public function getIdAttribute(): ?string
    {
        return $this->attributes['id_pengaduan'] ?? null;
    }

    public function setIdAttribute($value): void
    {
        $this->attributes['id_pengaduan'] = $value;
    }

    protected function casts(): array
    {
        return [
            'tanggal_pengaduan' => 'date',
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
