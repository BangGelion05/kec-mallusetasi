<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'activity_logs';
    protected $primaryKey = 'id_activity_log';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_activity_log',
        'user_id',
        'user_name',
        'user_role',
        'module',
        'action',
        'description',
        'ip_address',
        'user_agent',
        'status',
    ];

    public function getIdAttribute(): ?string
    {
        return $this->attributes['id_activity_log'] ?? null;
    }

    public function setIdAttribute($value): void
    {
        $this->attributes['id_activity_log'] = $value;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    /**
     * Helper statis untuk mencatat aktivitas secara otomatis
     */
    public static function record(
        string $module,
        string $action,
        string $description,
        string $status = 'Sukses',
        ?User $user = null
    ): self {
        $currentUser = $user ?? auth()->user() ?? (request() ? request()->user() : null);

        $userName = 'Sistem / Anonim';
        $userRole = 'Sistem';
        $userId = null;

        if ($currentUser) {
            $userName = $currentUser->nama ?: ($currentUser->name ?: 'Pengguna');
            $userRole = ucfirst($currentUser->role ?? 'Masyarakat');
            $userId = $currentUser->id_user ?? $currentUser->id;
        }

        $ip = request()->ip() ?? '127.0.0.1';
        $agent = substr((string) request()->userAgent(), 0, 250);

        return self::create([
            'user_id' => $userId,
            'user_name' => $userName,
            'user_role' => $userRole,
            'module' => $module,
            'action' => $action,
            'description' => $description,
            'ip_address' => $ip,
            'user_agent' => $agent,
            'status' => $status,
        ]);
    }
}
