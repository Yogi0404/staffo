
@extends('layouts.administrator.app')

@section('title', 'Manual Attendance')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Manual Attendance
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola pencatatan absensi karyawan secara manual.
            </p>
        </div>

        <a href="{{ route('administrator.manual-attendances.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3
                  bg-blue-600 text-white rounded-xl hover:bg-blue-700
                  transition text-sm font-semibold shadow-sm">

            <i class="fas fa-plus"></i>
            Tambah Absensi Manual
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="flex items-center gap-3 p-4 bg-green-50
                    border border-green-200 text-green-700 rounded-xl">
            <i class="fas fa-check-circle"></i>
            <span class="text-sm">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Information --}}
    <div class="flex items-start gap-3 p-4 bg-blue-50
                border border-blue-100 rounded-xl">

        <i class="fas fa-info-circle text-blue-600 mt-0.5"></i>

        <div>
            <p class="text-sm font-semibold text-blue-800">
                Informasi Absensi Manual
            </p>

            <p class="text-xs text-blue-700 mt-1 leading-relaxed">
                Halaman ini menampilkan catatan absensi yang dibuat
                secara manual oleh Administrator atau HR ketika
                karyawan mengalami kendala pada sistem absensi normal.
            </p>
        </div>
    </div>

    {{-- Attendance Table --}}
    <div class="bg-white border border-gray-100 rounded-2xl
                shadow-sm overflow-hidden">

        <div class="p-5 border-b border-gray-100
                    flex items-center justify-between">

            <div>
                <h2 class="font-semibold text-gray-800">
                    Riwayat Absensi Manual
                </h2>

                <p class="text-xs text-gray-500 mt-1">
                    Daftar pencatatan kehadiran yang dimasukkan oleh Admin/HR.
                </p>
            </div>

            <span class="px-3 py-1.5 bg-blue-50 text-blue-700
                         rounded-lg text-xs font-semibold">
                {{ $attendances->total() }} Data
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Karyawan</th>
                        <th class="px-6 py-4 font-semibold">Departemen</th>
                        <th class="px-6 py-4 font-semibold">Tanggal</th>
                        <th class="px-6 py-4 font-semibold">Check In</th>
                        <th class="px-6 py-4 font-semibold">Check Out</th>
                        <th class="px-6 py-4 font-semibold">Durasi</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold">Alasan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($attendances as $attendance)

                        <tr class="hover:bg-gray-50 transition">

                            {{-- Employee --}}
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-semibold text-gray-800">
                                        {{ $attendance->employee->full_name ?? '-' }}
                                    </p>

                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $attendance->employee->employee_code ?? '-' }}
                                    </p>
                                </div>
                            </td>

                            {{-- Department --}}
                            <td class="px-6 py-4 text-gray-600">
                                {{ $attendance->employee->department->name ?? '-' }}
                            </td>

                            {{-- Date --}}
                            <td class="px-6 py-4 text-gray-700">
                                {{ $attendance->attendance_date->format('d/m/Y') }}
                            </td>

                            {{-- Check In --}}
                            <td class="px-6 py-4 font-medium text-gray-800">
                                {{ $attendance->check_in
                                    ? $attendance->check_in->format('H:i')
                                    : '-' }}
                            </td>

                            {{-- Check Out --}}
                            <td class="px-6 py-4 font-medium text-gray-800">
                                {{ $attendance->check_out
                                    ? $attendance->check_out->format('H:i')
                                    : '-' }}
                            </td>

                            {{-- Work Duration --}}
                            <td class="px-6 py-4 text-gray-600">
                                @if($attendance->work_duration !== null)
                                    {{ floor($attendance->work_duration / 60) }} jam
                                    {{ $attendance->work_duration % 60 }} menit
                                @else
                                    -
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-4">
                                @php
                                    $statusConfig = [
                                        'present' => [
                                            'label' => 'Hadir',
                                            'class' => 'bg-green-50 text-green-700'
                                        ],
                                        'late' => [
                                            'label' => 'Terlambat',
                                            'class' => 'bg-orange-50 text-orange-700'
                                        ],
                                        'incomplete' => [
                                            'label' => 'Belum Lengkap',
                                            'class' => 'bg-yellow-50 text-yellow-700'
                                        ],
                                        'absent' => [
                                            'label' => 'Tidak Hadir',
                                            'class' => 'bg-red-50 text-red-700'
                                        ],
                                    ];

                                    $currentStatus = $statusConfig[$attendance->status]
                                        ?? [
                                            'label' => ucfirst($attendance->status),
                                            'class' => 'bg-gray-100 text-gray-600'
                                        ];
                                @endphp

                                <span class="inline-flex items-center px-3 py-1.5
                                             rounded-lg text-xs font-semibold
                                             {{ $currentStatus['class'] }}">
                                    {{ $currentStatus['label'] }}
                                </span>
                            </td>

                            {{-- Reason --}}
                            <td class="px-6 py-4 text-gray-600">
                                <p class="max-w-xs whitespace-normal">
                                    {{ \Illuminate\Support\Str::after(
                                        $attendance->notes,
                                        'Absensi manual: '
                                    ) }}
                                </p>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-6 py-16 text-center">

                                <div class="flex flex-col items-center">

                                    <div class="w-16 h-16 rounded-full bg-gray-100
                                                flex items-center justify-center mb-4">
                                        <i class="fas fa-calendar-times
                                                  text-2xl text-gray-400"></i>
                                    </div>

                                    <h3 class="font-semibold text-gray-700">
                                        Belum Ada Absensi Manual
                                    </h3>

                                    <p class="text-sm text-gray-400 mt-1">
                                        Belum ada catatan kehadiran yang dibuat
                                        secara manual.
                                    </p>

                                    <a href="{{ route('administrator.manual-attendances.create') }}"
                                       class="mt-4 text-sm font-semibold
                                              text-blue-600 hover:text-blue-700">
                                        + Tambahkan Absensi Manual
                                    </a>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($attendances->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $attendances->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
