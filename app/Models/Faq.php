<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'faq';
    protected $primaryKey = 'id_faq';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_faq',
        'pertanyaan',
        'jawaban',
        'kategori',
        'urutan',
        'is_aktif',
    ];

    public function getIdAttribute(): ?string
    {
        return $this->attributes['id_faq'] ?? null;
    }

    public function setIdAttribute($value): void
    {
        $this->attributes['id_faq'] = $value;
    }

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'is_aktif' => 'boolean',
        ];
    }

    /**
     * Scope untuk mengambil pertanyaan FAQ yang aktif dan diurutkan.
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('is_aktif', true)->orderBy('urutan', 'asc');
    }
}

