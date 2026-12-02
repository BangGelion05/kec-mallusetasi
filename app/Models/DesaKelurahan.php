<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class DesaKelurahan extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'desa_kelurahan';
    protected $primaryKey = 'id_desa_kelurahan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_desa_kelurahan',
        'nama',
        'status_administratif',
        'estimasi_penduduk',
        'jumlah_kk',
        'nama_pimpinan',
        'luas_wilayah',
        'urutan',
    ];

    public function getIdAttribute(): ?string
    {
        return $this->attributes['id_desa_kelurahan'] ?? null;
    }

    public function setIdAttribute($value): void
    {
        $this->attributes['id_desa_kelurahan'] = $value;
    }

    protected function casts(): array
    {
        return [
            'estimasi_penduduk' => 'integer',
            'jumlah_kk' => 'integer',
            'luas_wilayah' => 'decimal:2',
            'urutan' => 'integer',
        ];
    }

    /**
     * Scope untuk memfilter hanya kelurahan.
     */
    public function scopeKelurahan(Builder $query): Builder
    {
        return $query->where('status_administratif', 'Kelurahan');
    }

    /**
     * Scope untuk memfilter hanya desa.
     */
    public function scopeDesa(Builder $query): Builder
    {
        return $query->where('status_administratif', 'Desa');
    }

    /**
     * Format nama dengan status administratif (e.g. Kelurahan Mallawa).
     */
    public function getNamaLengkapAttribute(): string
    {
        return "{$this->status_administratif} {$this->nama}";
    }
}

