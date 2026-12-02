@extends('layouts.administrator.app')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'User Management')

@section('content')

{{-- Header --}}
<div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

    <div>
        <h1 class="text-2xl font-bold text-slate-900">
            Manajemen Pengguna
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Kelola akun pengguna dan hak akses sistem NEXHRIS.
        </p>
    </div>

    <a href="{{ route('administrator.users.create') }}"
        class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">
        + Tambah Pengguna
    </a>

</div>


{{-- Flash Messages --}}
@if (session('success'))
    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
        <p class="font-semibold">Terjadi kesalahan:</p>
        <ul class="mt-2 list-inside list-disc">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


{{-- Statistics --}}
<div class="mb-6 grid grid-cols-1 gap-5 sm:grid-cols-3">

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Total Pengguna</p>
        <h3 class="mt-3 text-3xl font-bold text-slate-900">
            {{ number_format($users->total()) }}
        </h3>
        <p class="mt-1 text-xs text-slate-400">
            Hasil daftar pengguna
        </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Halaman Saat Ini</p>
        <h3 class="mt-3 text-3xl font-bold text-indigo-600">
            {{ $users->currentPage() }}
        </h3>
        <p class="mt-1 text-xs text-slate-400">
            Dari {{ $users->lastPage() }} halaman
        </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Data Ditampilkan</p>
        <h3 class="mt-3 text-3xl font-bold text-slate-900">
            {{ $users->count() }}
        </h3>
        <p class="mt-1 text-xs text-slate-400">
            Maksimal 10 pengguna per halaman
        </p>
    </div>

</div>


{{-- User Table --}}
<div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <h3 class="font-bold text-slate-900">
                Daftar Pengguna
            </h3>

            <p class="mt-1 text-xs text-slate-400">
                Informasi seluruh akun yang terdaftar dalam sistem.
            </p>
        </div>

        <form action="{{ route('administrator.users.index') }}"
            method="GET"
            class="flex gap-2">

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nama atau email..."
                class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm outline-none focus:border-indigo-500 sm:w-64"
            >

            <button type="submit"
                class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
                Cari
            </button>

            @if ($search)
                <a href="{{ route('administrator.users.index') }}"
                    class="rounded-xl border border-slate-200 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            @endif

        </form>

    </div>


    <div class="mt-6 overflow-x-auto">

        <table class="w-full text-left text-sm">

            <thead class="border-b border-slate-100 text-xs text-slate-400">
                <tr>
                    <th class="pb-4 pr-4 font-medium">Pengguna</th>
                    <th class="pb-4 pr-4 font-medium">Role</th>
                    <th class="pb-4 pr-4 font-medium">Profil Karyawan</th>
                    <th class="pb-4 pr-4 font-medium">Status</th>
                    <th class="pb-4 pr-4 font-medium">Tanggal Dibuat</th>
                    <th class="pb-4 text-right font-medium">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse ($users as $user)

                    @php
                        $roleColors = [
                            'administrator' => 'bg-purple-50 text-purple-700',
                            'hr' => 'bg-blue-50 text-blue-700',
                            'manager' => 'bg-indigo-50 text-indigo-700',
                            'employee' => 'bg-slate-100 text-slate-700',
                            'director' => 'bg-amber-50 text-amber-700',
                        ];

                        $roleSlug = $user->role?->slug;
                    @endphp

                    <tr>

                        {{-- User --}}
                        <td class="py-4 pr-4">

                            <div class="flex items-center gap-3">

                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-bold text-indigo-600">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>

                                <div>
                                    <p class="font-semibold text-slate-800">
                                        {{ $user->name }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $user->email }}
                                    </p>
                                </div>

                            </div>

                        </td>


                        {{-- Role --}}
                        <td class="py-4 pr-4">

                            <span class="rounded-full px-3 py-1 text-xs font-medium {{ $roleColors[$roleSlug] ?? 'bg-slate-100 text-slate-600' }}">
                                {{ $user->role?->name ?? 'Tanpa Role' }}
                            </span>

                        </td>


                        {{-- Employee Profile Status --}}
                        <td class="py-4 pr-4">

                            @if ($roleSlug === 'employee')

                                @if ($user->employee)

                                    <div class="space-y-1">

                                        <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            Terhubung
                                        </span>

                                        <p class="text-xs font-medium text-slate-700">
                                            {{ $user->employee->full_name }}
                                        </p>

                                        <p class="text-xs text-slate-400">
                                            {{ $user->employee->employee_code }}
                                        </p>

                                    </div>

                                @else

                                    <span class="inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                                        Belum Terhubung
                                    </span>

                                @endif

                            @else

                                <span class="text-slate-400">-</span>

                            @endif

                        </td>


                        {{-- Status --}}
                        <td class="py-4 pr-4">

                            @if ($user->is_active)

                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-600">
                                    Aktif
                                </span>

                            @else

                                <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-600">
                                    Nonaktif
                                </span>

                            @endif

                        </td>


                        {{-- Created At --}}
                        <td class="py-4 pr-4 text-xs text-slate-500">
                            {{ $user->created_at?->translatedFormat('d F Y') ?? '-' }}
                        </td>


                        {{-- Actions --}}
                        <td class="py-4">

                            <div class="flex items-center justify-end gap-2">

                                <a href="{{ route('administrator.users.edit', $user->id) }}"
                                    class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600 transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-600">
                                    Edit
                                </a>

                                @if ($user->id !== auth()->id())

                                    <form
                                        action="{{ route('administrator.users.status', $user->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin mengubah status akun ini?')">

                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="is_active"
                                            value="{{ $user->is_active ? 0 : 1 }}"
                                        >

                                        <button type="submit"
                                            class="rounded-lg border px-3 py-2 text-xs font-medium transition
                                            {{ $user->is_active
                                                ? 'border-red-200 text-red-600 hover:bg-red-50'
                                                : 'border-emerald-200 text-emerald-600 hover:bg-emerald-50' }}">

                                            {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}

                                        </button>

                                    </form>

                                @else

                                    <span class="rounded-lg bg-slate-100 px-3 py-2 text-xs text-slate-400">
                                        Akun Anda
                                    </span>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="py-12 text-center">

                            <div class="text-3xl">♙</div>

                            <p class="mt-3 font-semibold text-slate-700">
                                Pengguna tidak ditemukan
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                Belum ada akun yang sesuai dengan pencarian.
                            </p>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- Pagination --}}
    <div class="mt-6 border-t border-slate-100 pt-5">
        {{ $users->links() }}
    </div>

</div>

@endsection