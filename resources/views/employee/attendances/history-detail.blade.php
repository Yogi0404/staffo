
@extends('layouts.employee.app')

@section('title', 'Attendance Detail')

@section('content')

@php
    $statusLabels = [
        'present' => 'Present',
        'late' => 'Late',
        'absent' => 'Absent',
        'incomplete' => 'Incomplete',
    ];

    $statusStyles = [
        'present' => 'bg-green-100 text-green-700',
        'late' => 'bg-red-100 text-red-700',
        'absent' => 'bg-gray-100 text-gray-700',
        'incomplete' => 'bg-yellow-100 text-yellow-700',
    ];
@endphp

<div class="space-y-6">

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-[#11152B]">Attendance Detail</h1>
            <p class="mt-1 text-sm text-gray-500">
                Detail catatan absensi tanggal
                {{ $attendance->attendance_date->translatedFormat('d F Y') }}.
            </p>
        </div>

        <a href="{{ route('employee.attendances.history') }}"
           class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50">
            Kembali ke Riwayat
        </a>
    </div>

    <div class="rounded-2xl bg-white p-6 shadow-sm">

        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 pb-5">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                    Tanggal Absensi
                </p>
                <h2 class="mt-1 text-lg font-bold text-gray-800">
                    {{ $attendance->attendance_date->translatedFormat('l, d F Y') }}
                </h2>
            </div>

            <span class="rounded-full px-4 py-2 text-sm font-semibold {{ $statusStyles[$attendance->status] ?? 'bg-gray-100 text-gray-600' }}">
                {{ $statusLabels[$attendance->status] ?? ucfirst($attendance->status) }}
            </span>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

            <div class="rounded-xl bg-gray-50 p-4">
                <p class="text-xs text-gray-500">Nama Karyawan</p>
                <p class="mt-2 font-bold text-gray-800">{{ $employee->full_name }}</p>
            </div>

            <div class="rounded-xl bg-gray-50 p-4">
                <p class="text-xs text-gray-500">Kode Karyawan</p>
                <p class="mt-2 font-bold text-gray-800">{{ $employee->employee_code }}</p>
            </div>

            <div class="rounded-xl bg-gray-50 p-4">
                <p class="text-xs text-gray-500">Durasi Kerja</p>
                <p class="mt-2 font-bold text-gray-800">
                    @if($attendance->work_duration !== null)
                        {{ intdiv((int) $attendance->work_duration, 60) }} jam
                        {{ (int) $attendance->work_duration % 60 }} menit
                    @else
                        Belum tersedia
                    @endif
                </p>
            </div>

            <div class="rounded-xl bg-gray-50 p-4">
                <p class="text-xs text-gray-500">Waktu Check-in</p>
                <p class="mt-2 font-bold text-gray-800">
                    {{ $attendance->check_in?->format('H:i:s') ?? '-' }}
                </p>
            </div>

            <div class="rounded-xl bg-gray-50 p-4">
                <p class="text-xs text-gray-500">Waktu Check-out</p>
                <p class="mt-2 font-bold text-gray-800">
                    {{ $attendance->check_out?->format('H:i:s') ?? '-' }}
                </p>
            </div>

        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="font-bold text-gray-800">Bukti Selfie Check-in</h2>

            @if($attendance->check_in_photo)
                <img
                    src="{{ asset('storage/' . $attendance->check_in_photo) }}"
                    alt="Foto selfie check-in"
                    class="mt-4 aspect-video w-full rounded-xl bg-gray-100 object-cover">

                <p class="mt-3 text-sm text-gray-500">
                    Check-in: {{ $attendance->check_in?->format('d M Y H:i:s') }}
                </p>
            @else
                <div class="mt-4 flex aspect-video items-center justify-center rounded-xl bg-gray-50 text-sm text-gray-400">
                    Tidak ada foto check-in.
                </div>
            @endif
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="font-bold text-gray-800">Bukti Selfie Check-out</h2>

            @if($attendance->check_out_photo)
                <img
                    src="{{ asset('storage/' . $attendance->check_out_photo) }}"
                    alt="Foto selfie check-out"
                    class="mt-4 aspect-video w-full rounded-xl bg-gray-100 object-cover">

                <p class="mt-3 text-sm text-gray-500">
                    Check-out: {{ $attendance->check_out?->format('d M Y H:i:s') }}
                </p>
            @else
                <div class="mt-4 flex aspect-video items-center justify-center rounded-xl bg-gray-50 text-sm text-gray-400">
                    Tidak ada foto check-out.
                </div>
            @endif
        </div>

    </div>

    <div class="rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="font-bold text-gray-800">Informasi Lokasi GPS</h2>

        <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">

            <div>
                <h3 class="text-sm font-semibold text-gray-700">Lokasi Check-in</h3>

                @if($attendance->check_in_latitude && $attendance->check_in_longitude)
                    <p class="mt-2 text-sm text-gray-500">
                        Latitude: {{ $attendance->check_in_latitude }}
                    </p>
                    <p class="mt-1 text-sm text-gray-500">
                        Longitude: {{ $attendance->check_in_longitude }}
                    </p>

                    <a target="_blank"
                       rel="noopener"
                       href="https://www.google.com/maps?q={{ $attendance->check_in_latitude }},{{ $attendance->check_in_longitude }}"
                       class="mt-3 inline-block text-sm font-semibold text-[#6259CA] hover:underline">
                        Lihat di Google Maps
                    </a>
                @else
                    <p class="mt-2 text-sm text-gray-400">Data lokasi tidak tersedia.</p>
                @endif
            </div>

            <div>
                <h3 class="text-sm font-semibold text-gray-700">Lokasi Check-out</h3>

                @if($attendance->check_out_latitude && $attendance->check_out_longitude)
                    <p class="mt-2 text-sm text-gray-500">
                        Latitude: {{ $attendance->check_out_latitude }}
                    </p>
                    <p class="mt-1 text-sm text-gray-500">
                        Longitude: {{ $attendance->check_out_longitude }}
                    </p>

                    <a target="_blank"
                       rel="noopener"
                       href="https://www.google.com/maps?q={{ $attendance->check_out_latitude }},{{ $attendance->check_out_longitude }}"
                       class="mt-3 inline-block text-sm font-semibold text-[#6259CA] hover:underline">
                        Lihat di Google Maps
                    </a>
                @else
                    <p class="mt-2 text-sm text-gray-400">Data lokasi tidak tersedia.</p>
                @endif
            </div>

        </div>
    </div>

</div>

@endsection
