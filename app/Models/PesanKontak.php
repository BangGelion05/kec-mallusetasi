<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesanKontak extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'pesan_kontak';
    protected $primaryKey = 'id_pesan_kontak';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_pesan_kontak',
        'nama',
        'email',
        'topik',
        'pesan',
        'status',
    ];

    public function getIdAttribute(): ?string
    {
        return $this->attributes['id_pesan_kontak'] ?? null;
    }

    public function setIdAttribute($value): void
    {
        $this->attributes['id_pesan_kontak'] = $value;
    }

    public function getIdPesanAttribute(): ?string
    {
        return $this->attributes['id_pesan_kontak'] ?? null;
    }

    public function setIdPesanAttribute($value): void
    {
        $this->attributes['id_pesan_kontak'] = $value;
    }
}
