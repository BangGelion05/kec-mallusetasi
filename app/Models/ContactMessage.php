<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'contact_messages';
    protected $primaryKey = 'id_contact_message';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_contact_message',
        'name',
        'email',
        'topic',
        'message',
        'is_read',
        'ip_address',
        'user_agent',
        'replied_at',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'replied_at' => 'datetime',
        ];
    }

    public function getIdAttribute(): ?string
    {
        return $this->attributes['id_contact_message'] ?? null;
    }
}

