<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationRead extends Model
{
    protected $fillable = [
        'system_notification_id',
        'user_id',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    // Relasi ke notifikasi
    public function systemNotification(): BelongsTo
    {
        return $this->belongsTo(SystemNotification::class);
    }

    // Relasi ke pengguna
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Memeriksa status baca
    public function isRead(): bool
    {
        return $this->read_at !== null;
    }
}
