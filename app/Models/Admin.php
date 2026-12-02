<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Admin extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'admin';
    protected $primaryKey = 'id_admin';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_admin',
        'user_id',
        'foto',
    ];

    public function getIdAttribute(): ?string
    {
        return $this->attributes['id_admin'] ?? null;
    }

    public function setIdAttribute($value): void
    {
        $this->attributes['id_admin'] = $value;
    }

    /**
     * Relasi ke entitas User (1 ke 1)
     * FK: user_id
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    /**
     * Relasi ke entitas Berita (1 ke N)
     * FK: admin_id pada tabel berita
     */
    public function berita(): HasMany
    {
        return $this->hasMany(Berita::class, 'admin_id', 'id_admin');
    }

    /**
     * Relasi ke entitas Profil Kecamatan (1 ke N)
     * FK: admin_id pada tabel profil_kecamatan
     */
    public function profilKecamatan(): HasMany
    {
        return $this->hasMany(ProfilKecamatan::class, 'admin_id', 'id_admin');
    }
}
