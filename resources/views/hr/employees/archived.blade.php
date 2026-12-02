
@extends('layouts.administrator.app')

@section('title', 'Arsip Karyawan')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Arsip Karyawan</h1>
            <p class="text-sm text-gray-500 mt-1">
                Daftar karyawan yang telah diarsipkan dari sistem.
            </p>
        </div>

        <a href="{{ route('administrator.employees.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5
                  bg-white border border-gray-200 text-gray-700 rounded-xl
                  hover:bg-gray-50 transition text-sm font-medium">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Direktori
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200
                    text-green-700 rounded-xl">
            <i class="fas fa-check-circle"></i>
            <span class="text-sm">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="flex items-center gap-3 p-4 bg-red-50 border border-red-200
                    text-red-700 rounded-xl">
            <i class="fas fa-exclamation-circle"></i>
            <span class="text-sm">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Search --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <form action="{{ route('administrator.employees.archived') }}"
              method="GET"
              class="flex flex-col sm:flex-row gap-3">

            <div class="relative flex-1">
                <i class="fas fa-search absolute left-4 top-1/2
                          -translate-y-1/2 text-gray-400"></i>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama, kode, atau email karyawan..."
                    class="w-full pl-11 pr-4 py-3 border border-gray-200
                           rounded-xl text-sm focus:ring-2 focus:ring-blue-500
                           focus:border-blue-500 outline-none"
                >
            </div>

            <button type="submit"
                    class="px-5 py-3 bg-blue-600 text-white rounded-xl
                           hover:bg-blue-700 transition text-sm font-medium">
                <i class="fas fa-search mr-2"></i>
                Cari
            </button>

            @if(request('search'))
                <a href="{{ route('administrator.employees.archived') }}"
                   class="px-5 py-3 bg-gray-100 text-gray-600 rounded-xl
                          hover:bg-gray-200 transition text-sm font-medium text-center">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Employee Table --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="flex items-center justify-between p-5 border-b border-gray-100">
            <div>
                <h2 class="font-semibold text-gray-800">Data Karyawan Diarsipkan</h2>
                <p class="text-xs text-gray-500 mt-1">
                    Total {{ $employees->total() }} data ditemukan
                </p>
            </div>

            <span class="px-3 py-1.5 bg-orange-50 text-orange-600
                         rounded-lg text-xs font-semibold">
                <i class="fas fa-archive mr-1"></i>
                Archived
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Karyawan</th>
                        <th class="px-6 py-4 font-semibold">Kode</th>
                        <th class="px-6 py-4 font-semibold">Departemen</th>
                        <th class="px-6 py-4 font-semibold">Jabatan</th>
                        <th class="px-6 py-4 font-semibold">Tanggal Arsip</th>
                        <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($employees as $employee)
                        <tr class="hover:bg-gray-50 transition">

                            {{-- Employee --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($employee->photo)
                                        <img
                                            src="{{ asset('storage/' . $employee->photo) }}"
                                            alt="{{ $employee->full_name }}"
                                            class="w-10 h-10 rounded-full object-cover"
                                        >
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-gray-100
                                                    flex items-center justify-center
                                                    text-gray-500 font-semibold">
                                            {{ strtoupper(substr($employee->full_name, 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            {{ $employee->full_name }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            {{ $employee->email }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            {{-- Employee Code --}}
                            <td class="px-6 py-4">
                                <span class="font-medium text-gray-700">
                                    {{ $employee->employee_code }}
                                </span>
                            </td>

                            {{-- Department --}}
                            <td class="px-6 py-4 text-gray-600">
                                {{ $employee->department->name ?? '-' }}
                            </td>

                            {{-- Position --}}
                            <td class="px-6 py-4 text-gray-600">
                                {{ $employee->position->name ?? '-' }}
                            </td>

                            {{-- Deleted Date --}}
                            <td class="px-6 py-4">
                                <span class="text-gray-700">
                                    {{ $employee->deleted_at?->format('d M Y') ?? '-' }}
                                </span>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $employee->deleted_at?->format('H:i') }}
                                </p>
                            </td>

                            {{-- Actions --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center">

                                    <form
                                        action="{{ route('administrator.employees.restore', $employee->id) }}"
                                        method="POST"
                                        onsubmit="return confirm(@js('Pulihkan data karyawan ' . $employee->full_name . '?'))"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-2 px-3 py-2
                                                   bg-green-50 text-green-700 rounded-lg
                                                   hover:bg-green-100 transition
                                                   text-xs font-semibold"
                                        >
                                            <i class="fas fa-undo"></i>
                                            Pulihkan
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 rounded-full bg-gray-100
                                                flex items-center justify-center mb-4">
                                        <i class="fas fa-archive text-2xl text-gray-400"></i>
                                    </div>

                                    <h3 class="font-semibold text-gray-700">
                                        Tidak Ada Data Arsip
                                    </h3>

                                    <p class="text-sm text-gray-400 mt-1">
                                        Belum ada karyawan yang diarsipkan atau data tidak ditemukan.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($employees->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $employees->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
