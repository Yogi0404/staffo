<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    /**
     * Memastikan hanya Administrator yang dapat mengelola pengguna.
     */
    private function authorizeAdministrator(): void
    {
        abort_unless(
            Auth::user()->role?->slug === 'administrator',
            403,
            'Anda tidak memiliki izin untuk mengelola pengguna.'
        );
    }

    /**
     * Mencegah administrator terakhir kehilangan akses.
     */
    private function isLastActiveAdministrator(User $user): bool
    {
        if ($user->role?->slug !== 'administrator' || !$user->is_active) {
            return false;
        }

        $activeAdministrators = User::where('is_active', true)
            ->whereHas('role', function ($query) {
                $query->where('slug', 'administrator');
            })
            ->count();

        return $activeAdministrators <= 1;
    }

    /**
     * Menampilkan daftar pengguna.
     */
    public function index(Request $request)
    {
        $this->authorizeAdministrator();

        $search = $request->input('search');

        $users = User::with(['role', 'employee'])
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('administrator.users.index', compact(
            'users',
            'search'
        ));
    }

    /**
     * Menampilkan form tambah pengguna.
     */
    public function create()
    {
        $this->authorizeAdministrator();

        $roles = Role::orderBy('name')->get();

        return view('administrator.users.create', compact('roles'));
    }

    /**
     * Menyimpan pengguna baru.
     */
    public function store(Request $request)
    {
        $this->authorizeAdministrator();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role_id' => ['required', 'exists:roles,id'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'is_active' => ['required', 'boolean'],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'role_id.required' => 'Role wajib dipilih.',
            'role_id.exists' => 'Role yang dipilih tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
            'password' => Hash::make($validated['password']),
            'is_active' => $validated['is_active'],
        ]);

        return redirect()
            ->route('administrator.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit pengguna.
     */
    public function edit(User $user)
    {
        $this->authorizeAdministrator();

        $roles = Role::orderBy('name')->get();

        return view('administrator.users.edit', compact(
            'user',
            'roles'
        ));
    }

    /**
     * Memperbarui data pengguna.
     */
    public function update(Request $request, User $user)
    {
        $this->authorizeAdministrator();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role_id' => ['required', 'exists:roles,id'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active' => ['required', 'boolean'],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'role_id.required' => 'Role wajib dipilih.',
            'role_id.exists' => 'Role yang dipilih tidak valid.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $newRole = Role::findOrFail($validated['role_id']);

        $removingAdministratorAccess =
            $user->role?->slug === 'administrator'
            && $user->is_active
            && (
                $newRole->slug !== 'administrator'
                || !$validated['is_active']
            );

        if (
            $removingAdministratorAccess
            && $this->isLastActiveAdministrator($user)
        ) {
            return back()
                ->withInput($request->except('password'))
                ->withErrors([
                    'role_id' => 'Administrator aktif terakhir tidak dapat dinonaktifkan atau diubah rolenya.',
                ]);
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role_id = $validated['role_id'];
        $user->is_active = $validated['is_active'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('administrator.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan pengguna.
     */
    public function updateStatus(Request $request, User $user)
    {
        $this->authorizeAdministrator();

        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ], [
            'is_active.required' => 'Status pengguna wajib ditentukan.',
        ]);

        // Administrator tidak boleh menonaktifkan akunnya sendiri.
        if (
            $user->id === Auth::id()
            && !$validated['is_active']
        ) {
            return back()->withErrors([
                'status' => 'Anda tidak dapat menonaktifkan akun sendiri.',
            ]);
        }

        // Lindungi administrator aktif terakhir.
        if (
            !$validated['is_active']
            && $this->isLastActiveAdministrator($user)
        ) {
            return back()->withErrors([
                'status' => 'Administrator aktif terakhir tidak dapat dinonaktifkan.',
            ]);
        }

        $user->update([
            'is_active' => $validated['is_active'],
        ]);

        $message = $validated['is_active']
            ? 'Akun pengguna berhasil diaktifkan.'
            : 'Akun pengguna berhasil dinonaktifkan.';

        return back()->with('success', $message);
    }
}