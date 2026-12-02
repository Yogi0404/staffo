@extends('layouts.administrator.app')

@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')

@section('content')

{{-- Header --}}
<div class="mb-8">

    <a href="{{ route('administrator.users.index') }}"
        class="text-sm text-indigo-600 hover:text-indigo-800">
        ← Kembali ke Manajemen Pengguna
    </a>

    <h1 class="mt-4 text-2xl font-bold text-slate-900">
        Edit Data Pengguna
    </h1>

    <p class="mt-2 text-sm text-slate-500">
        Perbarui informasi akun dan hak akses pengguna.
    </p>

</div>


{{-- Validation Errors --}}
@if ($errors->any())
    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
        <p class="font-semibold">Periksa kembali data yang dimasukkan:</p>

        <ul class="mt-2 list-inside list-disc">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


{{-- User Information --}}
<div class="mb-6 max-w-3xl rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

    <div class="flex items-center gap-4">

        <div class="flex h-14 w-14 items-center justify-center rounded-full bg-indigo-100 text-xl font-bold text-indigo-600">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>

        <div>
            <h3 class="font-bold text-slate-900">
                {{ $user->name }}
            </h3>

            <p class="mt-1 text-sm text-slate-400">
                ID Pengguna: #{{ $user->id }}
            </p>

            <p class="mt-1 text-xs text-slate-400">
                Dibuat pada {{ $user->created_at?->translatedFormat('d F Y') ?? '-' }}
            </p>
        </div>

    </div>

</div>


{{-- Form --}}
<div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

    <form action="{{ route('administrator.users.update', $user->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="space-y-6">

            {{-- Name --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                >

                @error('name')
                    <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>


            {{-- Email --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Alamat Email <span class="text-red-500">*</span>
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                >

                @error('email')
                    <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>


            {{-- Role --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Role Pengguna <span class="text-red-500">*</span>
                </label>

                <select
                    name="role_id"
                    required
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                    <option value="">Pilih role pengguna</option>

                    @foreach ($roles as $role)

                        <option
                            value="{{ $role->id }}"
                            {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>

                            {{ $role->name }}

                        </option>

                    @endforeach

                </select>

                @error('role_id')
                    <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>


            {{-- Password --}}
            <div class="border-t border-slate-100 pt-6">

                <h3 class="font-semibold text-slate-800">
                    Ubah Password
                </h3>

                <p class="mt-1 text-xs text-slate-400">
                    Kosongkan jika tidak ingin mengubah password pengguna.
                </p>

                <div class="mt-4 grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Password Baru
                        </label>

                        <input
                            type="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        >

                        @error('password')
                            <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Konfirmasi Password Baru
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            placeholder="Ulangi password baru"
                            autocomplete="new-password"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        >

                    </div>

                </div>

            </div>


            {{-- Status --}}
            <div class="border-t border-slate-100 pt-6">

                <label class="mb-3 block text-sm font-semibold text-slate-700">
                    Status Akun
                </label>

                <input type="hidden" name="is_active" value="0">

                <label class="flex cursor-pointer items-center gap-3">

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $user->is_active ? '1' : '0') == '1' ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                    >

                    <span class="text-sm text-slate-600">
                        Akun pengguna aktif.
                    </span>

                </label>

            </div>


            {{-- Actions --}}
            <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-6 sm:flex-row">

                <a href="{{ route('administrator.users.index') }}"
                    class="rounded-xl border border-slate-200 px-5 py-3 text-center text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                    Batal
                </a>

                <button type="submit"
                    class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">
                    Simpan Perubahan
                </button>

            </div>

        </div>

    </form>

</div>

@endsection
