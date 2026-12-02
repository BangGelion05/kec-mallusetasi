<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ProfilKecamatan extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'profil_kecamatan';
    protected $primaryKey = 'id_profil_kecamatan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_profil_kecamatan',
        'admin_id',
        'nama_camat',
        'nip_camat',
        'foto_camat',
        'sambutan_camat',
        'sejarah',
        'visi_misi',
        'misi',
        'total_penduduk',
        'total_kk',
        'jumlah_laki_laki',
        'jumlah_perempuan',
        'luas_wilayah',
        'jumlah_desa_kelurahan',
        'alamat',
        'kontak',
        'email',
        'jam_pelayanan',
    ];

    public function getIdAttribute(): ?string
    {
        return $this->attributes['id_profil_kecamatan'] ?? null;
    }

    public function setIdAttribute($value): void
    {
        $this->attributes['id_profil_kecamatan'] = $value;
    }

    protected function casts(): array
    {
        return [
            'misi' => 'array',
            'luas_wilayah' => 'decimal:2',
            'total_penduduk' => 'integer',
            'total_kk' => 'integer',
            'jumlah_laki_laki' => 'integer',
            'jumlah_perempuan' => 'integer',
            'jumlah_desa_kelurahan' => 'integer',
        ];
    }

    /**
     * Relasi ke entitas Admin (N ke 1)
     * FK: admin_id
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'id_admin');
    }

    /**
     * Menghitung estimasi kepadatan penduduk (Jiwa / km2)
     */
    public function getKepadatanPendudukAttribute(): int
    {
        if ($this->luas_wilayah > 0) {
            return (int) round($this->total_penduduk / $this->luas_wilayah);
        }
        return 0;
    }

    /**
     * Accessor Foto Camat dengan fallback
     */
    public function getFotoCamatUrlAttribute(): ?string
    {
        if (!empty($this->foto_camat)) {
            if (Str::startsWith($this->foto_camat, ['http://', 'https://'])) {
                return $this->foto_camat;
            }
            return asset('storage/' . $this->foto_camat);
        }

        return null;
    }
}
