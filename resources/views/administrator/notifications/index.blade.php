
@extends('layouts.administrator.app')

@section('title', 'Notification Management')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Notification Management
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola pengumuman dan informasi untuk pengguna NEXHRIS.
            </p>
        </div>

        <a href="{{ route('administrator.notifications.create') }}"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition">

            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>

            Buat Notifikasi
        </a>
    </div>


    {{-- Success Notification --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif


    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        {{-- Total --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Notifikasi</p>
                    <h2 class="text-3xl font-bold text-gray-800 mt-2">
                        {{ number_format($totalNotifications) }}
                    </h2>
                    <p class="text-xs text-gray-400 mt-1">
                        Seluruh notifikasi tersimpan
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-indigo-600"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </div>
            </div>
        </div>


        {{-- Active --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Notifikasi Aktif</p>
                    <h2 class="text-3xl font-bold text-green-600 mt-2">
                        {{ number_format($activeNotifications) }}
                    </h2>
                    <p class="text-xs text-gray-400 mt-1">
                        Belum melewati masa berlaku
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
        </div>


        {{-- Expired --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Kedaluwarsa</p>
                    <h2 class="text-3xl font-bold text-red-600 mt-2">
                        {{ number_format($expiredNotifications) }}
                    </h2>
                    <p class="text-xs text-gray-400 mt-1">
                        Telah melewati masa berlaku
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

    </div>


    {{-- Notification Table --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        {{-- Table Header --}}
        <div class="p-5 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">
                Daftar Notifikasi
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Informasi notifikasi yang telah dibuat oleh Administrator.
            </p>
        </div>


        {{-- Search and Filter --}}
        <form action="{{ route('administrator.notifications.index') }}"
            method="GET"
            class="p-5 flex flex-col sm:flex-row gap-3">

            <div class="relative flex-1">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari judul notifikasi..."
                    class="w-full rounded-xl border border-gray-200 pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
            </div>


            <select
                name="type"
                class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500">

                <option value="">Semua Jenis</option>
                <option value="info" @selected(request('type') === 'info')>
                    Informasi
                </option>
                <option value="success" @selected(request('type') === 'success')>
                    Berhasil
                </option>
                <option value="warning" @selected(request('type') === 'warning')>
                    Peringatan
                </option>
                <option value="danger" @selected(request('type') === 'danger')>
                    Penting
                </option>

            </select>


            <button type="submit"
                class="px-5 py-2.5 rounded-xl bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium transition">
                Cari
            </button>

            @if(request()->hasAny(['search', 'type']))
                <a href="{{ route('administrator.notifications.index') }}"
                    class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 text-sm font-medium text-center transition">
                    Reset
                </a>
            @endif

        </form>


        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Notifikasi</th>
                        <th class="px-6 py-4 font-semibold">Jenis</th>
                        <th class="px-6 py-4 font-semibold">Penerima</th>
                        <th class="px-6 py-4 font-semibold">Dibaca</th>
                        <th class="px-6 py-4 font-semibold">Masa Berlaku</th>
                        <th class="px-6 py-4 font-semibold">Dibuat</th>
                        <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>


                <tbody class="divide-y divide-gray-100">

                    @forelse($notifications as $notification)

                        <tr class="hover:bg-gray-50 transition">

                            {{-- Notification --}}
                            <td class="px-6 py-4 min-w-64">
                                <p class="font-semibold text-gray-800">
                                    {{ $notification->title }}
                                </p>

                                <p class="text-xs text-gray-500 mt-1 line-clamp-2">
                                    {{ $notification->message }}
                                </p>
                            </td>


                            {{-- Type --}}
                            <td class="px-6 py-4">

                                @php
                                    $typeLabels = [
                                        'info' => 'Informasi',
                                        'success' => 'Berhasil',
                                        'warning' => 'Peringatan',
                                        'danger' => 'Penting',
                                    ];

                                    $typeClasses = [
                                        'info' => 'bg-blue-50 text-blue-700',
                                        'success' => 'bg-green-50 text-green-700',
                                        'warning' => 'bg-amber-50 text-amber-700',
                                        'danger' => 'bg-red-50 text-red-700',
                                    ];
                                @endphp

                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $typeClasses[$notification->type] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ $typeLabels[$notification->type] ?? $notification->type }}
                                </span>

                            </td>


                            {{-- Recipient --}}
                            <td class="px-6 py-4">
                                @if($notification->target_type === 'all')
                                    <span class="text-gray-700 font-medium">
                                        Seluruh Pengguna
                                    </span>

                                @elseif($notification->target_type === 'role')
                                    <span class="text-gray-700 font-medium">
                                        {{ $notification->targetRole?->name ?? 'Role tidak tersedia' }}
                                    </span>

                                @elseif($notification->target_type === 'user')
                                    <span class="text-gray-700 font-medium">
                                        {{ $notification->targetUser?->name ?? 'Pengguna tidak tersedia' }}
                                    </span>
                                @endif
                            </td>


                            {{-- Read Count --}}
                            <td class="px-6 py-4">
                                <span class="text-gray-700 font-medium">
                                    {{ $notification->reads_count }}
                                </span>

                                <p class="text-xs text-gray-400 mt-1">
                                    Catatan baca
                                </p>
                            </td>


                            {{-- Expiration --}}
                            <td class="px-6 py-4">
                                @if($notification->expires_at)
                                    @if($notification->expires_at->isPast())
                                        <span class="text-red-600 text-xs font-medium">
                                            Kedaluwarsa
                                        </span>
                                    @else
                                        <span class="text-gray-700 text-xs">
                                            {{ $notification->expires_at->format('d M Y, H:i') }}
                                        </span>
                                    @endif
                                @else
                                    <span class="text-gray-500 text-xs">
                                        Tidak dibatasi
                                    </span>
                                @endif
                            </td>


                            {{-- Created --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-gray-700 text-xs">
                                    {{ $notification->created_at->format('d M Y') }}
                                </p>

                                <p class="text-gray-400 text-xs mt-1">
                                    {{ $notification->created_at->format('H:i') }}
                                </p>
                            </td>


                            {{-- Action --}}
                            <td class="px-6 py-4 text-center">

                                <form
                                    action="{{ route('administrator.notifications.destroy', $notification->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus notifikasi ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 font-medium transition">

                                        <svg class="w-4 h-4" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>

                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center mb-3">
                                        <svg class="w-7 h-7 text-gray-400"
                                            fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                        </svg>
                                    </div>

                                    <p class="font-medium text-gray-700">
                                        Belum ada notifikasi
                                    </p>

                                    <p class="text-sm text-gray-400 mt-1">
                                        Buat notifikasi pertama untuk pengguna NEXHRIS.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>


        {{-- Pagination --}}
        @if($notifications->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $notifications->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
