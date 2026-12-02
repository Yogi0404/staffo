<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SystemNotification extends Model
{
    protected $fillable = [
        'title',
        'message',
        'type',
        'target_type',
        'target_role_id',
        'target_user_id',
        'created_by',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }

    // Role penerima notifikasi
    public function targetRole(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'target_role_id');
    }

    // Pengguna penerima khusus
    public function targetUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'target_user_id');
    }

    // Administrator pembuat notifikasi
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Catatan status baca
    public function reads(): HasMany
    {
        return $this->hasMany(NotificationRead::class);
    }

    // Daftar pengguna yang memiliki catatan baca
    public function readers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'notification_reads',
            'system_notification_id',
            'user_id'
        )->withPivot('read_at')
         ->withTimestamps();
    }

    // Memeriksa apakah notifikasi masih berlaku
    public function isActive(): bool
    {
        return $this->expires_at === null
            || $this->expires_at->isFuture();
    }
}
