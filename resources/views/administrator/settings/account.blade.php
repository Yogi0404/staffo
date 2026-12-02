@extends('layouts.administrator.app')

@section('title', 'Pengaturan Akun')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Pengaturan Akun
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Kelola informasi profil dan keamanan akun Administrator NEXHRIS.
        </p>
    </div>


    {{-- Success Notification --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 flex items-start gap-3">
            <svg class="w-5 h-5 text-green-600 flex-shrink-0"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>

            <p class="text-sm text-green-700">
                {{ session('success') }}
            </p>
        </div>
    @endif


    {{-- Account Information --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-600"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>

                <div>
                    <h2 class="font-semibold text-gray-800">
                        Informasi Profil
                    </h2>

                    <p class="text-sm text-gray-500">
                        Perbarui informasi dasar akun Administrator.
                    </p>
                </div>
            </div>
        </div>


        <form action="{{ route('administrator.settings.account.profile') }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="p-6 space-y-5">

                {{-- Name --}}
                <div>
                    <label for="name"
                        class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Lengkap
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $user->name) }}"
                        required
                        maxlength="255"
                        placeholder="Masukkan nama lengkap"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >

                    @error('name')
                        <p class="text-xs text-red-500 mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                {{-- Email --}}
                <div>
                    <label for="email"
                        class="block text-sm font-medium text-gray-700 mb-2">
                        Alamat Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        value="{{ $user->email }}"
                        readonly
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-500 cursor-not-allowed"
                    >

                    <p class="text-xs text-gray-400 mt-2">
                        Email akun tidak dapat diubah melalui halaman ini.
                    </p>
                </div>


                {{-- Role --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Role Pengguna
                    </label>

                    <input
                        type="text"
                        value="{{ $user->role?->name ?? 'Administrator' }}"
                        readonly
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-500 cursor-not-allowed"
                    >
                </div>

            </div>


            <div class="px-6 py-5 border-t border-gray-100 bg-gray-50 flex justify-end">
                <button
                    type="submit"
                    class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition">
                    Simpan Profil
                </button>
            </div>

        </form>

    </div>


    {{-- Password Settings --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>

                <div>
                    <h2 class="font-semibold text-gray-800">
                        Keamanan Akun
                    </h2>

                    <p class="text-sm text-gray-500">
                        Ubah password untuk menjaga keamanan akun.
                    </p>
                </div>

            </div>
        </div>


        <form action="{{ route('administrator.settings.account.password') }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="p-6 space-y-5">

                {{-- Current Password --}}
                <div>
                    <label for="current_password"
                        class="block text-sm font-medium text-gray-700 mb-2">
                        Password Lama
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="password"
                        name="current_password"
                        id="current_password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password lama"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >

                    @error('current_password')
                        <p class="text-xs text-red-500 mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                {{-- New Password --}}
                <div>
                    <label for="password"
                        class="block text-sm font-medium text-gray-700 mb-2">
                        Password Baru
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Masukkan password baru"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >

                    @error('password')
                        <p class="text-xs text-red-500 mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                    <p class="text-xs text-gray-400 mt-2">
                        Password harus terdiri dari minimal 8 karakter.
                    </p>
                </div>


                {{-- Confirm Password --}}
                <div>
                    <label for="password_confirmation"
                        class="block text-sm font-medium text-gray-700 mb-2">
                        Konfirmasi Password Baru
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Ulangi password baru"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                </div>


                {{-- Security Information --}}
                <div class="rounded-xl bg-amber-50 border border-amber-100 p-4">
                    <div class="flex items-start gap-3">

                        <svg class="w-5 h-5 text-amber-600 flex-shrink-0"
                            fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>

                        <div>
                            <p class="text-sm font-semibold text-amber-800">
                                Perhatian Keamanan
                            </p>

                            <p class="text-xs text-amber-700 mt-1 leading-relaxed">
                                Gunakan password yang kuat dan jangan membagikannya
                                kepada orang lain. Pastikan password baru berbeda
                                dari password lama.
                            </p>
                        </div>

                    </div>
                </div>

            </div>


            <div class="px-6 py-5 border-t border-gray-100 bg-gray-50 flex justify-end">
                <button
                    type="submit"
                    class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition">
                    Perbarui Password
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
