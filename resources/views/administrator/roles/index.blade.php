
@extends('layouts.administrator.app')

@section('title', 'Role Management')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Role Management
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola peran dan hak akses pengguna dalam sistem NEXHRIS.
            </p>
        </div>

        <div class="text-sm text-gray-500">
            System Management / Role Management
        </div>
    </div>


    {{-- Alert Success --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif


    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Role</p>
                    <h2 class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $totalRoles }}
                    </h2>
                    <p class="text-xs text-gray-400 mt-1">
                        Role terdaftar dalam sistem
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-indigo-600" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.196-2.046M17 20H7m10 0v-2c0-.653-.124-1.277-.35-1.85M7 20H2v-2a3 3 0 015.196-2.046M7 20v-2c0-.653.124-1.277.35-1.85m0 0a5.002 5.002 0 019.3 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
        </div>


        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Pengguna</p>
                    <h2 class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $totalUsers }}
                    </h2>
                    <p class="text-xs text-gray-400 mt-1">
                        Pengguna berdasarkan seluruh role
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2"
                            d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-10a4 4 0 110-8m4 18v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75"/>
                    </svg>
                </div>
            </div>
        </div>

    </div>


    {{-- Role Table --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">
                Daftar Role
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Berikut adalah daftar role yang tersedia di NEXHRIS.
            </p>
        </div>


        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4 font-semibold">No</th>
                        <th class="px-6 py-4 font-semibold">Nama Role</th>
                        <th class="px-6 py-4 font-semibold">Slug</th>
                        <th class="px-6 py-4 font-semibold">Deskripsi</th>
                        <th class="px-6 py-4 font-semibold text-center">Jumlah Pengguna</th>
                        <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($roles as $index => $role)

                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-6 py-4 text-gray-500">
                                {{ $roles->firstItem() + $index }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-800">
                                    {{ $role->name }}
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-lg bg-gray-100 text-gray-600 text-xs font-medium">
                                    {{ $role->slug }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-gray-500 max-w-xs">
                                {{ $role->description ?: 'Belum ada deskripsi' }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center justify-center min-w-8 px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 font-semibold">
                                    {{ $role->users_count }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('administrator.roles.edit', $role->id) }}"
                                    class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 font-medium transition">

                                    <svg class="w-4 h-4" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>

                                    Edit
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                Belum ada data role.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>


        {{-- Pagination --}}
        @if($roles->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $roles->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
