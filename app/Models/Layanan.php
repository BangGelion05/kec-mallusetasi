<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Layanan extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'layanan';
    protected $primaryKey = 'id_layanan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_layanan',
        'nama_layanan',
        'slug',
        'deskripsi',
        'ikon',
        'kategori',
        'tautan',
        'urutan',
        'is_aktif',
    ];

    public function getIdAttribute(): ?string
    {
        return $this->attributes['id_layanan'] ?? null;
    }

    public function setIdAttribute($value): void
    {
        $this->attributes['id_layanan'] = $value;
    }

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'is_aktif' => 'boolean',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($layanan) {
            if (empty($layanan->slug)) {
                $layanan->slug = Str::slug($layanan->nama_layanan);
            }
        });
    }

    /**
     * Scope untuk mengambil layanan yang aktif dan diurutkan.
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('is_aktif', true)->orderBy('urutan', 'asc');
    }
}

