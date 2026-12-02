@extends('layouts.administrator.app')

@section('title', 'Attendance Reports')
@section('page-title', 'Attendance Reports')

@section('content')

@php
    /*
     * Palet: navy #11152B | ungu #6259CA | bg #F2F4F9 | coral #F16D75 | hijau #22C03C
     * Tambahan satu warna hangat (#F59E0B) khusus status "Late".
     */
    $card  = 'rounded-2xl bg-white shadow-[0_4px_20px_rgba(17,21,43,0.05)]';
    $input = 'w-full rounded-xl border-0 bg-[#F2F4F9] px-4 py-2.5 text-sm text-[#11152B] placeholder-[#9AA0BC] outline-none ring-1 ring-transparent transition focus:bg-white focus:ring-2 focus:ring-[#6259CA]/40';

    // ---------- Ringkasan ----------
    $totalRecords = (int) ($summary['total'] ?? 0);

    $percentage = fn ($value) => $totalRecords > 0
        ? min(100, ((int) $value / $totalRecords) * 100)
        : 0;

    $stats = [
        'present' => [
            'label' => 'Present', 'hint' => 'Hadir tepat waktu', 'color' => '#22C03C',
            'icon'  => '<circle cx="12" cy="12" r="9"/><path d="M8.5 12.5l2.5 2.5 4.5-5"/>',
        ],
        'late' => [
            'label' => 'Late', 'hint' => 'Hadir terlambat', 'color' => '#F59E0B',
            'icon'  => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        ],
        'absent' => [
            'label' => 'Absent', 'hint' => 'Tidak hadir', 'color' => '#F16D75',
            'icon'  => '<circle cx="12" cy="12" r="9"/><path d="M9 9l6 6M15 9l-6 6"/>',
        ],
        'incomplete' => [
            'label' => 'Incomplete', 'hint' => 'Data tidak lengkap', 'color' => '#8A82E8',
            'icon'  => '<path d="M6 3h12M6 21h12M8 3c0 5 4 5 4 9s-4 4-4 9M16 3c0 5-4 5-4 9s4 4 4 9"/>',
        ],
    ];

    // Kehadiran = present + late
    $attended       = (int) ($summary['present'] ?? 0) + (int) ($summary['late'] ?? 0);
    $attendanceRate = (int) round($percentage($attended));

    // ---------- Badge status tabel ----------
    $statusConfig = [
        'present'    => ['label' => 'Present',    'class' => 'bg-[#22C03C]/10 text-[#1E9E32]', 'color' => '#22C03C'],
        'late'       => ['label' => 'Late',       'class' => 'bg-[#F59E0B]/10 text-[#B7791F]', 'color' => '#F59E0B'],
        'absent'     => ['label' => 'Absent',     'class' => 'bg-[#F16D75]/10 text-[#E04855]', 'color' => '#F16D75'],
        'incomplete' => ['label' => 'Incomplete', 'class' => 'bg-[#6259CA]/10 text-[#6259CA]', 'color' => '#8A82E8'],
    ];

    // ---------- Periode & rentang cepat ----------
    $periodStart = request('start_date', $startDate);
    $periodEnd   = request('end_date', $endDate);

    $baseQuery = request()->except(['start_date', 'end_date', 'page']);

    $quickRanges = [
        'Today'      => [now()->toDateString(), now()->toDateString()],
        '7 days'     => [now()->subDays(6)->toDateString(), now()->toDateString()],
        '30 days'    => [now()->subDays(29)->toDateString(), now()->toDateString()],
        'This month' => [now()->startOfMonth()->toDateString(), now()->toDateString()],
    ];

    // ---------- Pagination & jumlah data per halaman ----------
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
            <h1 class="text-xl font-bold text-[#11152B]">Attendance Reports</h1>
            <p class="mt-1 text-sm text-[#7B80A0]">Laporan dan rekapitulasi kehadiran karyawan perusahaan.</p>
        </div>

        <div class="{{ $card }} flex w-fit items-center gap-2.5 px-4 py-2.5 text-sm font-medium text-[#11152B]">
            <svg class="h-4 w-4 text-[#6259CA]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-4h6v4"/>
            </svg>
            PT Nusa Karya Digital
        </div>

    </div>


    {{-- ================= RINGKASAN ================= --}}
    <section class="grid grid-cols-1 gap-5 xl:grid-cols-3">

        {{-- Tingkat kehadiran --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#6259CA] to-[#7A71DB] p-6 text-white shadow-[0_12px_28px_rgba(98,89,202,0.32)]">
            <div class="pointer-events-none absolute -right-10 -top-12 h-44 w-44 rounded-full bg-white/10"></div>
            <div class="pointer-events-none absolute -bottom-14 left-10 h-36 w-36 rounded-full bg-[#F16D75]/30 blur-2xl"></div>

            <div class="relative flex items-center gap-5">
                <div class="relative h-28 w-28 shrink-0 rounded-full"
                    style="background: conic-gradient(#ffffff {{ $attendanceRate }}%, rgba(255,255,255,0.25) 0)">
                    <div class="absolute inset-[9px] flex items-center justify-center rounded-full bg-[#6C63D2]">
                        <span class="text-3xl font-bold leading-none">{{ $attendanceRate }}<span class="text-base">%</span></span>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-white/80">Tingkat Kehadiran</p>
                    <p class="mt-2 text-3xl font-bold leading-none tabular-nums">{{ number_format($attended) }}</p>
                    <p class="mt-1.5 text-xs text-white/75">
                        hadir dari <span class="font-semibold text-white">{{ number_format($totalRecords) }}</span> catatan
                    </p>
                </div>
            </div>

            {{-- Garis distribusi --}}
            <div class="relative mt-6">
                <div class="flex h-2 w-full overflow-hidden rounded-full bg-white/20">
                    @if ($totalRecords > 0)
                        @foreach ($stats as $key => $s)
                            <div class="h-full" style="width: {{ $percentage($summary[$key] ?? 0) }}%; background: {{ $key === 'incomplete' ? '#C9C4FF' : $s['color'] }}"></div>
                        @endforeach
                    @endif
                </div>
                <p class="mt-2 text-[11px] text-white/70">Distribusi status pada periode terpilih</p>
            </div>
        </div>

        {{-- Tile status --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:col-span-2">
            @foreach ($stats as $key => $s)
                @php $val = (int) ($summary[$key] ?? 0); @endphp

                <div class="group relative overflow-hidden rounded-2xl bg-white p-5 shadow-[0_4px_20px_rgba(17,21,43,0.05)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_14px_32px_rgba(17,21,43,0.10)]"
                    style="background-image: linear-gradient(135deg, {{ $s['color'] }}1A, #ffffff 62%)">

                    <svg class="pointer-events-none absolute -bottom-5 -right-4 h-28 w-28 transition duration-500 group-hover:-rotate-6 group-hover:scale-110"
                        style="color: {{ $s['color'] }}; opacity: 0.10"
                        fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        {!! $s['icon'] !!}
                    </svg>

                    <div class="relative">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-2xl text-white"
                                    style="background: linear-gradient(135deg, {{ $s['color'] }}, {{ $s['color'] }}CC); box-shadow: 0 8px 18px {{ $s['color'] }}55">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        {!! $s['icon'] !!}
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wide text-[#7B80A0]">{{ $s['label'] }}</p>
                                    <p class="text-[11px] text-[#9AA0BC]">{{ $s['hint'] }}</p>
                                </div>
                            </div>

                            <span class="rounded-full px-2.5 py-1 text-xs font-bold"
                                style="background: {{ $s['color'] }}1F; color: {{ $s['color'] }}">
                                {{ round($percentage($val)) }}%
                            </span>
                        </div>

                        <p class="mt-4 text-3xl font-bold leading-none tabular-nums text-[#11152B]">{{ number_format($val) }}</p>

                        <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-[#F2F4F9]">
                            <div class="h-full rounded-full transition-all duration-500"
                                style="width: {{ $percentage($val) }}%; background: {{ $s['color'] }}"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </section>


    {{-- ================= FILTER ================= --}}
    <section class="{{ $card }} p-5 sm:p-6">

        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">

            <div class="flex flex-wrap items-center gap-1.5">
                <span class="mr-1 text-xs font-semibold text-[#7B80A0]">Periode:</span>

                @foreach ($quickRanges as $label => [$from, $to])
                    @php $isActive = $periodStart === $from && $periodEnd === $to; @endphp

                    <a href="{{ route('administrator.attendance-reports.index', array_merge($baseQuery, ['start_date' => $from, 'end_date' => $to])) }}"
                        class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition
                            {{ $isActive ? 'bg-[#6259CA] text-white shadow-md shadow-[#6259CA]/30' : 'bg-[#F2F4F9] text-[#7B80A0] hover:text-[#6259CA]' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <a href="{{ route('administrator.attendance-reports.index') }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#7B80A0] transition hover:text-[#F16D75]">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M3 12a9 9 0 019-9 9 9 0 016.4 2.6L21 8M21 3v5h-5M21 12a9 9 0 01-9 9 9 9 0 01-6.4-2.6L3 16M3 21v-5h5"/>
                </svg>
                Reset
            </a>

        </div>

        <form action="{{ route('administrator.attendance-reports.index') }}" method="GET"
            class="grid grid-cols-1 items-end gap-4 md:grid-cols-2 xl:grid-cols-[1fr_1fr_1fr_1.3fr_auto]">

            <input type="hidden" name="per_page" value="{{ $perPage }}">

            <div>
                <label for="start_date" class="mb-1.5 block text-xs font-semibold text-[#7B80A0]">Start date</label>
                <input type="date" id="start_date" name="start_date"
                    value="{{ request('start_date', $startDate) }}"
                    max="{{ now()->toDateString() }}"
                    class="{{ $input }}">
            </div>

            <div>
                <label for="end_date" class="mb-1.5 block text-xs font-semibold text-[#7B80A0]">End date</label>
                <input type="date" id="end_date" name="end_date"
                    value="{{ request('end_date', $endDate) }}"
                    max="{{ now()->toDateString() }}"
                    class="{{ $input }}">
            </div>

            <div>
                <label for="department_id" class="mb-1.5 block text-xs font-semibold text-[#7B80A0]">Department</label>
                <select id="department_id" name="department_id" class="{{ $input }} sel">
                    <option value="">All Departments</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="employee_id" class="mb-1.5 block text-xs font-semibold text-[#7B80A0]">Employee</label>
                <select id="employee_id" name="employee_id" class="{{ $input }} sel">
                    <option value="">All Employees</option>
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                            {{ $employee->employee_code }} - {{ $employee->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#6259CA] px-6 py-2.5 text-sm font-semibold text-white shadow-md shadow-[#6259CA]/25 transition hover:bg-[#7168D6] md:col-span-2 xl:col-span-1">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M3 4h18M6 9h12m-9 5h6m-4 5h2"/>
                </svg>
                Generate
            </button>

        </form>

    </section>


    {{-- ================= ATTENDANCE DETAILS ================= --}}
    <section class="{{ $card }} overflow-hidden">

        <div class="flex flex-col justify-between gap-4 px-6 pt-6 sm:flex-row sm:items-center">

            <div>
                <h2 class="text-base font-bold text-[#11152B]">Attendance Details</h2>
                <p class="mt-1 text-sm text-[#7B80A0]">
                    <span class="font-semibold tabular-nums text-[#6259CA]">{{ number_format($attendances->total()) }}</span>
                    records found · Detail catatan kehadiran berdasarkan filter.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">

                <a href="{{ route('administrator.attendance-reports.pdf', request()->query()) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#F16D75]/10 px-4 py-2.5 text-sm font-semibold text-[#E04855] transition hover:bg-[#F16D75] hover:text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M6 3h9l4 4v14H6a2 2 0 01-2-2V5a2 2 0 012-2z"/><path d="M14 3v5h5M8 13h8M8 17h5"/>
                    </svg>
                    Export PDF
                </a>

                <a href="{{ route('administrator.attendance-reports.export', request()->query()) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#22C03C]/10 px-4 py-2.5 text-sm font-semibold text-[#1E9E32] transition hover:bg-[#22C03C] hover:text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 10h18M9 4v16"/>
                    </svg>
                    Export Excel (CSV)
                </a>

            </div>

        </div>


        <div class="mt-5 overflow-x-auto px-6">

            <table class="w-full whitespace-nowrap text-left text-sm">

                <thead>
                    <tr class="bg-[#F2F4F9] text-xs uppercase tracking-wide text-[#7B80A0]">
                        <th class="rounded-l-xl px-4 py-3.5 font-semibold">No.</th>
                        <th class="px-4 py-3.5 font-semibold">Employee</th>
                        <th class="px-4 py-3.5 font-semibold">Department</th>
                        <th class="px-4 py-3.5 font-semibold">Date</th>
                        <th class="px-4 py-3.5 font-semibold">Check In</th>
                        <th class="px-4 py-3.5 font-semibold">Check Out</th>
                        <th class="px-4 py-3.5 font-semibold">Work Duration</th>
                        <th class="rounded-r-xl px-4 py-3.5 font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#F2F4F9]">

                    @forelse ($attendances as $index => $attendance)

                        @php
                            $cs = $statusConfig[$attendance->status] ?? [
                                'label' => ucfirst($attendance->status),
                                'class' => 'bg-[#7B80A0]/15 text-[#5B6082]',
                                'color' => '#7B80A0',
                            ];

                            $minutes     = $attendance->work_duration !== null ? (int) $attendance->work_duration : null;
                            $durationPct = $minutes !== null ? min(100, ($minutes / 480) * 100) : 0; // target 8 jam
                        @endphp

                        <tr class="transition-colors hover:bg-[#F2F4F9]/50">

                            <td class="px-4 py-4 tabular-nums text-[#9AA0BC]">
                                {{ $attendances->firstItem() + $index }}
                            </td>

                            {{-- Employee --}}
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">

                                    @if ($attendance->employee?->photo)
                                        <img src="{{ asset('storage/' . $attendance->employee->photo) }}"
                                            alt="{{ $attendance->employee->full_name }}"
                                            class="h-11 w-11 shrink-0 rounded-full object-cover ring-2 ring-[#F2F4F9]"
                                            loading="lazy">
                                    @else
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#6259CA] text-sm font-bold text-white">
                                            {{ strtoupper(substr($attendance->employee?->full_name ?? 'E', 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <p class="font-semibold text-[#11152B]">
                                            {{ $attendance->employee?->full_name ?? 'Employee Deleted' }}
                                        </p>
                                        <span class="mt-1 inline-block rounded-md bg-[#6259CA]/10 px-2 py-0.5 text-[11px] font-semibold text-[#6259CA]">
                                            {{ $attendance->employee?->employee_code ?? '-' }}
                                        </span>
                                    </div>

                                </div>
                            </td>

                            {{-- Department --}}
                            <td class="px-4 py-4">
                                @if ($attendance->employee?->department?->name)
                                    <span class="inline-flex rounded-lg bg-[#F2F4F9] px-2.5 py-1 text-xs font-medium text-[#555B7A]">
                                        {{ $attendance->employee->department->name }}
                                    </span>
                                @else
                                    <span class="text-[#C4C8D9]">-</span>
                                @endif
                            </td>

                            {{-- Date --}}
                            <td class="px-4 py-4 font-semibold text-[#11152B]">
                                {{ $attendance->attendance_date?->format('d M Y') ?? '-' }}
                            </td>

                            {{-- Check in --}}
                            <td class="px-4 py-4">
                                @if ($attendance->check_in)
                                    <span class="inline-flex items-center gap-2 rounded-lg bg-[#F2F4F9] px-3 py-1.5 text-xs font-bold tabular-nums text-[#11152B]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#22C03C]"></span>
                                        {{ $attendance->check_in->format('H:i') }}
                                    </span>
                                @else
                                    <span class="text-[#C4C8D9]">-</span>
                                @endif
                            </td>

                            {{-- Check out --}}
                            <td class="px-4 py-4">
                                @if ($attendance->check_out)
                                    <span class="inline-flex items-center gap-2 rounded-lg bg-[#F2F4F9] px-3 py-1.5 text-xs font-bold tabular-nums text-[#11152B]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#F16D75]"></span>
                                        {{ $attendance->check_out->format('H:i') }}
                                    </span>
                                @else
                                    <span class="text-[#C4C8D9]">-</span>
                                @endif
                            </td>

                            {{-- Work duration --}}
                            <td class="px-4 py-4">
                                @if ($minutes !== null)
                                    <div class="w-28">
                                        <p class="tabular-nums text-[#7B80A0]">
                                            <span class="font-semibold text-[#11152B]">{{ intdiv($minutes, 60) }}h</span>
                                            {{ $minutes % 60 }}m
                                        </p>

                                        <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-[#F2F4F9]">
                                            <div class="h-full rounded-full {{ $durationPct >= 100 ? 'bg-[#22C03C]' : 'bg-[#6259CA]' }}"
                                                style="width: {{ $durationPct }}%"></div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-[#C4C8D9]">-</span>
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
                            <td colspan="8" class="px-5 py-16 text-center">
                                <div class="mx-auto flex max-w-xs flex-col items-center">

                                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-[#6259CA]/10 text-[#6259CA]">
                                        <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                            <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M9.5 14.5l5 5M14.5 14.5l-5 5"/>
                                        </svg>
                                    </div>

                                    <h3 class="mt-4 text-sm font-semibold text-[#11152B]">No Attendance Records</h3>

                                    <p class="mt-1 text-xs leading-relaxed text-[#7B80A0]">
                                        Tidak ada data absensi pada periode atau filter yang dipilih. Coba perluas rentang tanggal.
                                    </p>

                                    <a href="{{ route('administrator.attendance-reports.index') }}"
                                        class="mt-4 text-xs font-semibold text-[#6259CA] hover:underline">
                                        Reset filter
                                    </a>

                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- ===== PAGINATION + JUMLAH DATA PER HALAMAN ===== --}}
        @if ($attendances->total() > 0)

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

                    <form action="{{ route('administrator.attendance-reports.index') }}" method="GET" class="flex items-center gap-2">
                        <input type="hidden" name="start_date" value="{{ request('start_date', $startDate) }}">
                        <input type="hidden" name="end_date" value="{{ request('end_date', $endDate) }}">
                        <input type="hidden" name="department_id" value="{{ request('department_id') }}">
                        <input type="hidden" name="employee_id" value="{{ request('employee_id') }}">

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
                @if ($attendances->hasPages())
                    <nav class="flex items-center gap-1.5" aria-label="Pagination">

                        @if ($attendances->onFirstPage())
                            <span class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg bg-[#F2F4F9] text-[#C4C8D9]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg>
                            </span>
                        @else
                            <a href="{{ $attendances->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"
                                class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#F2F4F9] text-[#7B80A0] transition hover:bg-[#6259CA] hover:text-white">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg>
                            </a>
                        @endif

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

                        @if ($attendances->hasMorePages())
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

</div>

@endsection