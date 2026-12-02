@extends('layouts.employee.app')

@section('title', 'Dashboard Karyawan')
@section('page-title', 'Dashboard Saya')

@section('content')

@php
    /*
     * Palet: navy #11152B | ungu #6259CA | bg #F2F4F9 | coral #F16D75 | hijau #22C03C
     */
    $card = 'rounded-2xl bg-white shadow-[0_4px_20px_rgba(17,21,43,0.05)]';

    // Sisa cuti: bilangan bulat tampil tanpa desimal (7), pecahan tampil seperlunya (7,5)
    $leaveDaysText = rtrim(rtrim(number_format((float) $remainingLeaveDays, 2, ',', '.'), '0'), ',');

    // Absensi hari ini
    $todayAttendance = $employee
        ? \App\Models\Attendance::where('employee_id', $employee->id)
            ->whereDate('attendance_date', today())
            ->first()
        : null;

    // Status karyawan
    if (!$employee) {
        $statusText = 'Belum Terhubung'; $statusClass = 'bg-[#F16D75]/10 text-[#E04855]'; $statusDot = '#F16D75';
    } elseif ($employee->employment_status === 'active') {
        $statusText = 'Aktif'; $statusClass = 'bg-[#22C03C]/10 text-[#1E9E32]'; $statusDot = '#22C03C';
    } elseif ($employee->employment_status === 'inactive') {
        $statusText = 'Tidak Aktif'; $statusClass = 'bg-[#7B80A0]/15 text-[#5B6082]'; $statusDot = '#7B80A0';
    } elseif ($employee->employment_status === 'resigned') {
        $statusText = 'Resign'; $statusClass = 'bg-[#6259CA]/10 text-[#6259CA]'; $statusDot = '#6259CA';
    } else {
        $statusText = 'Diberhentikan'; $statusClass = 'bg-[#F16D75]/10 text-[#E04855]'; $statusDot = '#F16D75';
    }

    // Pengingat absensi
    if (!$employee) {
        $reminder = ['Data kehadiran belum tersedia.', 'Hubungi HR untuk menghubungkan akun dengan profil karyawan.'];
    } elseif (!$todayAttendance?->check_in) {
        $reminder = ['Jangan lupa melakukan absensi!', 'Pastikan Anda melakukan absensi masuk sesuai jadwal kerja.'];
    } elseif (!$todayAttendance?->check_out) {
        $reminder = ['Anda sudah melakukan absensi masuk.', 'Jangan lupa melakukan absensi pulang setelah jam kerja selesai.'];
    } else {
        $reminder = ['Absensi hari ini sudah lengkap.', 'Terima kasih telah menyelesaikan absensi hari ini.'];
    }
@endphp

<div class="space-y-6">

    {{-- ================= HEADER ================= --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-xl font-bold text-[#11152B]">
                Selamat datang, {{ auth()->user()->name }}!
            </h1>
            <p class="mt-1 text-sm text-[#7B80A0]">
                Berikut ringkasan aktivitas dan informasi kepegawaian Anda.
            </p>
        </div>

        <div class="{{ $card }} flex w-fit items-center gap-2.5 px-4 py-2.5 text-sm font-medium text-[#11152B]">
            <svg class="h-4 w-4 text-[#6259CA]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>
            </svg>
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>


    {{-- ================= PERINGATAN PROFIL ================= --}}
    @if (!$employee)
        <div class="flex items-start gap-3 rounded-2xl bg-[#F16D75]/10 p-5">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#F16D75]/15 text-[#E04855]">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M12 9v4m0 4h.01M10.3 3.86l-8.1 14A2 2 0 004 21h16a2 2 0 001.8-3.14l-8.1-14a2 2 0 00-3.4 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-[#E04855]">Profil Karyawan Belum Terhubung</h3>
                <p class="mt-1 text-sm leading-relaxed text-[#7B80A0]">
                    Akun Anda sudah terdaftar, tetapi belum terhubung dengan data karyawan perusahaan.
                    Silakan hubungi administrator atau bagian HR untuk menghubungkan akun Anda.
                </p>
            </div>
        </div>
    @endif


    {{-- ================= STATISTIK ================= --}}
    @php
        $statusTo = ['#22C03C' => '#5EDB74', '#7B80A0' => '#A5A9BD', '#6259CA' => '#8A82E8', '#F16D75' => '#FF9AA0'];

        $statCards = [
            [
                'solid'   => true,
                'label'   => 'Kehadiran Bulan Ini',
                'value'   => number_format($presentDays),
                'unit'    => 'Hari',
                'caption' => 'dari ' . number_format($totalAttendanceDays) . ' catatan kehadiran',
                'color'   => '#6259CA', 'to' => '#8A82E8',
                'icon'    => '<circle cx="12" cy="12" r="9"/><path d="M8.5 12.5l2.5 2.5 4.5-5"/>',
            ],
            [
                'label'   => 'Sisa Cuti',
                'value'   => $leaveDaysText,
                'unit'    => 'Hari',
                'caption' => 'Saldo cuti tahun ' . now()->year,
                'color'   => '#8A82E8', 'to' => '#A69FFF',
                'icon'    => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M9 15.5l2 2 4-4"/>',
            ],
            [
                'label'   => 'Pengajuan Cuti',
                'value'   => number_format($pendingLeaveRequests),
                'unit'    => 'Pengajuan',
                'caption' => 'Menunggu persetujuan',
                'captionClass' => 'text-[#E04855]',
                'color'   => '#F16D75', 'to' => '#FF9AA0',
                'icon'    => '<path d="M8 3h8l4 4v13a1 1 0 01-1 1H5a1 1 0 01-1-1V4a1 1 0 011-1h3z"/><path d="M8 12h8M8 16h5"/>',
            ],
            [
                'label'   => 'Status Karyawan',
                'pill'    => $statusText,
                'caption' => 'Status kepegawaian',
                'color'   => $statusDot, 'to' => $statusTo[$statusDot] ?? '#A5A9BD',
                'icon'    => '<path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
            ],
        ];
    @endphp

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($statCards as $c)
            @php $solid = !empty($c['solid']); @endphp

            <div class="group relative overflow-hidden rounded-2xl p-5 transition duration-300 hover:-translate-y-1
                {{ $solid
                    ? 'text-white shadow-[0_12px_28px_rgba(98,89,202,0.32)]'
                    : 'bg-white shadow-[0_4px_20px_rgba(17,21,43,0.05)] hover:shadow-[0_14px_32px_rgba(17,21,43,0.10)]' }}"
                style="{{ $solid
                    ? 'background: linear-gradient(135deg, #6259CA, #7A71DB)'
                    : 'background-image: linear-gradient(135deg, ' . $c['color'] . '1A, #ffffff 62%)' }}">

                {{-- ikon besar sebagai watermark --}}
                <svg class="pointer-events-none absolute -bottom-5 -right-4 h-32 w-32 transition duration-500 group-hover:-rotate-6 group-hover:scale-110"
                    style="color: {{ $solid ? '#ffffff' : $c['color'] }}; opacity: {{ $solid ? '0.12' : '0.10' }}"
                    fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    {!! $c['icon'] !!}
                </svg>

                <div class="relative">

                    {{-- ikon utama --}}
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl text-white"
                            style="{{ $solid
                                ? 'background: rgba(255,255,255,0.18)'
                                : 'background: linear-gradient(135deg, ' . $c['color'] . ', ' . $c['to'] . '); box-shadow: 0 8px 18px ' . $c['color'] . '55' }}">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                {!! $c['icon'] !!}
                            </svg>
                        </div>

                        <p class="text-xs font-bold uppercase leading-snug tracking-wide {{ $solid ? 'text-white/85' : 'text-[#7B80A0]' }}">
                            {{ $c['label'] }}
                        </p>
                    </div>

                    {{-- nilai --}}
                    @if (isset($c['pill']))
                        <span class="mt-5 inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-lg font-bold {{ $statusClass }}">
                            <span class="h-2 w-2 rounded-full" style="background: {{ $statusDot }}"></span>
                            {{ $c['pill'] }}
                        </span>
                    @else
                        <h3 class="mt-5 text-4xl font-bold leading-none {{ $solid ? '' : 'text-[#11152B]' }}">
                            {{ $c['value'] }}
                            <span class="ml-0.5 text-base font-semibold {{ $solid ? 'text-white/80' : 'text-[#7B80A0]' }}">{{ $c['unit'] }}</span>
                        </h3>
                    @endif

                    <p class="mt-3 text-xs {{ $solid ? 'text-white/75' : ($c['captionClass'] ?? 'text-[#7B80A0]') }}">
                        {{ $c['caption'] }}
                    </p>

                </div>
            </div>
        @endforeach
    </div>


    {{-- ================= ABSENSI + AKUN ================= --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- Informasi Kehadiran --}}
        <div class="{{ $card }} p-6 xl:col-span-2">

            <h3 class="text-base font-bold text-[#11152B]">Informasi Kehadiran</h3>
            <p class="mt-1 text-sm text-[#7B80A0]">Ringkasan aktivitas absensi hari ini.</p>

            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">

                {{-- Jam Masuk --}}
                <div class="rounded-2xl bg-[#F2F4F9] p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wide text-[#7B80A0]">Jam Masuk</p>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-[#6259CA] shadow-sm">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/>
                            </svg>
                        </div>
                    </div>

                    <h3 class="mt-3 text-3xl font-bold leading-none text-[#11152B]">
                        {{ $todayAttendance?->check_in
                            ? \Carbon\Carbon::parse($todayAttendance->check_in)->format('H:i')
                            : '--:--' }}
                    </h3>

                    @if ($todayAttendance?->check_in)
                        <span class="mt-3 inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold
                            {{ $todayAttendance->status === 'late' ? 'bg-[#F16D75]/10 text-[#E04855]' : 'bg-[#22C03C]/10 text-[#1E9E32]' }}">
                            <span class="h-1.5 w-1.5 rounded-full" style="background: {{ $todayAttendance->status === 'late' ? '#F16D75' : '#22C03C' }}"></span>
                            {{ $todayAttendance->status === 'late' ? 'Terlambat' : 'Tepat Waktu' }}
                        </span>
                    @else
                        <span class="mt-3 inline-flex rounded-full bg-[#7B80A0]/15 px-3 py-1 text-xs font-semibold text-[#5B6082]">
                            Belum Absen
                        </span>
                    @endif
                </div>

                {{-- Jam Pulang --}}
                <div class="rounded-2xl bg-[#F2F4F9] p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wide text-[#7B80A0]">Jam Pulang</p>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-[#F16D75] shadow-sm">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/>
                            </svg>
                        </div>
                    </div>

                    <h3 class="mt-3 text-3xl font-bold leading-none text-[#11152B]">
                        {{ $todayAttendance?->check_out
                            ? \Carbon\Carbon::parse($todayAttendance->check_out)->format('H:i')
                            : '--:--' }}
                    </h3>

                    @if ($todayAttendance?->check_out)
                        <span class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-[#22C03C]/10 px-3 py-1 text-xs font-semibold text-[#1E9E32]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#22C03C]"></span>
                            Sudah Absen Pulang
                        </span>
                    @else
                        <span class="mt-3 inline-flex rounded-full bg-[#7B80A0]/15 px-3 py-1 text-xs font-semibold text-[#5B6082]">
                            Belum Absen Pulang
                        </span>
                    @endif
                </div>

            </div>

            {{-- Pengingat --}}
            <div class="mt-4 flex items-start gap-3 rounded-2xl bg-[#6259CA]/10 p-4">
                <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#6259CA] text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-[#11152B]">{{ $reminder[0] }}</p>
                    <p class="mt-0.5 text-xs text-[#7B80A0]">{{ $reminder[1] }}</p>
                </div>
            </div>

        </div>


        {{-- Informasi Akun --}}
        <div class="{{ $card }} p-6">

            <h3 class="text-base font-bold text-[#11152B]">Informasi Akun</h3>
            <p class="mt-1 text-sm text-[#7B80A0]">Informasi akun pengguna.</p>

            <div class="mt-6 flex flex-col items-center">
                <div class="flex h-20 w-20 items-center justify-center rounded-full bg-gradient-to-br from-[#6259CA] to-[#8A82E8] text-3xl font-bold text-white shadow-lg shadow-[#6259CA]/25">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <h4 class="mt-4 text-center font-bold text-[#11152B]">{{ auth()->user()->name }}</h4>
                <p class="mt-1 break-all text-center text-xs text-[#7B80A0]">{{ auth()->user()->email }}</p>
            </div>

            <dl class="mt-6 divide-y divide-[#F2F4F9] border-t border-[#F2F4F9] text-sm">
                <div class="flex items-center justify-between py-3">
                    <dt class="text-[#7B80A0]">Role</dt>
                    <dd class="font-semibold text-[#11152B]">Karyawan</dd>
                </div>

                <div class="flex items-center justify-between py-3">
                    <dt class="text-[#7B80A0]">Akun</dt>
                    <dd>
                        @if (auth()->user()->is_active)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#22C03C]/10 px-2.5 py-0.5 text-xs font-semibold text-[#1E9E32]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#22C03C]"></span> Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F16D75]/10 px-2.5 py-0.5 text-xs font-semibold text-[#E04855]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#F16D75]"></span> Nonaktif
                            </span>
                        @endif
                    </dd>
                </div>

                @if ($employee)
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-[#7B80A0]">Kode Karyawan</dt>
                        <dd class="rounded-md bg-[#6259CA]/10 px-2 py-0.5 text-xs font-semibold text-[#6259CA]">{{ $employee->employee_code }}</dd>
                    </div>

                    <div class="flex items-center justify-between gap-3 py-3">
                        <dt class="shrink-0 text-[#7B80A0]">Departemen</dt>
                        <dd class="truncate text-right font-semibold text-[#11152B]">{{ $employee->department?->name ?? '-' }}</dd>
                    </div>

                    <div class="flex items-center justify-between gap-3 py-3">
                        <dt class="shrink-0 text-[#7B80A0]">Jabatan</dt>
                        <dd class="truncate text-right font-semibold text-[#11152B]">{{ $employee->position?->name ?? '-' }}</dd>
                    </div>
                @endif
            </dl>

        </div>

    </div>


    {{-- ================= RIWAYAT KEHADIRAN + PENGGAJIAN ================= --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- Riwayat Kehadiran --}}
        <div class="{{ $card }} p-6 xl:col-span-2">

            <h3 class="text-base font-bold text-[#11152B]">Riwayat Kehadiran</h3>
            <p class="mt-1 text-sm text-[#7B80A0]">Lima catatan kehadiran terakhir Anda.</p>

            <div class="mt-5 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-[#F2F4F9] text-xs uppercase tracking-wide text-[#7B80A0]">
                            <th class="rounded-l-xl px-4 py-3 font-semibold">Tanggal</th>
                            <th class="px-4 py-3 font-semibold">Jam Masuk</th>
                            <th class="px-4 py-3 font-semibold">Jam Pulang</th>
                            <th class="rounded-r-xl px-4 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#F2F4F9]">
                        @forelse ($recentAttendances as $attendance)
                            <tr class="transition-colors hover:bg-[#F2F4F9]/50">

                                <td class="whitespace-nowrap px-4 py-3.5 font-semibold text-[#11152B]">
                                    {{ \Carbon\Carbon::parse($attendance->attendance_date)->translatedFormat('d F Y') }}
                                </td>

                                <td class="px-4 py-3.5 text-[#7B80A0]">
                                    {{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : '--:--' }}
                                </td>

                                <td class="px-4 py-3.5 text-[#7B80A0]">
                                    {{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : '--:--' }}
                                </td>

                                <td class="px-4 py-3.5">
                                    @if ($attendance->status === 'present')
                                        <span class="rounded-full bg-[#22C03C]/10 px-3 py-1 text-xs font-semibold text-[#1E9E32]">Hadir</span>
                                    @elseif ($attendance->status === 'late')
                                        <span class="rounded-full bg-[#F16D75]/10 px-3 py-1 text-xs font-semibold text-[#E04855]">Terlambat</span>
                                    @elseif ($attendance->status === 'absent')
                                        <span class="rounded-full bg-[#11152B]/10 px-3 py-1 text-xs font-semibold text-[#11152B]">Tidak Hadir</span>
                                    @else
                                        <span class="rounded-full bg-[#7B80A0]/15 px-3 py-1 text-xs font-semibold text-[#5B6082]">Belum Lengkap</span>
                                    @endif
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-sm text-[#7B80A0]">
                                    Belum ada riwayat kehadiran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>


        {{-- Informasi Penggajian --}}
        <div class="{{ $card }} flex flex-col p-6">

            <h3 class="text-base font-bold text-[#11152B]">Informasi Penggajian</h3>
            <p class="mt-1 text-sm text-[#7B80A0]">Informasi penggajian terakhir Anda.</p>

            @if ($latestPayroll)

                <div class="mt-6 rounded-2xl bg-gradient-to-br from-[#6259CA] to-[#7A71DB] p-5 text-white shadow-[0_10px_24px_rgba(98,89,202,0.25)]">
                    <p class="text-xs font-semibold uppercase tracking-wide text-white/75">Gaji Bersih</p>
                    <p class="mt-2 text-2xl font-bold leading-none">
                        Rp {{ number_format((float) $latestPayroll->net_salary, 0, ',', '.') }}
                    </p>
                </div>

                <dl class="mt-5 divide-y divide-[#F2F4F9] text-sm">
                    <div class="flex items-center justify-between gap-3 py-3">
                        <dt class="text-[#7B80A0]">Periode</dt>
                        <dd class="truncate text-right font-semibold text-[#11152B]">{{ $latestPayroll->payrollPeriod?->name ?? '-' }}</dd>
                    </div>

                    <div class="flex items-center justify-between py-3">
                        <dt class="text-[#7B80A0]">Status</dt>
                        <dd class="rounded-full bg-[#6259CA]/10 px-3 py-1 text-xs font-semibold text-[#6259CA]">
                            {{ ucfirst($latestPayroll->status) }}
                        </dd>
                    </div>
                </dl>

            @else

                <div class="mt-6 flex flex-1 flex-col items-center justify-center rounded-2xl bg-[#F2F4F9] p-6 text-center">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-[#6259CA] shadow-sm">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M12 2v20m5-16H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
                        </svg>
                    </div>
                    <p class="mt-3 text-sm text-[#7B80A0]">Belum ada informasi penggajian yang tersedia.</p>
                </div>

            @endif

            @if ($employee)
                <a href="{{ route('employee.payslips.index') }}"
                    class="mt-5 inline-flex items-center justify-center gap-2 rounded-xl bg-[#6259CA]/10 px-5 py-3 text-sm font-semibold text-[#6259CA] transition hover:bg-[#6259CA] hover:text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M6 3h9l4 4v14H6a2 2 0 01-2-2V5a2 2 0 012-2z"/><path d="M14 3v5h5M8 12h8M8 16h8"/>
                    </svg>
                    Lihat Semua Slip Gaji
                </a>
            @endif

        </div>

    </div>

</div>

@endsection