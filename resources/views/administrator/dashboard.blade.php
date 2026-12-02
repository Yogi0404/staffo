@extends('layouts.administrator.app')

@section('title', 'Dashboard Administrator')
@section('page-title', 'Dashboard Overview')

@section('content')

@php
    /*
     * PALET
     * Deep Navy     #11152B  -> hanya sidebar & elemen navigasi gelap
     * Royal Purple  #6259CA  -> aksen utama: tombol, status aktif, banner header
     * Light Blue-Gray #F2F4F9 -> background konten & wadah dalam kartu
     * Coral Pink    #F16D75  -> aksen sekunder
     * Success Green #22C03C  -> status positif
     * Kartu = putih, teks utama = navy, teks redup = #7B80A0
     */
    $card = 'rounded-2xl bg-white shadow-[0_4px_20px_rgba(17,21,43,0.05)]';

    $barColors = ['#6259CA', '#F16D75', '#22C03C', '#A69FFF', '#FF9AA0', '#7DDC8E'];

    $attendanceRate = $totalEmployees > 0 ? min(100, round($presentToday / $totalEmployees * 100)) : 0;

    // Donut distribusi departemen
    $acc = 0;
    $stops = [];
    foreach ($departments as $i => $d) {
        $start = $acc;
        $acc += (float) $d->percentage;
        $stops[] = $barColors[$i % count($barColors)]." {$start}% {$acc}%";
    }
    if ($stops) {
        if ($acc < 100) $stops[] = "#F2F4F9 {$acc}% 100%";
        $donut = 'conic-gradient('.implode(',', $stops).')';
    } else {
        $donut = '#F2F4F9';
    }

    $stats = [
        ['label' => 'Total Karyawan', 'desc' => 'Status aktif', 'value' => $totalEmployees,
         'color' => '#6259CA',
         'icon' => '<path d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>'],
        ['label' => 'Departemen', 'desc' => 'Departemen aktif', 'value' => $totalDepartments,
         'color' => '#F16D75',
         'icon' => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M9 7h2M13 7h2M9 11h2M13 11h2M10 21v-4h4v4"/>'],
        ['label' => 'Hadir Hari Ini', 'desc' => 'Hadir atau terlambat', 'value' => $presentToday,
         'color' => '#22C03C',
         'icon' => '<circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.5 2.5L16 9.5"/>'],
        ['label' => 'Menunggu Persetujuan', 'desc' => 'Pengajuan belum diproses', 'value' => $pendingRequests,
         'color' => '#A69FFF',
         'icon' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>'],
    ];
@endphp


{{-- ================= HERO BANNER (Royal Purple) ================= --}}
<div class="relative mb-6 overflow-hidden rounded-2xl bg-gradient-to-br from-[#6259CA] to-[#7A71DB] p-7 text-white shadow-[0_12px_30px_rgba(98,89,202,0.30)] sm:p-8">

    {{-- dekorasi --}}
    <div class="pointer-events-none absolute -right-10 -top-16 h-64 w-64 rounded-full bg-white/10"></div>
    <div class="pointer-events-none absolute -bottom-24 right-40 h-56 w-56 rounded-full bg-[#F16D75]/30 blur-2xl"></div>
    <div class="pointer-events-none absolute -left-10 -bottom-16 h-44 w-44 rounded-full bg-white/10"></div>

    <div class="relative flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">

        <div class="max-w-xl">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-medium">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>
                </svg>
                {{ now()->translatedFormat('l, d F Y') }}
            </span>

            <h1 class="mt-4 text-2xl font-bold sm:text-3xl">
                Selamat Datang, {{ auth()->user()->name }}!
            </h1>
            <p class="mt-2 text-sm text-white/80">
                Berikut ringkasan aktivitas perusahaan hari ini.
                @if ($pendingRequests > 0)
                    Ada <span class="font-semibold text-white">{{ number_format($pendingRequests) }} pengajuan</span> yang menunggu persetujuan.
                @endif
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('administrator.approvals.index') }}"
                    class="rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-[#6259CA] shadow-lg shadow-black/10 transition hover:bg-[#F2F4F9]">
                    Tinjau Pengajuan
                </a>
                <a href="{{ route('administrator.employees.index') }}"
                    class="rounded-xl bg-white/15 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/25">
                    Data Karyawan
                </a>
                <a href="{{ route('administrator.attendances.index') }}"
                    class="rounded-xl bg-white/15 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/25">
                    Absensi
                </a>
            </div>
        </div>

        {{-- Ring kehadiran --}}
        <div class="flex items-center gap-5 rounded-2xl bg-white/15 p-5 backdrop-blur">
            <div class="relative h-28 w-28 shrink-0 rounded-full"
                style="background: conic-gradient(#ffffff {{ $attendanceRate }}%, rgba(255,255,255,0.25) 0)">
                <div class="absolute inset-[9px] flex items-center justify-center rounded-full bg-[#6C63D2]">
                    <span class="text-2xl font-bold leading-none">{{ $attendanceRate }}%</span>
                </div>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wider text-white/75">Kehadiran Hari Ini</p>
                <p class="mt-1 text-2xl font-bold">
                    {{ number_format($presentToday) }}
                    <span class="text-sm font-medium text-white/75">/ {{ number_format($totalEmployees) }}</span>
                </p>
                <p class="mt-1 text-xs text-white/75">karyawan hadir</p>
            </div>
        </div>

    </div>
</div>


{{-- ================= STATISTIK ================= --}}
<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($stats as $stat)
        <div class="{{ $card }} flex items-center gap-4 p-5 transition hover:-translate-y-0.5 hover:shadow-[0_10px_28px_rgba(98,89,202,0.14)]">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl"
                style="background: {{ $stat['color'] }}1A; color: {{ $stat['color'] }}">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    {!! $stat['icon'] !!}
                </svg>
            </div>

            <div class="min-w-0">
                <p class="truncate text-xs font-semibold uppercase tracking-wide text-[#7B80A0]">{{ $stat['label'] }}</p>
                <h3 class="mt-1 text-2xl font-bold leading-none text-[#11152B]">{{ number_format($stat['value']) }}</h3>
                <p class="mt-1.5 truncate text-xs text-[#7B80A0]">{{ $stat['desc'] }}</p>
            </div>
        </div>
    @endforeach
</div>


{{-- ================= DISTRIBUSI + RINGKASAN ================= --}}
<div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-3">

    {{-- Distribusi Karyawan --}}
    <div class="{{ $card }} p-6 xl:col-span-2">
        <div class="mb-6">
            <h3 class="text-base font-bold text-[#11152B]">Distribusi Karyawan</h3>
            <p class="mt-1 text-sm text-[#7B80A0]">Persebaran karyawan aktif berdasarkan departemen.</p>
        </div>

        @if ($departments->count())
            <div class="flex flex-col items-center gap-8 md:flex-row">

                <div class="relative h-44 w-44 shrink-0 rounded-full" style="background: {{ $donut }}">
                    <div class="absolute inset-[22px] flex flex-col items-center justify-center rounded-full bg-white">
                        <span class="text-2xl font-bold leading-none text-[#11152B]">{{ number_format($totalEmployees) }}</span>
                        <span class="mt-1 text-[11px] uppercase tracking-wider text-[#7B80A0]">Karyawan</span>
                    </div>
                </div>

                <div class="w-full space-y-4">
                    @foreach ($departments as $department)
                        @php $color = $barColors[$loop->index % count($barColors)]; @endphp
                        <div>
                            <div class="mb-1.5 flex items-center justify-between text-[13px]">
                                <span class="flex items-center gap-2 font-medium text-[#11152B]">
                                    <span class="h-2.5 w-2.5 rounded-full" style="background: {{ $color }}"></span>
                                    {{ $department->name }}
                                </span>
                                <span class="text-[#7B80A0]">
                                    <span class="font-semibold text-[#11152B]">{{ number_format($department->employees_count) }}</span>
                                    · {{ $department->percentage }}%
                                </span>
                            </div>
                            <div class="h-1.5 overflow-hidden rounded-full bg-[#F2F4F9]">
                                <div class="h-full rounded-full transition-all duration-500"
                                    style="width: {{ $department->percentage }}%; background: {{ $color }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        @else
            <div class="py-12 text-center text-sm text-[#7B80A0]">Belum ada data departemen.</div>
        @endif
    </div>


    {{-- Ringkasan Perusahaan (putih, beda dari sidebar) --}}
    <div class="{{ $card }} p-6">
        <div class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#6259CA]/10 text-[#6259CA]">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <rect x="4" y="3" width="16" height="18" rx="2"/><path d="M9 7h2M13 7h2M9 11h2M13 11h2M10 21v-4h4v4"/>
                </svg>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wider text-[#7B80A0]">Perusahaan</p>
                <h3 class="text-base font-bold text-[#11152B]">PT Nusa Karya Digital</h3>
            </div>
        </div>

        <div class="mt-6 space-y-3">
            <div class="flex items-center justify-between rounded-xl bg-[#F2F4F9] px-4 py-3">
                <span class="text-sm text-[#7B80A0]">Karyawan Aktif</span>
                <span class="text-lg font-bold text-[#6259CA]">{{ number_format($totalEmployees) }}</span>
            </div>
            <div class="flex items-center justify-between rounded-xl bg-[#F2F4F9] px-4 py-3">
                <span class="text-sm text-[#7B80A0]">Departemen</span>
                <span class="text-lg font-bold text-[#11152B]">{{ number_format($totalDepartments) }}</span>
            </div>
            <div class="flex items-center justify-between rounded-xl bg-[#F2F4F9] px-4 py-3">
                <span class="text-sm text-[#7B80A0]">Lowongan Aktif</span>
                <span class="text-lg font-bold text-[#F16D75]">{{ number_format($activeVacancies) }}</span>
            </div>
        </div>

        <div class="mt-5 flex items-center gap-2.5 rounded-xl bg-[#22C03C]/10 px-4 py-3">
            <span class="relative flex h-2.5 w-2.5">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#22C03C] opacity-60"></span>
                <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-[#22C03C]"></span>
            </span>
            <span class="text-sm font-medium text-[#1E9E32]">Sistem Berjalan</span>
        </div>
    </div>

</div>


{{-- ================= KARYAWAN TERBARU ================= --}}
<div class="{{ $card }} mt-6 p-6">

    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h3 class="text-base font-bold text-[#11152B]">Karyawan Terbaru</h3>
            <p class="mt-1 text-sm text-[#7B80A0]">Lima data karyawan yang terakhir ditambahkan.</p>
        </div>
        <a href="{{ route('administrator.employees.index') }}"
            class="w-fit rounded-lg bg-[#6259CA]/10 px-4 py-2 text-xs font-semibold text-[#6259CA] transition hover:bg-[#6259CA] hover:text-white">
            Lihat Semua
        </a>
    </div>

    <div class="mt-5 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="bg-[#F2F4F9] text-xs uppercase tracking-wide text-[#7B80A0]">
                    <th class="rounded-l-xl px-4 py-3 font-semibold">Karyawan</th>
                    <th class="px-4 py-3 font-semibold">Kode</th>
                    <th class="px-4 py-3 font-semibold">Departemen</th>
                    <th class="px-4 py-3 font-semibold">Jabatan</th>
                    <th class="rounded-r-xl px-4 py-3 font-semibold">Status</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-[#F2F4F9]">
                @forelse ($recentEmployees as $employee)
                    <tr class="transition-colors hover:bg-[#F2F4F9]/60">
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-3">

                                @if ($employee->photo)
                                    <img
                                        src="{{ asset('storage/' . $employee->photo) }}"
                                        alt="Foto {{ $employee->full_name }}"
                                        class="h-10 w-10 shrink-0 rounded-full object-cover ring-2 ring-[#F2F4F9]"
                                        loading="lazy"
                                    >
                                @else
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#6259CA] text-sm font-bold text-white">
                                        {{ strtoupper(substr($employee->full_name, 0, 1)) }}
                                    </span>
                                @endif

                                <span class="font-semibold text-[#11152B]">
                                    {{ $employee->full_name }}
                                </span>

                            </div>
                        </td>

                        <td class="whitespace-nowrap px-4 py-3.5 font-semibold text-[#6259CA]">{{ $employee->employee_code }}</td>
                        <td class="px-4 py-3.5 text-[#7B80A0]">{{ $employee->department?->name ?? '-' }}</td>
                        <td class="px-4 py-3.5 text-[#7B80A0]">{{ $employee->position?->name ?? '-' }}</td>

                        <td class="px-4 py-3.5">
                            @switch($employee->employment_status)
                                @case('active')
                                    <span class="rounded-full bg-[#22C03C]/10 px-3 py-1 text-xs font-semibold text-[#1E9E32]">Aktif</span>
                                    @break
                                @case('inactive')
                                    <span class="rounded-full bg-[#7B80A0]/15 px-3 py-1 text-xs font-semibold text-[#5B6082]">Tidak Aktif</span>
                                    @break
                                @case('resigned')
                                    <span class="rounded-full bg-[#6259CA]/10 px-3 py-1 text-xs font-semibold text-[#6259CA]">Mengundurkan Diri</span>
                                    @break
                                @default
                                    <span class="rounded-full bg-[#F16D75]/10 px-3 py-1 text-xs font-semibold text-[#E04855]">Diberhentikan</span>
                            @endswitch
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-sm text-[#7B80A0]">Belum ada data karyawan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection