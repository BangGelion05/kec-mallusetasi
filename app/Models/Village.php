<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Village extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'id_village';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_village',
        'code',
        'name',
        'type',
        'population_count',
        'head_name',
    ];

    public function getIdAttribute(): ?string
    {
        return $this->attributes['id_village'] ?? null;
    }

    public function setIdAttribute($value): void
    {
        $this->attributes['id_village'] = $value;
    }

    protected function casts(): array
    {
        return [
            'population_count' => 'integer',
        ];
    }

    public function letterRequests(): HasMany
    {
        return $this->hasMany(LetterRequest::class, 'village_id', 'id_village');
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class, 'village_id', 'id_village');
    }
}
