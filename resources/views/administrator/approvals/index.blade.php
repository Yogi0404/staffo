@extends('layouts.administrator.app')
@section('title', 'Approval Management')
@section('page-title', 'Approval Management')

@section('content')

<div class="space-y-6">

    {{-- Page Heading --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-xl font-bold text-slate-800">
                Pusat Persetujuan
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Pantau dan kelola permintaan persetujuan dalam sistem NEXHRIS.
            </p>
        </div>

        <div class="text-xs text-slate-500">
            <span class="font-medium text-slate-700">Tanggal:</span>
            {{ now()->translatedFormat('d F Y') }}
        </div>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M8 7h12M8 12h12M8 17h12M3 7h.01M3 12h.01M3 17h.01"/>
                    </svg>
                </div>
                <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-600">
                    Semua
                </span>
            </div>

            <p class="mt-5 text-sm text-slate-500">Total Menunggu Persetujuan</p>
            <h3 class="mt-1 text-3xl font-bold text-slate-800">{{ $totalPending }}</h3>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/>
                </svg>
            </div>

            <p class="mt-5 text-sm text-slate-500">Permintaan Cuti</p>
            <h3 class="mt-1 text-3xl font-bold text-slate-800">{{ $pendingLeaveCount }}</h3>
            <p class="mt-1 text-xs text-amber-600">Menunggu persetujuan</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 6v6l4 2m5-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>

            <p class="mt-5 text-sm text-slate-500">Permintaan Lembur</p>
            <h3 class="mt-1 text-3xl font-bold text-slate-800">{{ $pendingOvertimeCount }}</h3>
            <p class="mt-1 text-xs text-blue-600">Menunggu persetujuan</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 8c-2.2 0-4 1-4 2.5S9.8 13 12 13s4 1 4 2.5S14.2 18 12 18m0-10V6m0 14v-2m9-6a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>

            <p class="mt-5 text-sm text-slate-500">Periode Payroll</p>
            <h3 class="mt-1 text-3xl font-bold text-slate-800">{{ $pendingPayrollCount }}</h3>
            <p class="mt-1 text-xs text-green-600">Menunggu persetujuan</p>
        </div>

    </div>

    {{-- Pending Leave Requests --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col justify-between gap-2 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center">
            <div>
                <h3 class="font-bold text-slate-800">Permintaan Cuti</h3>
                <p class="mt-1 text-xs text-slate-500">
                    Permintaan cuti terbaru yang menunggu persetujuan.
                </p>
            </div>

            <span class="w-fit rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-600">
                {{ $pendingLeaveCount }} Menunggu
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Karyawan</th>
                        <th class="px-5 py-3 font-semibold">Jenis Cuti</th>
                        <th class="px-5 py-3 font-semibold">Periode</th>
                        <th class="px-5 py-3 font-semibold">Durasi</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($pendingLeaveRequests as $request)
                        <tr class="transition hover:bg-slate-50">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $request->employee->full_name ?? 'Karyawan tidak ditemukan' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $request->employee->employee_code ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $request->leaveType->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-xs text-slate-600">
                                {{ $request->start_date->format('d M Y') }} -
                                {{ $request->end_date->format('d M Y') }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ number_format((float) $request->total_days, 1, ',', '.') }} hari
                            </td>

                            <td class="px-5 py-4">
                                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-600">
                                    Menunggu
                                </span>
                            </td>

                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('administrator.approvals.leave.show', $request->id) }}"
                                   class="inline-flex items-center gap-2 rounded-lg bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-600 transition hover:bg-indigo-100">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center">
                                <p class="text-sm font-medium text-slate-600">
                                    Tidak ada permintaan cuti.
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    Semua permintaan cuti sudah diproses.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pending Overtime Requests --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col justify-between gap-2 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center">
            <div>
                <h3 class="font-bold text-slate-800">Permintaan Lembur</h3>
                <p class="mt-1 text-xs text-slate-500">
                    Permintaan lembur terbaru yang menunggu persetujuan.
                </p>
            </div>

            <span class="w-fit rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
                {{ $pendingOvertimeCount }} Menunggu
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Karyawan</th>
                        <th class="px-5 py-3 font-semibold">Tanggal</th>
                        <th class="px-5 py-3 font-semibold">Waktu</th>
                        <th class="px-5 py-3 font-semibold">Durasi</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($pendingOvertimeRequests as $request)
                        <tr class="transition hover:bg-slate-50">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $request->employee->full_name ?? 'Karyawan tidak ditemukan' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $request->employee->employee_code ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $request->overtime_date->format('d M Y') }}
                            </td>

                            <td class="px-5 py-4 text-xs text-slate-600">
                                {{ \Illuminate\Support\Str::substr($request->start_time, 0, 5) }} -
                                {{ \Illuminate\Support\Str::substr($request->end_time, 0, 5) }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ floor($request->total_minutes / 60) }} jam
                                {{ $request->total_minutes % 60 }} menit
                            </td>

                            <td class="px-5 py-4">
                                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
                                    Menunggu
                                </span>
                            </td>

                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('administrator.approvals.overtime.show', $request->id) }}"
                                   class="inline-flex items-center gap-2 rounded-lg bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-600 transition hover:bg-indigo-100">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center">
                                <p class="text-sm font-medium text-slate-600">
                                    Tidak ada permintaan lembur.
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    Belum ada permintaan lembur yang menunggu.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pending Payroll --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col justify-between gap-2 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center">
            <div>
                <h3 class="font-bold text-slate-800">Persetujuan Payroll</h3>
                <p class="mt-1 text-xs text-slate-500">
                    Periode penggajian yang menunggu persetujuan.
                </p>
            </div>

            <span class="w-fit rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-600">
                {{ $pendingPayrollCount }} Menunggu
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama Periode</th>
                        <th class="px-5 py-3 font-semibold">Tanggal Mulai</th>
                        <th class="px-5 py-3 font-semibold">Tanggal Selesai</th>
                        <th class="px-5 py-3 font-semibold">Tanggal Pembayaran</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($pendingPayrollPeriods as $period)
                        <tr class="transition hover:bg-slate-50">
                            <td class="px-5 py-4 font-semibold text-slate-800">
                                {{ $period->name }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $period->start_date->format('d M Y') }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $period->end_date->format('d M Y') }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $period->payment_date?->format('d M Y') ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-600">
                                    Menunggu
                                </span>
                            </td>

                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('administrator.approvals.payroll.show', $period->id) }}"
                                   class="inline-flex items-center gap-2 rounded-lg bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-600 transition hover:bg-indigo-100">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center">
                                <p class="text-sm font-medium text-slate-600">
                                    Tidak ada payroll yang menunggu persetujuan.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Decisions --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

        <div class="mb-5">
            <h3 class="font-bold text-slate-800">
                Riwayat Persetujuan Terbaru
            </h3>
            <p class="mt-1 text-xs text-slate-500">
                Ringkasan keputusan cuti, lembur, dan payroll yang telah diproses.
            </p>
        </div>

        @php
            $approvalHistory = collect();

            foreach ($recentLeaveDecisions as $item) {
                $approvalHistory->push([
                    'name' => $item->employee->full_name ?? 'Karyawan',
                    'type' => 'Permintaan Cuti',
                    'description' => $item->leaveType->name ?? '-',
                    'status' => $item->status,
                    'date' => $item->approved_at ?? $item->updated_at,
                ]);
            }

            foreach ($recentOvertimeDecisions as $item) {
                $approvalHistory->push([
                    'name' => $item->employee->full_name ?? 'Karyawan',
                    'type' => 'Permintaan Lembur',
                    'description' => $item->overtime_date->format('d M Y'),
                    'status' => $item->status,
                    'date' => $item->approved_at ?? $item->updated_at,
                ]);
            }

            foreach ($recentPayrollPeriods as $item) {
                $approvalHistory->push([
                    'name' => $item->name,
                    'type' => 'Persetujuan Payroll',
                    'description' => $item->start_date->format('d M Y') . ' - ' . $item->end_date->format('d M Y'),
                    'status' => $item->status,
                    'date' => $item->approved_at ?? $item->updated_at,
                ]);
            }

            $approvalHistory = $approvalHistory
                ->sortByDesc('date')
                ->take(8);
        @endphp

        <div class="space-y-4">
            @forelse($approvalHistory as $history)

                <div class="flex flex-col justify-between gap-3 border-b border-slate-100 pb-4 last:border-0 last:pb-0 sm:flex-row sm:items-center">

                    <div>
                        <p class="text-sm font-semibold text-slate-800">
                            {{ $history['name'] }}
                        </p>

                        <p class="mt-1 text-xs text-slate-500">
                            {{ $history['type'] }} · {{ $history['description'] }}
                        </p>

                        <p class="mt-1 text-[10px] text-slate-400">
                            {{ $history['date']->diffForHumans() }}
                        </p>
                    </div>

                    @if($history['status'] === 'approved')
                        <span class="w-fit rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-600">
                            Disetujui
                        </span>

                    @elseif($history['status'] === 'rejected')
                        <span class="w-fit rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-600">
                            Ditolak
                        </span>

                    @elseif($history['status'] === 'paid')
                        <span class="w-fit rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
                            Sudah Dibayarkan
                        </span>

                    @elseif($history['status'] === 'closed')
                        <span class="w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                            Ditutup
                        </span>

                    @else
                        <span class="w-fit rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-600">
                            {{ ucfirst($history['status']) }}
                        </span>
                    @endif

                </div>

            @empty
                <div class="py-8 text-center">
                    <p class="text-sm font-medium text-slate-600">
                        Belum ada riwayat persetujuan.
                    </p>
                    <p class="mt-1 text-xs text-slate-400">
                        Keputusan yang sudah diproses akan muncul di sini.
                    </p>
                </div>
            @endforelse
        </div>
    </div>

</div>

@endsection
