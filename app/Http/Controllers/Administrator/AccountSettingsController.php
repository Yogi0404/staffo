<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AccountSettingsController extends Controller
{
    private function authorizeAdministrator(): void
    {
        abort_unless(
            Auth::user()->role?->slug === 'administrator',
            403,
            'Kamu tidak memiliki izin untuk mengakses halaman ini.'
        );
    }

    /**
     * Menampilkan halaman pengaturan akun.
     */
    public function index()
    {
        $this->authorizeAdministrator();

        $user = Auth::user();

        return view('administrator.settings.account', compact('user'));
    }

    /**
     * Memperbarui nama akun Administrator.
     */
    public function updateProfile(Request $request)
    {
        $this->authorizeAdministrator();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 255 karakter.',
        ]);

        Auth::user()->update($validated);

        return back()->with(
            'success',
            'Informasi akun berhasil diperbarui.'
        );
    }

    /**
     * Memperbarui password Administrator.
     */
    public function updatePassword(Request $request)
    {
        $this->authorizeAdministrator();

        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $user = Auth::user();

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with(
            'success',
            'Password berhasil diperbarui.'
        );
    }
}
