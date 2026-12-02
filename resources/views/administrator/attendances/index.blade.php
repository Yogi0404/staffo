@extends('layouts.administrator.app')

@section('title', 'Attendance Monitoring')
@section('page-title', 'Attendance Monitoring')

@section('content')

@php
    /*
     * Palet: navy #11152B | ungu #6259CA | bg #F2F4F9 | coral #F16D75 | hijau #22C03C
     * Tambahan satu warna hangat (#F59E0B) khusus status "Terlambat".
     */
    $card = 'rounded-2xl bg-white shadow-[0_4px_20px_rgba(17,21,43,0.05)]';

    $input = 'w-full rounded-xl border-0 bg-[#F2F4F9] px-4 py-2.5 text-sm text-[#11152B] placeholder-[#9AA0BC] outline-none ring-1 ring-transparent transition focus:bg-white focus:ring-2 focus:ring-[#6259CA]/40';

    $total = max((int) $totalEmployees, 0);

    $pct = fn ($n) => $total > 0 ? min(100, ($n / $total) * 100) : 0;

    // Ringkasan status
    $segments = [
        [
            'label' => 'Hadir', 'value' => (int) $totalPresent, 'color' => '#22C03C',
            'icon'  => '<circle cx="12" cy="12" r="9"/><path d="M8.5 12.5l2.5 2.5 4.5-5"/>',
        ],
        [
            'label' => 'Terlambat', 'value' => (int) $totalLate, 'color' => '#F59E0B',
            'icon'  => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        ],
        [
            // Karyawan yang tercatat berstatus "absent" pada tanggal terpilih
            'label' => 'Tidak Hadir', 'value' => (int) ($totalAbsentRecorded ?? 0), 'color' => '#F16D75',
            'icon'  => '<circle cx="12" cy="12" r="9"/><path d="M9 9l6 6M15 9l-6 6"/>',
        ],
        [
            // Karyawan yang belum melakukan absensi sama sekali
            'label' => 'Belum Absen', 'value' => (int) $totalAbsent, 'color' => '#8A82E8',
            'icon'  => '<path d="M6 3h12M6 21h12M8 3c0 5 4 5 4 9s-4 4-4 9M16 3c0 5-4 5-4 9s4 4 4 9"/>',
        ],
    ];

    // Tingkat kehadiran = hadir + terlambat
    $attendanceRate = $total > 0 ? min(100, round((($totalPresent + $totalLate) / $total) * 100)) : 0;

    // Donut multi-segmen
    $acc = 0;
    $stops = [];
    foreach ($segments as $seg) {
        if ($seg['value'] > 0 && $total > 0) {
            $start = $acc;
            $acc = min(100, $acc + $pct($seg['value']));
            $stops[] = $seg['color'] . ' ' . round($start, 2) . '% ' . round($acc, 2) . '%';
        }
    }
    if ($stops) {
        if ($acc < 100) $stops[] = '#E9EBF4 ' . round($acc, 2) . '% 100%';
        $donut = 'conic-gradient(' . implode(',', $stops) . ')';
    } else {
        $donut = '#E9EBF4';
    }

    // Badge status di tabel
    $statusConfig = [
        'present'    => ['label' => 'Hadir',         'class' => 'bg-[#22C03C]/10 text-[#1E9E32]', 'color' => '#22C03C'],
        'late'       => ['label' => 'Terlambat',     'class' => 'bg-[#F59E0B]/10 text-[#B7791F]', 'color' => '#F59E0B'],
        'incomplete' => ['label' => 'Belum Lengkap', 'class' => 'bg-[#6259CA]/10 text-[#6259CA]', 'color' => '#8A82E8'],
        'absent'     => ['label' => 'Tidak Hadir',   'class' => 'bg-[#F16D75]/10 text-[#E04855]', 'color' => '#F16D75'],
    ];

    // Pagination & jumlah data per halaman
    $attendances->withQueryString();

    $perPage        = (int) $attendances->perPage();
    $perPageOptions = [5, 10, 25, 50];
    if (!in_array($perPage, $perPageOptions, true)) {
        $perPageOptions[] = $perPage;
        sort($perPageOptions);
    }

    $current = $attendances->currentPage();
    $last    = $attendances->lastPage();

    if ($last <= 7) {
        $pages = range(1, max(1, $last));
    } else {
        $start = max(2, $current - 1);
        $end   = min($last - 1, $current + 1);

        if ($current <= 3)         { $start = 2;         $end = 4; }
        if ($current >= $last - 2) { $start = $last - 3; $end = $last - 1; }

        $pages = [1];
        if ($start > 2)         $pages[] = '...';
        for ($i = $start; $i <= $end; $i++) $pages[] = $i;
        if ($end < $last - 1)   $pages[] = '...';
        $pages[] = $last;
    }
@endphp

<style>
    .sel {
        appearance: none; -webkit-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' stroke='%237B80A0' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' viewBox='0 0 24 24'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 10px center; padding-right: 32px;
    }
</style>

<div class="space-y-6">

    {{-- ================= HEADER ================= --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <p class="mb-1 text-xs font-bold uppercase tracking-[0.18em] text-[#6259CA]">Attendance &amp; Shift</p>
            <h1 class="text-xl font-bold text-[#11152B]">Attendance Monitoring</h1>
            <p class="mt-1 text-sm text-[#7B80A0]">Pantau kehadiran dan kedisiplinan karyawan perusahaan.</p>
        </div>

        <div class="{{ $card }} flex w-fit items-center gap-2.5 px-4 py-2.5 text-sm font-medium text-[#11152B]">
            <svg class="h-4 w-4 text-[#6259CA]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>
            </svg>
            {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}
        </div>

    </div>


    {{-- ================= FLASH ================= --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl bg-[#22C03C]/10 px-5 py-4 text-sm font-medium text-[#1E9E32]">
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.5 2.5L16 9.5"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif


    {{-- ================= OVERVIEW ================= --}}
    <section class="{{ $card }} p-6 sm:p-7">

        <div class="mb-6 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#9AA0BC]">Daily Overview</p>
                <h2 class="mt-1 text-base font-bold text-[#11152B]">Ringkasan Kehadiran</h2>
            </div>
            <span class="text-xs text-[#9AA0BC]">Data berdasarkan tanggal terpilih</span>
        </div>

        <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-[260px_1fr]">

            {{-- Donut --}}
            <div class="flex flex-col items-center">
                <div class="relative h-52 w-52 rounded-full shadow-[0_10px_30px_rgba(98,89,202,0.15)]" style="background: {{ $donut }}">
                    <div class="absolute inset-[22px] flex flex-col items-center justify-center rounded-full bg-white">
                        <span class="text-4xl font-bold leading-none text-[#11152B]">{{ $attendanceRate }}<span class="text-xl text-[#7B80A0]">%</span></span>
                        <span class="mt-1.5 text-[11px] font-semibold uppercase tracking-wider text-[#7B80A0]">Kehadiran</span>
                    </div>
                </div>

                <div class="mt-5 text-center">
                    <p class="text-xs text-[#7B80A0]">Karyawan aktif</p>
                    <p class="mt-0.5 text-2xl font-bold text-[#6259CA]">
                        {{ number_format($totalEmployees) }}
                        <span class="text-sm font-medium text-[#9AA0BC]">orang</span>
                    </p>
                </div>
            </div>

            {{-- Tile status --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                @foreach ($segments as $seg)
                    <div class="group relative overflow-hidden rounded-2xl p-5 transition duration-300 hover:-translate-y-0.5"
                        style="background-image: linear-gradient(135deg, {{ $seg['color'] }}1A, #ffffff 65%); box-shadow: inset 0 0 0 1px {{ $seg['color'] }}22">

                        <svg class="pointer-events-none absolute -bottom-4 -right-3 h-24 w-24 transition duration-500 group-hover:-rotate-6 group-hover:scale-110"
                            style="color: {{ $seg['color'] }}; opacity: 0.10"
                            fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            {!! $seg['icon'] !!}
                        </svg>

                        <div class="relative">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl text-white"
                                    style="background: linear-gradient(135deg, {{ $seg['color'] }}, {{ $seg['color'] }}CC); box-shadow: 0 6px 14px {{ $seg['color'] }}55">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        {!! $seg['icon'] !!}
                                    </svg>
                                </div>
                                <p class="text-xs font-bold uppercase tracking-wide text-[#7B80A0]">{{ $seg['label'] }}</p>
                            </div>

                            <div class="mt-4 flex items-end justify-between gap-3">
                                <span class="text-3xl font-bold leading-none text-[#11152B]">{{ number_format($seg['value']) }}</span>
                                <span class="rounded-full px-2.5 py-1 text-xs font-bold"
                                    style="background: {{ $seg['color'] }}1F; color: {{ $seg['color'] }}">
                                    {{ round($pct($seg['value'])) }}%
                                </span>
                            </div>

                            <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-white/80">
                                <div class="h-full rounded-full transition-all duration-500"
                                    style="width: {{ $pct($seg['value']) }}%; background: {{ $seg['color'] }}"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>

    </section>


    {{-- ================= FILTER ================= --}}
    <section class="{{ $card }} p-4 sm:p-5">

        <form action="{{ route('administrator.attendances.index') }}" method="GET"
            class="grid grid-cols-1 items-end gap-4 md:grid-cols-2 xl:grid-cols-[1fr_1.3fr_1fr_auto]">

            <input type="hidden" name="per_page" value="{{ $perPage }}">

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-[#7B80A0]">Tanggal</label>
                <input type="date" name="date" value="{{ $date }}" class="{{ $input }}">
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-[#7B80A0]">Nama / Kode Karyawan</label>
                <div class="relative">
                    <svg class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#9AA0BC]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"/><path d="M16 16l4 4"/>
                    </svg>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari karyawan..." class="{{ $input }} pl-10">
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-[#7B80A0]">Status Kehadiran</label>
                <select name="status" class="{{ $input }} sel">
                    <option value="">Semua Status</option>
                    <option value="present" @selected($status == 'present')>Hadir</option>
                    <option value="late" @selected($status == 'late')>Terlambat</option>
                    <option value="absent" @selected($status == 'absent')>Tidak Hadir</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-[#6259CA] px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-[#6259CA]/25 transition hover:bg-[#7168D6]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M3 4h18M6 9h12m-9 5h6m-4 5h2"/>
                    </svg>
                    Filter
                </button>

                <a href="{{ route('administrator.attendances.index') }}"
                    class="rounded-xl bg-[#F2F4F9] px-5 py-2.5 text-sm font-semibold text-[#7B80A0] transition hover:text-[#11152B]">
                    Reset
                </a>
            </div>

        </form>

    </section>


    {{-- ================= DAFTAR KEHADIRAN ================= --}}
    <section class="{{ $card }} overflow-hidden">

        <div class="flex flex-col gap-3 px-6 pt-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-bold text-[#11152B]">Daftar Kehadiran</h2>
                <p class="mt-1 text-sm text-[#7B80A0]">Data absensi karyawan berdasarkan tanggal yang dipilih.</p>
            </div>

            <span class="w-fit rounded-lg bg-[#6259CA]/10 px-3 py-1.5 text-xs font-semibold text-[#6259CA]">
                {{ number_format($attendances->total()) }} data ditemukan
            </span>
        </div>

        <div class="mt-5 overflow-x-auto px-6">

            <table class="w-full whitespace-nowrap text-left text-sm">

                <thead>
                    <tr class="bg-[#F2F4F9] text-xs uppercase tracking-wide text-[#7B80A0]">
                        <th class="rounded-l-xl px-4 py-3.5 font-semibold">Karyawan</th>
                        <th class="px-4 py-3.5 font-semibold">Departemen</th>
                        <th class="px-4 py-3.5 font-semibold">Check In</th>
                        <th class="px-4 py-3.5 font-semibold">Check Out</th>
                        <th class="px-4 py-3.5 font-semibold">Durasi Kerja</th>
                        <th class="rounded-r-xl px-4 py-3.5 font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#F2F4F9]">

                    @forelse($attendances as $attendance)

                        @php
                            $cs = $statusConfig[$attendance->status] ?? [
                                'label' => ucfirst($attendance->status),
                                'class' => 'bg-[#7B80A0]/15 text-[#5B6082]',
                                'color' => '#7B80A0',
                            ];
                        @endphp

                        <tr class="transition-colors hover:bg-[#F2F4F9]/50">

                            {{-- Karyawan --}}
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">

                                    @if($attendance->employee->photo)
                                        <img src="{{ asset('storage/' . $attendance->employee->photo) }}"
                                            alt="{{ $attendance->employee->full_name }}"
                                            class="h-11 w-11 shrink-0 rounded-full object-cover ring-2 ring-[#F2F4F9]"
                                            loading="lazy">
                                    @else
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#6259CA] text-sm font-bold text-white">
                                            {{ strtoupper(substr($attendance->employee->full_name, 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <p class="font-semibold text-[#11152B]">{{ $attendance->employee->full_name }}</p>
                                        <span class="mt-1 inline-block rounded-md bg-[#6259CA]/10 px-2 py-0.5 text-[11px] font-semibold text-[#6259CA]">
                                            {{ $attendance->employee->employee_code }}
                                        </span>
                                    </div>

                                </div>
                            </td>

                            <td class="px-4 py-4 text-[#7B80A0]">
                                {{ $attendance->employee->department->name ?? '-' }}
                            </td>

                            {{-- Check In --}}
                            <td class="px-4 py-4">
                                @if($attendance->check_in)
                                    <span class="inline-flex items-center gap-2 rounded-lg bg-[#F2F4F9] px-3 py-1.5 text-xs font-bold tabular-nums text-[#11152B]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#22C03C]"></span>
                                        {{ \Carbon\Carbon::parse($attendance->check_in)->format('H:i') }}
                                    </span>
                                @else
                                    <span class="text-[#9AA0BC]">-</span>
                                @endif
                            </td>

                            {{-- Check Out --}}
                            <td class="px-4 py-4">
                                @if($attendance->check_out)
                                    <span class="inline-flex items-center gap-2 rounded-lg bg-[#F2F4F9] px-3 py-1.5 text-xs font-bold tabular-nums text-[#11152B]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#F16D75]"></span>
                                        {{ \Carbon\Carbon::parse($attendance->check_out)->format('H:i') }}
                                    </span>
                                @else
                                    <span class="text-[#9AA0BC]">-</span>
                                @endif
                            </td>

                            {{-- Durasi --}}
                            <td class="px-4 py-4 text-[#7B80A0]">
                                @if($attendance->work_duration !== null)
                                    <span class="font-semibold text-[#11152B]">{{ intdiv((int) $attendance->work_duration, 60) }} jam</span>
                                    {{ (int) $attendance->work_duration % 60 }} menit
                                @else
                                    <span class="text-[#9AA0BC]">-</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold {{ $cs['class'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full" style="background: {{ $cs['color'] }}"></span>
                                    {{ $cs['label'] }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#6259CA]/10 text-[#6259CA]">
                                    <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M9.5 14.5l5 5M14.5 14.5l-5 5"/>
                                    </svg>
                                </div>
                                <h3 class="mt-4 text-sm font-semibold text-[#11152B]">Belum Ada Data Kehadiran</h3>
                                <p class="mt-1 text-xs text-[#7B80A0]">Tidak ditemukan data absensi pada tanggal tersebut.</p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- ===== PAGINATION + JUMLAH DATA PER HALAMAN ===== --}}
        @if($attendances->total() > 0)

            <div class="mt-2 flex flex-col gap-4 border-t border-[#F2F4F9] px-6 py-5 lg:flex-row lg:items-center lg:justify-between">

                {{-- Kiri: info + pilihan jumlah data --}}
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-6">

                    <p class="text-xs text-[#7B80A0]">
                        Menampilkan
                        <span class="font-semibold text-[#11152B]">{{ number_format($attendances->firstItem() ?? 0) }} - {{ number_format($attendances->lastItem() ?? 0) }}</span>
                        dari
                        <span class="font-semibold text-[#11152B]">{{ number_format($attendances->total()) }}</span>
                        data
                    </p>

                    <form action="{{ route('administrator.attendances.index') }}" method="GET" class="flex items-center gap-2">
                        <input type="hidden" name="date" value="{{ $date }}">
                        <input type="hidden" name="search" value="{{ $search }}">
                        <input type="hidden" name="status" value="{{ $status }}">

                        <label for="per_page" class="text-xs font-medium text-[#7B80A0]">Tampilkan</label>

                        <select id="per_page" name="per_page" onchange="this.form.submit()"
                            class="sel rounded-lg border-0 bg-[#F2F4F9] py-2 pl-3 text-xs font-semibold text-[#11152B] outline-none ring-1 ring-transparent transition focus:ring-2 focus:ring-[#6259CA]/40">
                            @foreach ($perPageOptions as $opt)
                                <option value="{{ $opt }}" @selected($perPage === $opt)>{{ $opt }}</option>
                            @endforeach
                        </select>

                        <span class="text-xs font-medium text-[#7B80A0]">data per halaman</span>
                    </form>

                </div>

                {{-- Kanan: nomor halaman --}}
                @if($attendances->hasPages())
                    <nav class="flex items-center gap-1.5" aria-label="Pagination">

                        {{-- Sebelumnya --}}
                        @if($attendances->onFirstPage())
                            <span class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg bg-[#F2F4F9] text-[#C4C8D9]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg>
                            </span>
                        @else
                            <a href="{{ $attendances->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"
                                class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#F2F4F9] text-[#7B80A0] transition hover:bg-[#6259CA] hover:text-white">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg>
                            </a>
                        @endif

                        {{-- Nomor halaman --}}
                        @foreach ($pages as $p)
                            @if ($p === '...')
                                <span class="flex h-9 w-6 items-end justify-center pb-2 text-sm font-bold text-[#9AA0BC]">…</span>
                            @elseif ($p === $current)
                                <span aria-current="page"
                                    class="flex h-9 min-w-[2.25rem] items-center justify-center rounded-lg bg-[#6259CA] px-2 text-sm font-bold text-white shadow-md shadow-[#6259CA]/30">
                                    {{ $p }}
                                </span>
                            @else
                                <a href="{{ $attendances->url($p) }}"
                                    class="flex h-9 min-w-[2.25rem] items-center justify-center rounded-lg bg-[#F2F4F9] px-2 text-sm font-semibold text-[#7B80A0] transition hover:bg-[#6259CA]/10 hover:text-[#6259CA]">
                                    {{ $p }}
                                </a>
                            @endif
                        @endforeach

                        {{-- Berikutnya --}}
                        @if($attendances->hasMorePages())
                            <a href="{{ $attendances->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"
                                class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#F2F4F9] text-[#7B80A0] transition hover:bg-[#6259CA] hover:text-white">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                            </a>
                        @else
                            <span class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg bg-[#F2F4F9] text-[#C4C8D9]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                            </span>
                        @endif

                    </nav>
                @endif

            </div>

        @endif

    </section>


    {{-- ================= INFO AKHIR PEKAN ================= --}}
    @if(!$isWorkingDay)

        <div class="flex items-start gap-3 rounded-2xl bg-[#6259CA]/10 px-5 py-4">

            <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#6259CA] text-white">
                <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/>
                </svg>
            </div>

            <div>
                <p class="text-sm font-semibold text-[#11152B]">Hari Libur Akhir Pekan</p>
                <p class="mt-1 text-xs leading-relaxed text-[#7B80A0]">
                    Tanggal yang dipilih merupakan hari Sabtu atau Minggu.
                    Perhitungan karyawan belum hadir tidak diterapkan.
                </p>
            </div>

        </div>

    @endif

</div>

@endsection