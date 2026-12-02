<?php

namespace App\Http\Controllers;

use App\Models\SystemNotification;
use App\Models\NotificationRead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Mengambil notifikasi yang ditujukan kepada pengguna login.
     */
    private function visibleNotifications()
    {
        $user = Auth::user();

        return SystemNotification::query()
            ->where(function ($query) use ($user) {

                // Notifikasi untuk seluruh pengguna
                $query->where('target_type', 'all');

                // Notifikasi untuk role tertentu
                if ($user->role_id) {
                    $query->orWhere(function ($roleQuery) use ($user) {
                        $roleQuery->where('target_type', 'role')
                            ->where('target_role_id', $user->role_id);
                    });
                }

                // Notifikasi untuk pengguna tertentu
                $query->orWhere(function ($userQuery) use ($user) {
                    $userQuery->where('target_type', 'user')
                        ->where('target_user_id', $user->id);
                });

            })
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }

    /**
     * Menampilkan seluruh notifikasi yang diterima pengguna.
     */
    public function index()
    {
        $user = Auth::user();

        $notifications = $this->visibleNotifications()
            ->with([
                'creator',
                'reads' => function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                }
            ])
            ->latest()
            ->paginate(15);

        $unreadCount = $this->visibleNotifications()
            ->whereDoesntHave('reads', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->count();

        return view('notifications.index', compact(
            'notifications',
            'unreadCount'
        ));
    }

    /**
     * Menandai notifikasi sebagai sudah dibaca.
     */
    public function markAsRead(SystemNotification $notification)
    {
        $user = Auth::user();

        // Pastikan notifikasi memang ditujukan kepada pengguna ini.
        $isVisible = $this->visibleNotifications()
            ->where('id', $notification->id)
            ->exists();

        abort_unless(
            $isVisible,
            404,
            'Notifikasi tidak ditemukan.'
        );

        NotificationRead::firstOrCreate(
            [
                'system_notification_id' => $notification->id,
                'user_id' => $user->id,
            ],
            [
                'read_at' => now(),
            ]
        );

        return back()->with(
            'success',
            'Notifikasi berhasil ditandai sebagai sudah dibaca.'
        );
    }
}
