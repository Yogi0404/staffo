
@extends('layouts.hr.app')

@section('title', 'Dashboard HR')
@section('page-title', 'Dashboard HR')

@section('content')

{{-- Header --}}
<div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

    <div>
        <h1 class="text-2xl font-bold text-slate-900">
            Selamat Datang, {{ auth()->user()->name }}!
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Berikut ringkasan pengelolaan sumber daya manusia perusahaan.
        </p>
    </div>

    <div class="rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600">
        {{ now()->translatedFormat('l, d F Y') }}
    </div>

</div>


{{-- Statistik Utama --}}
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

    {{-- Total Karyawan --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500">Total Karyawan</p>
            <span class="rounded-lg bg-indigo-50 p-3 text-indigo-600">♙</span>
        </div>

        <h3 class="mt-5 text-3xl font-bold text-slate-900">
            {{ number_format($totalEmployees) }}
        </h3>

        <p class="mt-2 text-xs text-slate-400">
            Seluruh karyawan aktif
        </p>
    </div>

    {{-- Kehadiran --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500">Hadir Hari Ini</p>
            <span class="rounded-lg bg-emerald-50 p-3 text-emerald-600">✓</span>
        </div>

        <h3 class="mt-5 text-3xl font-bold text-slate-900">
            {{ number_format($presentToday) }}
        </h3>

        <p class="mt-2 text-xs text-slate-400">
            Karyawan hadir atau terlambat
        </p>
    </div>

    {{-- Pengajuan Cuti --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500">Pengajuan Cuti</p>
            <span class="rounded-lg bg-amber-50 p-3 text-amber-600">◷</span>
        </div>

        <h3 class="mt-5 text-3xl font-bold text-slate-900">
            {{ number_format($pendingLeaveRequests) }}
        </h3>

        <p class="mt-2 text-xs text-slate-400">
            Menunggu persetujuan
        </p>
    </div>

    {{-- Rekrutmen --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500">Rekrutmen Aktif</p>
            <span class="rounded-lg bg-blue-50 p-3 text-blue-600">♧</span>
        </div>

        <h3 class="mt-5 text-3xl font-bold text-slate-900">
            {{ number_format($activeVacancies) }}
        </h3>

        <p class="mt-2 text-xs text-slate-400">
            Lowongan pekerjaan dipublikasikan
        </p>
    </div>

</div>


{{-- Main Content --}}
<div class="mt-8 grid grid-cols-1 gap-6 xl:grid-cols-2">

    {{-- Quick Actions --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <h3 class="font-bold text-slate-900">
            Akses Cepat HR
        </h3>

        <p class="mt-1 text-xs text-slate-400">
            Akses fitur pengelolaan sumber daya manusia.
        </p>

        <div class="mt-6 grid grid-cols-2 gap-4">

            <a href="#"
                class="rounded-xl border border-slate-200 p-4 transition hover:border-indigo-300 hover:bg-indigo-50">
                <span class="text-2xl">♙</span>
                <p class="mt-3 text-sm font-semibold text-slate-800">
                    Kelola Karyawan
                </p>
                <p class="mt-1 text-xs text-slate-400">
                    Data karyawan
                </p>
            </a>

            <a href="#"
                class="rounded-xl border border-slate-200 p-4 transition hover:border-indigo-300 hover:bg-indigo-50">
                <span class="text-2xl">◷</span>
                <p class="mt-3 text-sm font-semibold text-slate-800">
                    Kehadiran
                </p>
                <p class="mt-1 text-xs text-slate-400">
                    Pantau kehadiran
                </p>
            </a>

            <a href="#"
                class="rounded-xl border border-slate-200 p-4 transition hover:border-indigo-300 hover:bg-indigo-50">
                <span class="text-2xl">▣</span>
                <p class="mt-3 text-sm font-semibold text-slate-800">
                    Persetujuan Cuti
                </p>
                <p class="mt-1 text-xs text-slate-400">
                    Tinjau pengajuan
                </p>
            </a>

            <a href="#"
                class="rounded-xl border border-slate-200 p-4 transition hover:border-indigo-300 hover:bg-indigo-50">
                <span class="text-2xl">♧</span>
                <p class="mt-3 text-sm font-semibold text-slate-800">
                    Rekrutmen
                </p>
                <p class="mt-1 text-xs text-slate-400">
                    Kelola pelamar
                </p>
            </a>

        </div>

    </div>


    {{-- Persetujuan Menunggu --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <h3 class="font-bold text-slate-900">
            Pengajuan Menunggu Persetujuan
        </h3>

        <p class="mt-1 text-xs text-slate-400">
            Pengajuan yang membutuhkan tindak lanjut HR.
        </p>

        <div class="mt-6 space-y-4">

            {{-- Pengajuan Cuti --}}
            @forelse ($latestLeaveRequests as $request)

                <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-4">

                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-800">
                            Pengajuan Cuti
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            {{ $request->employee?->full_name ?? 'Karyawan tidak ditemukan' }}
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            {{ $request->leaveType?->name ?? '-' }}
                        </p>
                    </div>

                    <span class="shrink-0 rounded-full px-3 py-1 text-xs
                        {{ $request->status === 'pending'
                            ? 'bg-amber-50 text-amber-600'
                            : ($request->status === 'approved'
                                ? 'bg-emerald-50 text-emerald-600'
                                : 'bg-red-50 text-red-600') }}">
                        {{ ucfirst($request->status) }}
                    </span>

                </div>

            @empty

                <p class="py-4 text-center text-sm text-slate-400">
                    Belum ada pengajuan cuti.
                </p>

            @endforelse


            {{-- Pengajuan Lembur --}}
            @forelse ($latestOvertimeRequests as $request)

                <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-4">

                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-800">
                            Pengajuan Lembur
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            {{ $request->employee?->full_name ?? 'Karyawan tidak ditemukan' }}
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            {{ \Carbon\Carbon::parse($request->overtime_date)->translatedFormat('d F Y') }}
                        </p>
                    </div>

                    <span class="shrink-0 rounded-full px-3 py-1 text-xs
                        {{ $request->status === 'pending'
                            ? 'bg-amber-50 text-amber-600'
                            : ($request->status === 'approved'
                                ? 'bg-emerald-50 text-emerald-600'
                                : 'bg-red-50 text-red-600') }}">
                        {{ ucfirst($request->status) }}
                    </span>

                </div>

            @empty

                <p class="py-4 text-center text-sm text-slate-400">
                    Belum ada pengajuan lembur.
                </p>

            @endforelse

        </div>

    </div>

</div>


{{-- Ringkasan Departemen HR --}}
<div class="mt-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

    <h3 class="font-bold text-slate-900">
        Ringkasan Operasional HR
    </h3>

    <p class="mt-1 text-xs text-slate-400">
        Informasi aktivitas pengelolaan sumber daya manusia.
    </p>

    <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-3">

        {{-- Data Karyawan --}}
        <div>
            <p class="text-xs text-slate-400">
                Karyawan Aktif
            </p>

            <p class="mt-2 text-2xl font-bold text-slate-900">
                {{ number_format($totalEmployees) }}
            </p>

            <p class="mt-1 text-xs text-emerald-600">
                Terdaftar dalam sistem
            </p>
        </div>

        {{-- Kontrak Aktif --}}
        <div>
            <p class="text-xs text-slate-400">
                Kontrak Aktif
            </p>

            <p class="mt-2 text-2xl font-bold text-slate-900">
                {{ number_format(\App\Models\EmploymentContract::where('status', 'active')->count()) }}
            </p>

            <p class="mt-1 text-xs text-slate-400">
                Kontrak kerja aktif
            </p>
        </div>

        {{-- Kontrak Berakhir --}}
        <div>
            <p class="text-xs text-slate-400">
                Kontrak Segera Berakhir
            </p>

            <p class="mt-2 text-2xl font-bold text-slate-900">
                {{ number_format($expiringContracts) }}
            </p>

            <p class="mt-1 text-xs text-amber-600">
                Dalam 30 hari ke depan
            </p>
        </div>

    </div>

</div>


{{-- Daftar Kontrak Segera Berakhir --}}
<div class="mt-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

    <h3 class="font-bold text-slate-900">
        Kontrak Segera Berakhir
    </h3>

    <p class="mt-1 text-xs text-slate-400">
        Daftar kontrak kerja yang berakhir dalam 30 hari ke depan.
    </p>

    <div class="mt-6 overflow-x-auto">

        <table class="w-full text-left text-sm">

            <thead class="border-b border-slate-100 text-xs text-slate-400">
                <tr>
                    <th class="pb-4 pr-4 font-medium">Nama Karyawan</th>
                    <th class="pb-4 pr-4 font-medium">Nomor Kontrak</th>
                    <th class="pb-4 pr-4 font-medium">Jenis Kontrak</th>
                    <th class="pb-4 font-medium">Tanggal Berakhir</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse ($latestExpiringContracts as $contract)

                    <tr>

                        <td class="py-4 pr-4 font-medium text-slate-800">
                            {{ $contract->employee?->full_name ?? '-' }}
                        </td>

                        <td class="py-4 pr-4 text-slate-500">
                            {{ $contract->contract_number }}
                        </td>

                        <td class="py-4 pr-4 text-slate-500">
                            {{ ucfirst(str_replace('_', ' ', $contract->contract_type)) }}
                        </td>

                        <td class="py-4 font-medium text-amber-600">
                            {{ \Carbon\Carbon::parse($contract->end_date)->translatedFormat('d F Y') }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="py-8 text-center text-sm text-slate-400">
                            Tidak ada kontrak yang akan berakhir dalam 30 hari ke depan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
