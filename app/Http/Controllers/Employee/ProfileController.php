<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Menampilkan profil karyawan.
     */
    public function index()
    {
        $user = Auth::user();

        abort_unless($user->hasRole('employee'), 403);

        $employee = $user->employee()
            ->with([
                'department',
                'position',
                'supervisor',
            ])
            ->first();

        abort_unless($employee, 404, 'Data karyawan tidak ditemukan.');

        return view('employee.profile.index', compact(
            'user',
            'employee'
        ));
    }

    /**
     * Memperbarui profil, kontak, dan foto karyawan.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        abort_unless($user->hasRole('employee'), 403);

        $employee = $user->employee;

        abort_unless($employee, 404, 'Data karyawan tidak ditemukan.');

        $validated = $request->validate([
            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],
            'address' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:3072',
            ],
        ], [
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'address.max' => 'Alamat maksimal 1000 karakter.',
            'photo.image' => 'File foto harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 3 MB.',
        ]);

        // Update hanya field yang dikirim.
        // Upload foto tidak akan menghapus nomor telepon dan alamat.
        if (array_key_exists('phone', $validated)) {
            $employee->phone = $validated['phone'];
        }

        if (array_key_exists('address', $validated)) {
            $employee->address = $validated['address'];
        }

        // Jika ada foto baru yang diunggah
        if ($request->hasFile('photo')) {
            $oldPhoto = $employee->photo;

            $photoPath = $request->file('photo')
                ->store('employees/photos', 'public');

            $employee->photo = $photoPath;

            $employee->save();

            // Hapus foto lama setelah foto baru berhasil disimpan
            if (
                $oldPhoto &&
                $oldPhoto !== $photoPath &&
                Storage::disk('public')->exists($oldPhoto)
            ) {
                Storage::disk('public')->delete($oldPhoto);
            }
        } else {
            $employee->save();
        }

        return redirect()
            ->route('employee.profile.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Mengubah password akun karyawan.
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        abort_unless($user->hasRole('employee'), 403);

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
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        // Model User menggunakan cast password => hashed
        $user->update([
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('employee.profile.index')
            ->with('success', 'Password berhasil diperbarui.');
    }
}
