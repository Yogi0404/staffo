<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RoleManagementController extends Controller
{
    private function authorizeAdministrator(): void
    {
        abort_unless(
            Auth::user()->role?->slug === 'administrator',
            403,
            'Kamu tidak memiliki izin untuk mengakses halaman ini.'
        );
    }

    public function index()
    {
        $this->authorizeAdministrator();

        $roles = Role::withCount('users')
            ->orderBy('id')
            ->paginate(10);

        $totalRoles = Role::count();
        $totalUsers = Role::withCount('users')
            ->get()
            ->sum('users_count');

        return view('administrator.roles.index', compact(
            'roles',
            'totalRoles',
            'totalUsers'
        ));
    }

    public function edit(Role $role)
    {
        $this->authorizeAdministrator();

        return view('administrator.roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        $this->authorizeAdministrator();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],
            'description' => [
                'nullable',
                'string',
                'max:255',
            ],
        ], [
            'name.required' => 'Nama role wajib diisi.',
            'name.max' => 'Nama role maksimal 100 karakter.',
            'description.max' => 'Deskripsi maksimal 255 karakter.',
        ]);

        $role->update($validated);

        return redirect()
            ->route('administrator.roles.index')
            ->with('success', 'Role berhasil diperbarui.');
    }
}
