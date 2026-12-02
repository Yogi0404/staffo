<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\SystemNotification;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class NotificationController extends Controller
{
    /**
     * Memastikan hanya Administrator yang dapat mengakses fitur.
     */
    private function authorizeAdministrator(): void
    {
        abort_unless(
            Auth::user()->role?->slug === 'administrator',
            403,
            'Kamu tidak memiliki izin untuk mengakses halaman ini.'
        );
    }

    /**
     * Menampilkan daftar notifikasi.
     */
    public function index(Request $request)
    {
        $this->authorizeAdministrator();

        $query = SystemNotification::with([
            'creator',
            'targetRole',
            'targetUser',
        ])->withCount('reads');

        // Pencarian berdasarkan judul
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('title', 'like', "%{$search}%");
        }

        // Filter berdasarkan jenis notifikasi
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $notifications = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalNotifications = SystemNotification::count();

        $activeNotifications = SystemNotification::where(function ($query) {
            $query->whereNull('expires_at')
                ->orWhere('expires_at', '>', now());
        })->count();

        $expiredNotifications = SystemNotification::where(
            'expires_at',
            '<=',
            now()
        )->count();

        return view('administrator.notifications.index', compact(
            'notifications',
            'totalNotifications',
            'activeNotifications',
            'expiredNotifications'
        ));
    }

    /**
     * Menampilkan form pembuatan notifikasi.
     */
    public function create()
    {
        $this->authorizeAdministrator();

        $roles = Role::orderBy('name')->get();

        $users = User::with('role')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('administrator.notifications.create', compact(
            'roles',
            'users'
        ));
    }

    /**
     * Menyimpan notifikasi baru.
     */
    public function store(Request $request)
    {
        $this->authorizeAdministrator();

        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:150',
            ],

            'message' => [
                'required',
                'string',
                'max:10000',
            ],

            'type' => [
                'required',
                Rule::in(['info', 'success', 'warning', 'danger']),
            ],

            'target_type' => [
                'required',
                Rule::in(['all', 'role', 'user']),
            ],

            'target_role_id' => [
                'nullable',
                'required_if:target_type,role',
                'prohibited_unless:target_type,role',
                'exists:roles,id',
            ],

            'target_user_id' => [
                'nullable',
                'required_if:target_type,user',
                'prohibited_unless:target_type,user',
                'exists:users,id',
            ],

            'expires_at' => [
                'nullable',
                'date',
                'after:now',
            ],
        ], [
            'title.required' => 'Judul notifikasi wajib diisi.',
            'title.max' => 'Judul maksimal 150 karakter.',
            'message.required' => 'Isi notifikasi wajib diisi.',
            'type.required' => 'Jenis notifikasi wajib dipilih.',
            'target_type.required' => 'Target penerima wajib dipilih.',
            'target_role_id.required_if' => 'Role penerima wajib dipilih.',
            'target_user_id.required_if' => 'Pengguna penerima wajib dipilih.',
            'expires_at.after' => 'Tanggal kedaluwarsa harus lebih dari waktu sekarang.',
        ]);

        // Pastikan target pengguna masih aktif
        if ($validated['target_type'] === 'user') {
            $targetUser = User::findOrFail($validated['target_user_id']);

            if (!$targetUser->is_active) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'target_user_id' => 'Pengguna yang dipilih sedang nonaktif.',
                    ]);
            }
        }

        SystemNotification::create([
            'title' => $validated['title'],
            'message' => $validated['message'],
            'type' => $validated['type'],
            'target_type' => $validated['target_type'],

            'target_role_id' => $validated['target_type'] === 'role'
                ? $validated['target_role_id']
                : null,

            'target_user_id' => $validated['target_type'] === 'user'
                ? $validated['target_user_id']
                : null,

            'created_by' => Auth::id(),
            'expires_at' => $validated['expires_at'] ?? null,
        ]);

        return redirect()
            ->route('administrator.notifications.index')
            ->with('success', 'Notifikasi berhasil dibuat.');
    }

    /**
     * Menghapus notifikasi.
     */
    public function destroy(SystemNotification $notification)
    {
        $this->authorizeAdministrator();

        $notification->delete();

        return redirect()
            ->route('administrator.notifications.index')
            ->with('success', 'Notifikasi berhasil dihapus.');
    }
}
