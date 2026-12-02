<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Berita extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'berita';
    protected $primaryKey = 'id_berita';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_berita',
        'admin_id',
        'judul',
        'slug',
        'kategori',
        'ringkasan',
        'isi',
        'gambar',
        'gambar_pendukung',
        'tanggal_kegiatan',
        'tanggal_terbit',
        'lokasi_kegiatan',
        'penyelenggara',
        'sumber',
        'sorotan',
        'rincian',
    ];

    public function getIdAttribute(): ?string
    {
        return $this->attributes['id_berita'] ?? null;
    }

    public function setIdAttribute($value): void
    {
        $this->attributes['id_berita'] = $value;
    }

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
            'tanggal_terbit' => 'date',
            'gambar_pendukung' => 'array',
            'sorotan' => 'array',
            'rincian' => 'array',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($berita) {
            if (empty($berita->slug)) {
                $berita->slug = Str::slug($berita->judul);
            }
        });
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
     * Scope berita terbaru berdasarkan tanggal terbit
     */
    public function scopeTerbaru(Builder $query): Builder
    {
        return $query->orderBy('tanggal_terbit', 'desc')->orderBy('created_at', 'desc');
    }

    /**
     * Scope filter berdasarkan kategori
     */
    public function scopeKategori(Builder $query, ?string $kategori): Builder
    {
        if (!empty($kategori)) {
            return $query->where('kategori', $kategori);
        }
        return $query;
    }

    /**
     * Accessor URL gambar dengan fallback placeholder yang elegan
     */
    public function getGambarUrlAttribute(): string
    {
        if (!empty($this->gambar)) {
            if (Str::startsWith($this->gambar, ['http://', 'https://'])) {
                return $this->gambar;
            }
            return asset('storage/' . $this->gambar);
        }

        return 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=800&q=80';
    }

    /**
     * Mengembalikan daftar gambar pendukung yang sudah diformat dengan URL dan caption.
     */
    public function getGambarPendukungListAttribute(): array
    {
        $raw = $this->gambar_pendukung ?? [];
        if (!is_array($raw)) {
            return [];
        }

        $list = [];
        foreach ($raw as $item) {
            if (empty($item)) continue;

            if (is_string($item)) {
                $path = $item;
                $caption = '';
            } else {
                $path = $item['path'] ?? $item['url'] ?? '';
                $caption = $item['caption'] ?? $item['keterangan'] ?? '';
            }

            if (empty($path)) continue;

            if (Str::startsWith($path, ['http://', 'https://'])) {
                $url = $path;
            } else {
                $url = asset('storage/' . $path);
            }

            $list[] = [
                'path' => $path,
                'url' => $url,
                'caption' => $caption,
            ];
        }

        return $list;
    }

    public function getHasSupportingImagesAttribute(): bool
    {
        return count($this->gambar_pendukung_list) > 0;
    }

    public function getTotalFotoAttribute(): int
    {
        $count = !empty($this->gambar) ? 1 : 0;
        return $count + count($this->gambar_pendukung_list);
    }
}
