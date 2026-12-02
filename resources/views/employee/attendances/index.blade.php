@extends('layouts.employee.app')

@section('title', 'My Attendance')

@section('content')

@php
    /*
    * Palet: navy #11152B | ungu #6259CA | bg #F2F4F9 | coral #F16D75 | hijau #22C03C
    */
    $card = 'rounded-2xl bg-white shadow-[0_4px_20px_rgba(17,21,43,0.05)]';

    // Status absensi hari ini
    if (!$attendance) {
        $todayLabel = 'Not Checked In';
        $todayClass = 'bg-[#7B80A0]/15 text-[#5B6082]';
        $todayDot = '#7B80A0';
    } elseif ($attendance->check_out) {
        $todayLabel = 'Completed';
        $todayClass = 'bg-[#22C03C]/10 text-[#1E9E32]';
        $todayDot = '#22C03C';
    } elseif ($attendance->status === 'late') {
        $todayLabel = 'Late - Checked In';
        $todayClass = 'bg-[#F16D75]/10 text-[#E04855]';
        $todayDot = '#F16D75';
    } else {
        $todayLabel = 'Checked In';
        $todayClass = 'bg-[#6259CA]/10 text-[#6259CA]';
        $todayDot = '#6259CA';
    }

    $statusStyles = [
        'present' => 'bg-[#22C03C]/10 text-[#1E9E32]',
        'late' => 'bg-[#F16D75]/10 text-[#E04855]',
        'absent' => 'bg-[#11152B]/10 text-[#11152B]',
        'incomplete' => 'bg-[#7B80A0]/15 text-[#5B6082]',
    ];

    $statusLabels = [
        'present' => 'Present',
        'late' => 'Late',
        'absent' => 'Absent',
        'incomplete' => 'Incomplete',
    ];

    $guidelines = [
        'Check-in dilakukan saat tiba di kantor.',
        'Check-out dilakukan setelah selesai bekerja.',
        'Selfie wajib untuk setiap absensi.',
        'Lokasi harus berada dalam radius kantor.',
        'Pastikan GPS dan kamera aktif.',
    ];

    // Foto absensi hari ini
    $photoCards = [
        [
            'title' => 'Check-in Selfie',
            'time' => $attendance?->check_in?->format('H:i'),
            'photo' => $attendance?->check_in_photo,
            'badge' => 'bg-[#22C03C]/10 text-[#1E9E32]',
            'alt' => 'Foto selfie check-in hari ini',
            'empty' => 'Foto check-in belum tersedia.',
        ],
        [
            'title' => 'Check-out Selfie',
            'time' => $attendance?->check_out?->format('H:i'),
            'photo' => $attendance?->check_out_photo,
            'badge' => 'bg-[#6259CA]/10 text-[#6259CA]',
            'alt' => 'Foto selfie check-out hari ini',
            'empty' => 'Foto check-out belum tersedia.',
        ],
    ];

    $hasPhotos = $attendance && ($attendance->check_in_photo || $attendance->check_out_photo);

    // Timestamp jam kerja (milidetik) untuk progress hari ini
    $workStartTs = $workSchedule
        ? \Carbon\Carbon::parse(now()->toDateString() . ' ' . $workSchedule->start_time, config('app.timezone'))->timestamp * 1000
        : 0;

    $workEndTs = $workSchedule
        ? \Carbon\Carbon::parse(now()->toDateString() . ' ' . $workSchedule->end_time, config('app.timezone'))->timestamp * 1000
        : 0;
@endphp

<div class="space-y-6">

    {{-- ================= HEADER ================= --}}
    <div>
        <h1 class="text-xl font-bold text-[#11152B]">My Attendance</h1>
        <p class="mt-1 text-sm text-[#7B80A0]">
            Kelola kehadiran harian dengan verifikasi lokasi dan foto selfie.
        </p>
    </div>

    {{-- ================= ALERT ================= --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl bg-[#22C03C]/10 px-5 py-4 text-sm font-medium text-[#1E9E32]">
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9" />
                <path d="M8 12.5l2.5 2.5L16 9.5" />
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl bg-[#F16D75]/10 px-5 py-4">
            <div class="flex items-center gap-2 text-sm font-semibold text-[#E04855]">
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                    viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 8v4m0 4h.01" />
                </svg>
                Terjadi kesalahan:
            </div>

            <ul class="mt-2 list-inside list-disc space-y-1 pl-1 text-sm text-[#E04855]/90">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ================= BAR INFO HARI INI ================= --}}
    <div class="{{ $card }} grid grid-cols-1 divide-y divide-[#F2F4F9] md:grid-cols-3 md:divide-x md:divide-y-0">

        {{-- Karyawan --}}
        <div class="flex items-center gap-4 p-5">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#6259CA] to-[#8A82E8] text-lg font-bold text-white shadow-md shadow-[#6259CA]/25">
                {{ strtoupper(substr($employee->full_name, 0, 1)) }}
            </div>

            <div class="min-w-0">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-[#7B80A0]">Employee</p>

                <h3 class="truncate font-bold text-[#11152B]">{{ $employee->full_name }}</h3>

                <span class="mt-0.5 inline-block rounded-md bg-[#6259CA]/10 px-2 py-0.5 text-[11px] font-semibold text-[#6259CA]">
                    {{ $employee->employee_code }}
                </span>
            </div>
        </div>

        {{-- Tanggal & jam --}}
        <div class="flex items-center gap-4 p-5">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#6259CA]/10 text-[#6259CA]">
                <svg class="h-6 w-6" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                    viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 7v5l3 2" />
                </svg>
            </div>

            <div class="min-w-0">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-[#7B80A0]">Today's Date</p>

                <h3 class="truncate font-bold text-[#11152B]">
                    {{ now()->translatedFormat('l, d F Y') }}
                </h3>

                <p class="mt-0.5 text-sm font-semibold tabular-nums text-[#6259CA]" id="liveClock">
                    {{ now()->format('H:i:s') }} WIB
                </p>
            </div>
        </div>

        {{-- Status --}}
        <div class="flex items-center gap-4 p-5">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#22C03C]/10 text-[#22C03C]">
                <svg class="h-6 w-6" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                    viewBox="0 0 24 24">
                    <path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z" />
                    <path d="M8.5 12l2.5 2.5 4.5-5" />
                </svg>
            </div>

            <div class="min-w-0">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-[#7B80A0]">Attendance Status</p>

                <span class="mt-1.5 inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $todayClass }}">
                    <span class="h-1.5 w-1.5 rounded-full" style="background: {{ $todayDot }}"></span>
                    {{ $todayLabel }}
                </span>
            </div>
        </div>
    </div>

    {{-- ================= KONTEN UTAMA (2 KOLOM SEIMBANG) ================= --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- ===== KIRI: FORM + FOTO ===== --}}
        <div class="flex flex-col gap-6 xl:col-span-2">

            {{-- Form absensi --}}
            <div class="{{ $card }} p-6">

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-[#11152B]">
                            {{ $attendance && $attendance->check_in ? 'Check-out Attendance' : 'Check-in Attendance' }}
                        </h2>

                        <p class="mt-1 text-sm text-[#7B80A0]">
                            Ambil selfie dan verifikasi lokasi kantor.
                        </p>
                    </div>

                    @if($attendance && $attendance->check_out)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#22C03C]/10 px-3 py-1 text-xs font-semibold text-[#1E9E32]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#22C03C]"></span>
                            Attendance Complete
                        </span>
                    @endif
                </div>

                @if(!$officeLocation)

                    <div class="mt-6 flex items-start gap-3 rounded-xl bg-[#F16D75]/10 p-4 text-sm text-[#E04855]">
                        <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M12 9v4m0 4h.01M10.3 3.86l-8.1 14A2 2 0 004 21h16a2 2 0 001.8-3.14l-8.1-14a2 2 0 00-3.4 0z" />
                        </svg>
                        Lokasi kantor belum tersedia. Hubungi administrator.
                    </div>

                @elseif($attendance && $attendance->check_out)

                    <div class="mt-6 flex items-center gap-4 rounded-2xl bg-[#22C03C]/10 p-5">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#22C03C] text-white shadow-lg shadow-[#22C03C]/30">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                viewBox="0 0 24 24">
                                <path d="M5 12.5l4.5 4.5L19 7.5" />
                            </svg>
                        </div>

                        <div>
                            <p class="font-semibold text-[#1E9E32]">Absensi hari ini sudah selesai.</p>
                            <p class="mt-0.5 text-sm text-[#7B80A0]">
                                Kamu sudah melakukan check-in dan check-out.
                            </p>
                        </div>
                    </div>

                @else

                    <form
                        id="attendanceForm"
                        action="{{ $attendance ? route('employee.attendances.check-out') : route('employee.attendances.check-in') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="mt-6 space-y-8"
                        data-is-checkout="{{ $attendance ? 'true' : 'false' }}"
                        data-checkout-allowed-at="{{ $attendance && $workSchedule ? $workEndTs : 0 }}">
                        @csrf

                        {{-- LANGKAH 1: SELFIE --}}
                        <div>
                            <div class="mb-3 flex items-center gap-3">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#6259CA] text-xs font-bold text-white">1</span>
                                <label class="text-sm font-bold text-[#11152B]">Selfie Verification</label>
                            </div>

                            <div class="relative overflow-hidden rounded-2xl bg-[#11152B] shadow-[0_10px_30px_rgba(17,21,43,0.18)]">

                                <video
                                    id="cameraPreview"
                                    autoplay
                                    playsinline
                                    muted
                                    class="hidden aspect-[4/3] w-full -scale-x-100 object-cover sm:aspect-video sm:max-h-[380px]">
                                </video>

                                <canvas
                                    id="photoCanvas"
                                    class="hidden aspect-[4/3] w-full object-cover sm:aspect-video sm:max-h-[380px]">
                                </canvas>

                                {{-- Placeholder kamera --}}
                                <div id="cameraPlaceholder"
                                    class="flex aspect-[4/3] flex-col items-center justify-center px-6 text-center sm:aspect-video sm:max-h-[380px]">

                                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-white/10 text-[#A69FFF]">
                                        <svg id="cameraSpinner" class="h-8 w-8 animate-spin"
                                            fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="9"
                                                stroke="currentColor" stroke-width="3"></circle>
                                            <path class="opacity-90" fill="currentColor"
                                                d="M12 3a9 9 0 019 9h-3a6 6 0 00-6-6V3z"></path>
                                        </svg>

                                        <svg id="cameraIcon" class="hidden h-8 w-8"
                                            fill="none" stroke="currentColor" stroke-width="1.6"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            viewBox="0 0 24 24">
                                            <path d="M3 8a2 2 0 012-2h2l2-2h6l2 2h2a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V8z" />
                                            <circle cx="12" cy="13" r="3" />
                                        </svg>
                                    </div>

                                    <p id="cameraPlaceholderTitle" class="mt-4 text-sm font-semibold text-white">
                                        Menyalakan kamera...
                                    </p>

                                    <p id="cameraPlaceholderText" class="mt-1 text-xs text-[#A5A9BD]">
                                        Izinkan akses kamera pada browser untuk mengambil selfie.
                                    </p>

                                    <button type="button" id="startCamera"
                                        class="mt-4 hidden rounded-xl bg-[#6259CA] px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-[#6259CA]/30 transition hover:bg-[#7168D6]">
                                        Coba Lagi
                                    </button>
                                </div>

                                {{-- Panduan wajah --}}
                                <svg id="faceGuide"
                                    class="pointer-events-none absolute inset-0 m-auto hidden h-[80%] w-auto"
                                    viewBox="0 0 200 260" fill="none">
                                    <ellipse cx="100" cy="130" rx="82" ry="112"
                                        stroke="white" stroke-opacity="0.55"
                                        stroke-width="2" stroke-dasharray="8 8" />
                                </svg>

                                {{-- Badge LIVE --}}
                                <span id="liveBadge"
                                    class="absolute left-4 top-4 hidden items-center gap-2 rounded-full bg-black/40 px-3 py-1.5 text-xs font-semibold text-white backdrop-blur">
                                    <span class="relative flex h-2 w-2">
                                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#F16D75] opacity-75"></span>
                                        <span class="relative inline-flex h-2 w-2 rounded-full bg-[#F16D75]"></span>
                                    </span>
                                    LIVE
                                </span>

                                {{-- Badge foto --}}
                                <span id="capturedBadge"
                                    class="absolute left-4 top-4 hidden items-center gap-2 rounded-full bg-[#22C03C] px-3 py-1.5 text-xs font-semibold text-white shadow-lg">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                        stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" viewBox="0 0 24 24">
                                        <path d="M5 12.5l4.5 4.5L19 7.5" />
                                    </svg>
                                    Foto diambil
                                </span>

                                {{-- Kontrol kamera --}}
                                <div id="cameraControls"
                                    class="absolute inset-x-0 bottom-0 hidden items-center justify-center bg-gradient-to-t from-black/60 to-transparent px-4 pb-4 pt-12">

                                    <button type="button" id="capturePhoto" disabled
                                        aria-label="Ambil Selfie"
                                        class="flex h-16 w-16 items-center justify-center rounded-full border-4 border-white/70 bg-white/20 transition hover:scale-105 hover:bg-white/30 disabled:cursor-not-allowed disabled:opacity-40">
                                        <span class="h-11 w-11 rounded-full bg-white shadow-lg"></span>
                                    </button>

                                    <button type="button" id="retakePhoto"
                                        class="hidden items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-[#11152B] shadow-lg transition hover:bg-[#F2F4F9]">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" viewBox="0 0 24 24">
                                            <path d="M3 12a9 9 0 0115.5-6.3L21 8M21 3v5h-5M21 12a9 9 0 01-15.5 6.3L3 16M3 21v-5h5" />
                                        </svg>
                                        Ulangi Foto
                                    </button>
                                </div>
                            </div>

                            <p id="cameraStatus" class="mt-3 text-xs text-[#7B80A0]">
                                Foto selfie wajib diambil sebelum mengirim absensi.
                            </p>

                            <input type="file" name="photo" id="photoInput"
                                accept="image/jpeg,image/png,image/webp"
                                class="hidden" required>
                        </div>

                        {{-- LANGKAH 2: GPS --}}
                        <div>
                            <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#6259CA] text-xs font-bold text-white">2</span>

                                    <div>
                                        <h3 class="text-sm font-bold text-[#11152B]">GPS Verification</h3>
                                        <p class="text-xs text-[#7B80A0]">Lokasi harus berada dalam radius kantor.</p>
                                    </div>
                                </div>

                                <button type="button" id="getLocation"
                                    class="inline-flex items-center gap-2 rounded-xl bg-[#11152B] px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-[#11152B]/20 transition hover:bg-[#202642] disabled:cursor-not-allowed disabled:opacity-60">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" viewBox="0 0 24 24">
                                        <path d="M12 21s7-6.2 7-12a7 7 0 10-14 0c0 5.8 7 12 7 12z" />
                                        <circle cx="12" cy="9" r="2.5" />
                                    </svg>
                                    <span id="getLocationText">Ambil Lokasi</span>
                                </button>
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                                <div class="rounded-xl bg-[#F2F4F9] p-4">
                                    <p class="text-[11px] font-semibold uppercase tracking-wide text-[#7B80A0]">Latitude</p>
                                    <p id="latitudeDisplay" class="mt-1.5 break-all text-sm font-bold text-[#11152B]">-</p>
                                </div>

                                <div class="rounded-xl bg-[#F2F4F9] p-4">
                                    <p class="text-[11px] font-semibold uppercase tracking-wide text-[#7B80A0]">Longitude</p>
                                    <p id="longitudeDisplay" class="mt-1.5 break-all text-sm font-bold text-[#11152B]">-</p>
                                </div>

                                <div class="rounded-xl bg-[#F2F4F9] p-4">
                                    <p class="text-[11px] font-semibold uppercase tracking-wide text-[#7B80A0]">GPS Accuracy</p>
                                    <p id="accuracyDisplay" class="mt-1.5 text-sm font-bold text-[#11152B]">-</p>
                                </div>
                            </div>

                            <p id="locationStatus" class="mt-3 text-xs text-[#7B80A0]">
                                Klik tombol Ambil Lokasi untuk mendapatkan koordinat GPS.
                            </p>

                            <input type="hidden" name="latitude" id="latitudeInput">
                            <input type="hidden" name="longitude" id="longitudeInput">
                            <input type="hidden" name="accuracy" id="accuracyInput">
                        </div>

                        {{-- TOMBOL SUBMIT --}}
                        <div>
                            <div id="checkoutTimeNotice"
                                class="mb-3 hidden rounded-xl p-3 text-center text-xs font-medium">
                            </div>

                            <button type="submit" id="submitAttendance" disabled
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#6259CA] px-6 py-4 text-sm font-bold text-white shadow-lg shadow-[#6259CA]/25 transition hover:bg-[#7168D6] disabled:cursor-not-allowed disabled:opacity-40">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="M5 12.5l4.5 4.5L19 7.5" />
                                </svg>
                                <span id="submitAttendanceText">
                                    {{ $attendance ? 'Submit Check-out' : 'Submit Check-in' }}
                                </span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>

            {{-- Foto absensi hari ini: mengisi sisa tinggi kolom kiri --}}
            <div class="{{ $card }} flex flex-1 flex-col p-6">

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-[#11152B]">Today's Attendance Photos</h2>
                        <p class="mt-1 text-sm text-[#7B80A0]">
                            Foto selfie check-in dan check-out yang tersimpan hari ini.
                        </p>
                    </div>

                    <span class="rounded-full bg-[#6259CA]/10 px-3 py-1.5 text-xs font-semibold text-[#6259CA]">
                        {{ now()->translatedFormat('d F Y') }}
                    </span>
                </div>

                @if($hasPhotos)

                    <div class="mt-5 grid flex-1 grid-cols-1 gap-4 sm:grid-cols-2">
                        @foreach($photoCards as $p)
                            <div class="flex flex-col overflow-hidden rounded-2xl ring-1 ring-[#EEF0F7]">

                                <div class="flex items-center justify-between bg-[#F2F4F9] px-4 py-3">
                                    <div>
                                        <p class="text-sm font-bold text-[#11152B]">{{ $p['title'] }}</p>
                                        <p class="mt-0.5 text-xs tabular-nums text-[#7B80A0]">
                                            {{ $p['time'] ?? 'Waktu tidak tersedia' }}
                                        </p>
                                    </div>

                                    <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $p['badge'] }}">
                                        {{ $p['photo'] ? 'Tersimpan' : 'Belum ada foto' }}
                                    </span>
                                </div>

                                @if($p['photo'])
                                    <a href="{{ asset('storage/' . $p['photo']) }}"
                                        target="_blank" rel="noopener noreferrer"
                                        class="group relative block min-h-[220px] flex-1 overflow-hidden bg-[#11152B]">
                                        <img src="{{ asset('storage/' . $p['photo']) }}"
                                            alt="{{ $p['alt'] }}"
                                            class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                            loading="lazy">

                                        <span class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 rounded-full bg-black/50 px-3 py-1.5 text-[11px] font-semibold text-white opacity-0 backdrop-blur transition group-hover:opacity-100">
                                            Lihat ukuran penuh
                                        </span>
                                    </a>
                                @else
                                    <div class="flex min-h-[220px] flex-1 items-center justify-center bg-[#F2F4F9] px-5 text-center text-sm text-[#7B80A0]">
                                        {{ $p['empty'] }}
                                    </div>
                                @endif

                            </div>
                        @endforeach
                    </div>

                @else

                    <div class="mt-5 flex flex-1 flex-col items-center justify-center rounded-2xl bg-[#F2F4F9] px-5 py-10 text-center">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-[#6259CA] shadow-sm">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M3 8a2 2 0 012-2h2l2-2h6l2 2h2a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V8z"/>
                                <circle cx="12" cy="13" r="3"/>
                            </svg>
                        </div>
                        <p class="mt-4 text-sm font-semibold text-[#11152B]">Belum ada foto absensi hari ini</p>
                        <p class="mt-1 text-xs text-[#7B80A0]">
                            Foto selfie akan muncul di sini setelah kamu melakukan check-in atau check-out.
                        </p>
                    </div>

                @endif
            </div>

        </div>

        {{-- ===== KANAN: PROGRESS + JADWAL + PANDUAN ===== --}}
        <div class="flex flex-col gap-6">

            {{-- Progress jam kerja hari ini --}}
            @if($workSchedule)
                <div id="workProgress"
                    data-start="{{ $workStartTs }}"
                    data-end="{{ $workEndTs }}"
                    class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#6259CA] to-[#7A71DB] p-6 text-white shadow-[0_12px_28px_rgba(98,89,202,0.32)]">

                    <div class="pointer-events-none absolute -right-10 -top-12 h-44 w-44 rounded-full bg-white/10"></div>
                    <div class="pointer-events-none absolute -bottom-14 left-8 h-36 w-36 rounded-full bg-[#F16D75]/30 blur-2xl"></div>

                    <div class="relative">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-xs font-bold uppercase tracking-wider text-white/80">Progress Hari Ini</p>
                            <span id="wpBadge" class="rounded-full bg-white/20 px-2.5 py-1 text-[11px] font-semibold">-</span>
                        </div>

                        <p class="mt-4 text-4xl font-bold leading-none tabular-nums">
                            <span id="wpPercent">0</span><span class="text-xl">%</span>
                        </p>
                        <p id="wpRemaining" class="mt-2 text-sm text-white/80">-</p>

                        <div class="mt-5 h-2.5 w-full overflow-hidden rounded-full bg-white/25">
                            <div id="wpBar" class="h-full rounded-full bg-white transition-all duration-700" style="width: 0%"></div>
                        </div>

                        <div class="mt-2 flex items-center justify-between text-[11px] font-semibold tabular-nums text-white/75">
                            <span>{{ \Carbon\Carbon::parse($workSchedule->start_time)->format('H:i') }}</span>
                            <span>{{ \Carbon\Carbon::parse($workSchedule->end_time)->format('H:i') }}</span>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Jadwal kerja --}}
            <div class="{{ $card }} p-6">
                <h2 class="text-base font-bold text-[#11152B]">Work Schedule</h2>

                @if($workSchedule)
                    <dl class="mt-4 divide-y divide-[#F2F4F9] text-sm">
                        <div class="flex items-center justify-between py-3">
                            <dt class="text-[#7B80A0]">Start Time</dt>
                            <dd class="font-semibold tabular-nums text-[#11152B]">
                                {{ \Carbon\Carbon::parse($workSchedule->start_time)->format('H:i') }}
                            </dd>
                        </div>

                        <div class="flex items-center justify-between py-3">
                            <dt class="text-[#7B80A0]">End Time</dt>
                            <dd class="font-semibold tabular-nums text-[#11152B]">
                                {{ \Carbon\Carbon::parse($workSchedule->end_time)->format('H:i') }}
                            </dd>
                        </div>

                        <div class="flex items-center justify-between py-3">
                            <dt class="text-[#7B80A0]">Working Days</dt>
                            <dd class="font-semibold text-[#11152B]">Monday - Friday</dd>
                        </div>

                        <div class="flex items-center justify-between py-3">
                            <dt class="text-[#7B80A0]">Break Time</dt>
                            <dd class="font-semibold tabular-nums text-[#11152B]">12:00 - 13:00</dd>
                        </div>

                        <div class="flex items-center justify-between py-3">
                            <dt class="text-[#7B80A0]">Late Tolerance</dt>
                            <dd class="font-semibold text-[#11152B]">
                                {{ $workSchedule->late_tolerance }} minutes
                            </dd>
                        </div>
                    </dl>
                @else
                    <p class="mt-4 rounded-xl bg-[#F16D75]/10 p-4 text-sm text-[#E04855]">
                        Konfigurasi jam kerja belum tersedia.
                    </p>
                @endif
            </div>

            {{-- Panduan: mengisi sisa tinggi kolom kanan --}}
            <div class="{{ $card }} flex flex-1 flex-col p-6">
                <h2 class="text-base font-bold text-[#11152B]">Attendance Guidelines</h2>

                <ul class="mt-4 flex flex-1 flex-col justify-between gap-3">
                    @foreach ($guidelines as $g)
                        <li class="flex items-start gap-3 text-sm text-[#7B80A0]">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#22C03C]/15 text-[#1E9E32]">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor"
                                    stroke-width="3" stroke-linecap="round"
                                    stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="M5 12.5l4.5 4.5L19 7.5" />
                                </svg>
                            </span>
                            {{ $g }}
                        </li>
                    @endforeach
                </ul>
            </div>

        </div>
    </div>

    {{-- ================= RIWAYAT ABSENSI ================= --}}
    <div class="{{ $card }} p-6">

        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-base font-bold text-[#11152B]">Attendance History</h2>

                <p class="mt-1 text-sm text-[#7B80A0]">
                    Menampilkan 5 catatan absensi terakhir.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <div class="flex items-center gap-2 text-xs font-medium text-[#7B80A0]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                    5 Latest Records
                </div>

                <a href="{{ route('employee.attendances.history') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-[#6259CA] px-4 py-2.5 text-xs font-semibold text-white shadow-lg shadow-[#6259CA]/20 transition hover:bg-[#7168D6]">
                    Lihat Semua Riwayat
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        viewBox="0 0 24 24">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </a>
            </div>
        </div>

        <div class="mt-5 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-[#F2F4F9] text-xs uppercase tracking-wide text-[#7B80A0]">
                        <th class="rounded-l-xl px-4 py-3 font-semibold">Date</th>
                        <th class="px-4 py-3 font-semibold">Check-in</th>
                        <th class="px-4 py-3 font-semibold">Check-out</th>
                        <th class="px-4 py-3 font-semibold">Duration</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="rounded-r-xl px-4 py-3 text-center font-semibold">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#F2F4F9]">
                    @forelse($recentAttendances as $item)
                        <tr class="transition-colors hover:bg-[#F2F4F9]/50">

                            <td class="whitespace-nowrap px-4 py-3.5 font-semibold text-[#11152B]">
                                {{ $item->attendance_date->format('d M Y') }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3.5 text-[#7B80A0]">
                                {{ $item->check_in?->format('H:i') ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3.5 text-[#7B80A0]">
                                {{ $item->check_out?->format('H:i') ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3.5 text-[#7B80A0]">
                                @if($item->work_duration !== null)
                                    {{ intdiv($item->work_duration, 60) }} jam
                                    {{ $item->work_duration % 60 }} menit
                                @else
                                    -
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-4 py-3.5">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$item->status] ?? 'bg-[#7B80A0]/15 text-[#5B6082]' }}">
                                    {{ $statusLabels[$item->status] ?? ucfirst($item->status) }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-4 py-3.5 text-center">
                                <a href="{{ route('employee.attendances.history-detail', $item->id) }}"
                                    class="inline-flex items-center gap-2 rounded-lg bg-[#6259CA]/10 px-3 py-2 text-xs font-semibold text-[#6259CA] transition hover:bg-[#6259CA] hover:text-white">
                                    View Detail
                                    <svg class="h-3.5 w-3.5" fill="none"
                                        stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        viewBox="0 0 24 24">
                                        <path d="M5 12h14M13 6l6 6-6 6" />
                                    </svg>
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-sm text-[#7B80A0]">
                                Belum ada riwayat absensi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- ================= CAMERA, GPS & PROGRESS SCRIPTS ================= --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ---------- Jam digital ----------
        const clock = document.getElementById('liveClock');

        if (clock) {
            setInterval(function() {
                clock.textContent = new Date().toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false,
                    timeZone: 'Asia/Jakarta'
                }) + ' WIB';
            }, 1000);
        }

        // ---------- Progress jam kerja hari ini ----------
        const workProgress = document.getElementById('workProgress');

        if (workProgress) {
            const startAt = Number(workProgress.dataset.start || 0);
            const endAt = Number(workProgress.dataset.end || 0);

            const wpBar = document.getElementById('wpBar');
            const wpPercent = document.getElementById('wpPercent');
            const wpRemaining = document.getElementById('wpRemaining');
            const wpBadge = document.getElementById('wpBadge');

            const formatDuration = function(ms) {
                const totalMinutes = Math.max(0, Math.ceil(ms / 60000));
                const hours = Math.floor(totalMinutes / 60);
                const minutes = totalMinutes % 60;

                if (hours > 0 && minutes > 0) return hours + ' jam ' + minutes + ' menit';
                if (hours > 0) return hours + ' jam';
                return minutes + ' menit';
            };

            const renderProgress = function() {
                if (!startAt || !endAt || endAt <= startAt) return;

                const now = Date.now();
                const percent = Math.min(100, Math.max(0, ((now - startAt) / (endAt - startAt)) * 100));

                wpBar.style.width = percent + '%';
                wpPercent.textContent = Math.round(percent);

                if (now < startAt) {
                    wpBadge.textContent = 'Belum Mulai';
                    wpRemaining.textContent = 'Jam kerja dimulai dalam ' + formatDuration(startAt - now);
                } else if (now >= endAt) {
                    wpBadge.textContent = 'Selesai';
                    wpRemaining.textContent = 'Jam kerja hari ini sudah selesai.';
                } else {
                    wpBadge.textContent = 'Berjalan';
                    wpRemaining.textContent = 'Sisa ' + formatDuration(endAt - now) + ' menuju jam pulang';
                }
            };

            renderProgress();
            setInterval(renderProgress, 30000);
        }

        // ---------- Kamera & GPS ----------
        const video = document.getElementById('cameraPreview');
        const canvas = document.getElementById('photoCanvas');
        const placeholder = document.getElementById('cameraPlaceholder');
        const placeholderTitle = document.getElementById('cameraPlaceholderTitle');
        const placeholderText = document.getElementById('cameraPlaceholderText');
        const cameraSpinner = document.getElementById('cameraSpinner');
        const cameraIcon = document.getElementById('cameraIcon');
        const faceGuide = document.getElementById('faceGuide');
        const liveBadge = document.getElementById('liveBadge');
        const capturedBadge = document.getElementById('capturedBadge');
        const cameraControls = document.getElementById('cameraControls');

        const startCameraButton = document.getElementById('startCamera');
        const captureButton = document.getElementById('capturePhoto');
        const retakeButton = document.getElementById('retakePhoto');

        const photoInput = document.getElementById('photoInput');
        const cameraStatus = document.getElementById('cameraStatus');

        const locationButton = document.getElementById('getLocation');
        const locationButtonText = document.getElementById('getLocationText');
        const locationStatus = document.getElementById('locationStatus');

        const submitButton = document.getElementById('submitAttendance');
        const submitButtonText = document.getElementById('submitAttendanceText');
        const form = document.getElementById('attendanceForm');

        if (!form) return;

        let cameraStream = null;
        let photoReady = false;
        let locationReady = false;

        const isCheckout = form.dataset.isCheckout === 'true';

        const checkoutAllowedAt = Number(
            form.dataset.checkoutAllowedAt || 0
        );

        let checkoutTimeReady = !isCheckout || Date.now() >= checkoutAllowedAt;

        const checkoutNotice = document.getElementById('checkoutTimeNotice');

        function updateSubmitButton() {
            submitButton.disabled = !(
                photoReady &&
                locationReady &&
                checkoutTimeReady
            );
        }

        function updateCheckoutAvailability() {
            if (!isCheckout) return;

            checkoutTimeReady = checkoutAllowedAt > 0 &&
                Date.now() >= checkoutAllowedAt;

            if (checkoutNotice) {
                checkoutNotice.classList.remove('hidden');

                if (checkoutTimeReady) {
                    checkoutNotice.className =
                        'mb-3 rounded-xl bg-[#22C03C]/10 p-3 text-center text-xs font-medium text-[#1E9E32]';

                    checkoutNotice.textContent =
                        'Jam pulang sudah tercapai. Kamu dapat melakukan check-out.';
                } else {
                    checkoutNotice.className =
                        'mb-3 rounded-xl bg-[#F16D75]/10 p-3 text-center text-xs font-medium text-[#E04855]';

                    checkoutNotice.textContent =
                        'Check-out belum tersedia. Tunggu hingga jam pulang perusahaan.';
                }
            }

            updateSubmitButton();
        }

        updateCheckoutAvailability();
        setInterval(updateCheckoutAvailability, 1000);

        function showLive() {
            video.classList.remove('hidden');
            canvas.classList.add('hidden');
            placeholder.classList.add('hidden');

            faceGuide.classList.remove('hidden');

            liveBadge.classList.remove('hidden');
            liveBadge.classList.add('inline-flex');
            capturedBadge.classList.add('hidden');
            capturedBadge.classList.remove('inline-flex');

            cameraControls.classList.remove('hidden');
            cameraControls.classList.add('flex');
        }

        function showCaptured() {
            video.classList.add('hidden');
            canvas.classList.remove('hidden');
            placeholder.classList.add('hidden');

            faceGuide.classList.add('hidden');

            liveBadge.classList.add('hidden');
            liveBadge.classList.remove('inline-flex');
            capturedBadge.classList.remove('hidden');
            capturedBadge.classList.add('inline-flex');
        }

        function showCameraError(message) {
            video.classList.add('hidden');
            canvas.classList.add('hidden');
            placeholder.classList.remove('hidden');

            faceGuide.classList.add('hidden');
            liveBadge.classList.add('hidden');
            liveBadge.classList.remove('inline-flex');
            cameraControls.classList.add('hidden');
            cameraControls.classList.remove('flex');

            cameraSpinner.classList.add('hidden');
            cameraIcon.classList.remove('hidden');

            placeholderTitle.textContent = 'Kamera tidak dapat diakses';
            placeholderText.textContent = message;

            startCameraButton.classList.remove('hidden');
            startCameraButton.disabled = false;

            cameraStatus.textContent = 'Gagal mengakses kamera: ' + message;
        }

        async function startCamera() {
            startCameraButton.classList.add('hidden');
            startCameraButton.disabled = true;

            cameraSpinner.classList.remove('hidden');
            cameraIcon.classList.add('hidden');
            placeholderTitle.textContent = 'Menyalakan kamera...';
            placeholderText.textContent = 'Izinkan akses kamera pada browser untuk mengambil selfie.';

            try {
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    throw new Error('Browser tidak mendukung akses kamera atau halaman belum menggunakan HTTPS.');
                }

                if (cameraStream) {
                    cameraStream.getTracks().forEach(track => track.stop());
                    cameraStream = null;
                }

                cameraStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: 'user',
                        width: {
                            ideal: 1280
                        },
                        height: {
                            ideal: 720
                        }
                    },
                    audio: false
                });

                video.srcObject = cameraStream;
                await video.play();

                showLive();

                captureButton.disabled = false;
                captureButton.classList.remove('hidden');
                retakeButton.classList.add('hidden');
                retakeButton.classList.remove('inline-flex');

                cameraStatus.textContent = 'Kamera aktif. Posisikan wajah di dalam bingkai, lalu ambil selfie.';

            } catch (error) {
                showCameraError(error.message || 'Terjadi kesalahan saat menyalakan kamera.');
            }
        }

        startCameraButton.addEventListener('click', startCamera);
        startCamera();

        let captureInProgress = false;

        captureButton.addEventListener('click', function() {
            if (captureInProgress) return;

            if (!cameraStream || !video.videoWidth || !video.videoHeight) {
                cameraStatus.textContent = 'Kamera belum siap. Mohon tunggu sebentar.';
                return;
            }

            captureInProgress = true;
            captureButton.disabled = true;
            cameraStatus.textContent = 'Sedang mengambil foto...';

            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;

            const context = canvas.getContext('2d');

            context.save();
            context.translate(canvas.width, 0);
            context.scale(-1, 1);
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            context.restore();

            canvas.toBlob(function(blob) {
                captureInProgress = false;
                captureButton.disabled = false;

                if (!blob) {
                    cameraStatus.textContent = 'Gagal mengambil foto. Silakan coba lagi.';
                    return;
                }

                const photoFile = new File(
                    [blob],
                    'attendance-selfie.jpg', {
                        type: 'image/jpeg'
                    }
                );

                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(photoFile);
                photoInput.files = dataTransfer.files;

                photoReady = true;

                showCaptured();

                captureButton.classList.add('hidden');
                retakeButton.classList.remove('hidden');
                retakeButton.classList.add('inline-flex');

                cameraStatus.textContent = 'Selfie berhasil diambil. Periksa hasil foto sebelum mengirim absensi.';
                updateSubmitButton();

            }, 'image/jpeg', 0.85);
        });

        retakeButton.addEventListener('click', function() {
            photoInput.value = '';
            photoReady = false;

            showLive();

            captureButton.classList.remove('hidden');
            captureButton.disabled = false;
            retakeButton.classList.add('hidden');
            retakeButton.classList.remove('inline-flex');

            cameraStatus.textContent = 'Silakan ambil ulang selfie.';

            updateSubmitButton();
        });

        // Ambil lokasi GPS
        locationButton.addEventListener('click', function() {
            if (!navigator.geolocation) {
                locationStatus.textContent = 'Browser tidak mendukung GPS.';
                return;
            }

            locationButton.disabled = true;
            locationButtonText.textContent = 'Mengambil lokasi...';

            locationStatus.textContent = 'Sedang mendapatkan koordinat GPS...';

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const latitude = position.coords.latitude;
                    const longitude = position.coords.longitude;
                    const accuracy = position.coords.accuracy;

                    document.getElementById('latitudeInput').value = latitude;
                    document.getElementById('longitudeInput').value = longitude;
                    document.getElementById('accuracyInput').value = accuracy;

                    document.getElementById('latitudeDisplay').textContent =
                        latitude.toFixed(7);

                    document.getElementById('longitudeDisplay').textContent =
                        longitude.toFixed(7);

                    document.getElementById('accuracyDisplay').textContent =
                        Math.round(accuracy) + ' meter';

                    if (accuracy > 200) {
                        locationReady = false;
                        locationStatus.textContent =
                            'Akurasi GPS terlalu rendah. Coba ambil lokasi kembali.';
                    } else {
                        locationReady = true;
                        locationStatus.textContent =
                            'Koordinat berhasil didapatkan. Validasi radius kantor dilakukan saat submit.';
                    }

                    locationButton.disabled = false;
                    locationButtonText.textContent = 'Ambil Ulang Lokasi';

                    updateSubmitButton();
                },

                function(error) {
                    locationReady = false;

                    const messages = {
                        1: 'Izin lokasi ditolak. Aktifkan izin lokasi pada browser.',
                        2: 'Lokasi tidak tersedia. Periksa GPS perangkat.',
                        3: 'Pengambilan lokasi timeout. Silakan coba lagi.'
                    };

                    locationStatus.textContent =
                        messages[error.code] || 'Gagal mendapatkan lokasi GPS.';

                    locationButton.disabled = false;
                    locationButtonText.textContent = 'Coba Lagi';

                    updateSubmitButton();
                },

                {
                    enableHighAccuracy: true,
                    timeout: 20000,
                    maximumAge: 0
                }
            );
        });

        // Konfirmasi sebelum submit
        form.addEventListener('submit', function(event) {
            if (!photoReady || !locationReady || !checkoutTimeReady) {
                event.preventDefault();
                alert('Pastikan selfie, lokasi GPS, dan waktu check-out sudah memenuhi ketentuan.');
                return;
            }

            const confirmed = confirm(
                'Apakah kamu yakin ingin mengirim absensi?'
            );

            if (!confirmed) {
                event.preventDefault();
                return;
            }

            submitButton.disabled = true;
            submitButtonText.textContent = 'Memproses Absensi...';
        });

        // Matikan kamera ketika halaman ditinggalkan
        function stopCamera() {
            if (cameraStream) {
                cameraStream.getTracks().forEach(track => track.stop());
            }
        }

        window.addEventListener('beforeunload', stopCamera);
        window.addEventListener('pagehide', stopCamera);
    });
</script>
@endsection