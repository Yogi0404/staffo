    @extends('layouts.hr.app')

    @section('title', 'Employee Management')
    @section('page-title', 'Employee Management')

    @section('content')

    @php
        /*
        * Palet: navy #11152B | ungu #6259CA | bg #F2F4F9 | coral #F16D75 | hijau #22C03C
        */
        $card  = 'rounded-2xl bg-white shadow-[0_4px_20px_rgba(17,21,43,0.05)]';
        $input = 'w-full rounded-xl border-0 bg-white px-4 py-2.5 text-sm text-[#11152B] placeholder-[#9AA0BC] shadow-sm outline-none ring-1 ring-transparent transition focus:ring-2 focus:ring-[#6259CA]/40';

        $pct = fn ($n) => $totalEmployees > 0 ? round($n / $totalEmployees * 100) : 0;

        // Kartu statistik berbentuk ring (persentase dari total)
        $ringStats = [
            ['label' => 'Karyawan Aktif', 'value' => $activeEmployees,   'color' => '#22C03C', 'text' => '#1E9E32'],
            ['label' => 'Tidak Aktif',    'value' => $inactiveEmployees, 'color' => '#A69FFF', 'text' => '#6259CA'],
            ['label' => 'Resign',         'value' => $resignedEmployees, 'color' => '#F16D75', 'text' => '#E04855'],
        ];

        $typeLabels = [
            'permanent' => 'Tetap',
            'contract' => 'Kontrak',
            'internship' => 'Magang',
        ];

        $statusLabels = [
            'active' => 'Aktif',
            'inactive' => 'Tidak Aktif',
            'resigned' => 'Resign',
            'terminated' => 'Diberhentikan',
        ];

        $statusColors = [
            'active'     => 'bg-[#22C03C]/10 text-[#1E9E32]',
            'inactive'   => 'bg-[#7B80A0]/15 text-[#5B6082]',
            'resigned'   => 'bg-[#6259CA]/10 text-[#6259CA]',
            'terminated' => 'bg-[#F16D75]/10 text-[#E04855]',
        ];

        $dotColors = [
            'active' => '#22C03C',
            'inactive' => '#7B80A0',
            'resigned' => '#6259CA',
            'terminated' => '#F16D75',
        ];
    @endphp

    <div class="space-y-6">

        {{-- ================= HEADER ================= --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-bold text-[#11152B]">
                    Employee Management
                </h1>

                <p class="mt-1 text-sm text-[#7B80A0]">
                    Kelola seluruh data dan informasi karyawan perusahaan.
                </p>
            </div>

            <a href="{{ route('hr.employees.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#6259CA] px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-[#6259CA]/30 transition hover:bg-[#7168D6]">

                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M12 5v14m-7-7h14"/>
                </svg>

                Tambah Karyawan
            </a>
        </div>

        {{-- ================= ALERT ================= --}}
        @if (session('error'))
            <div class="flex items-center gap-3 rounded-xl bg-[#F16D75]/10 px-5 py-4 text-sm font-medium text-[#E04855]">

                <svg class="h-5 w-5 shrink-0" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round"
                    viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 8v4m0 4h.01"/>
                </svg>

                {{ session('error') }}
            </div>
        @endif

        {{-- ================= STATISTIK ================= --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Total Karyawan --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#6259CA] to-[#7A71DB] p-5 text-white shadow-[0_10px_24px_rgba(98,89,202,0.30)]">

                <div class="pointer-events-none absolute -right-8 -top-10 h-32 w-32 rounded-full bg-white/10"></div>

                <div class="pointer-events-none absolute -bottom-12 right-6 h-24 w-24 rounded-full bg-[#F16D75]/30 blur-xl"></div>

                <div class="relative flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-white/80">
                            Total Karyawan
                        </p>

                        <h3 class="mt-2 text-3xl font-bold leading-none">
                            {{ number_format($totalEmployees) }}
                        </h3>

                        <p class="mt-2 text-xs text-white/75">
                            terdaftar di NEXHRIS
                        </p>
                    </div>

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-white/15">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 015-3.87M16 3.13a4 4 0 010 7.75M8 3.13a4 4 0 000 7.75M12 14a4 4 0 100-8 4 4 0 000 8z"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Aktif / Tidak Aktif / Resign --}}
            @foreach ($ringStats as $stat)
                @php
                    $p = $pct($stat['value']);
                @endphp

                <div class="{{ $card }} flex items-center justify-between gap-3 p-5 transition hover:-translate-y-0.5 hover:shadow-[0_10px_28px_rgba(98,89,202,0.14)]">

                    <div class="min-w-0">
                        <p class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-[#7B80A0]">

                            <span class="h-2 w-2 rounded-full"
                                style="background: {{ $stat['color'] }}">
                            </span>

                            {{ $stat['label'] }}
                        </p>

                        <h3 class="mt-2 text-3xl font-bold leading-none text-[#11152B]">
                            {{ number_format($stat['value']) }}
                        </h3>

                        <p class="mt-2 text-xs text-[#7B80A0]">
                            dari {{ number_format($totalEmployees) }} karyawan
                        </p>
                    </div>

                    <div class="relative h-14 w-14 shrink-0 rounded-full"
                        style="background: conic-gradient({{ $stat['color'] }} {{ $p }}%, #F2F4F9 0)">

                        <div class="absolute inset-[6px] flex items-center justify-center rounded-full bg-white text-[11px] font-bold"
                            style="color: {{ $stat['text'] }}">
                            {{ $p }}%
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        {{-- ================= EMPLOYEE DIRECTORY ================= --}}
        <div class="{{ $card }} overflow-hidden">

            {{-- Header --}}
            <div class="flex flex-col justify-between gap-3 px-6 pt-6 sm:flex-row sm:items-center">

                <div>
                    <h2 class="text-base font-bold text-[#11152B]">
                        Employee Directory
                    </h2>

                    <p class="mt-1 text-sm text-[#7B80A0]">
                        Daftar seluruh karyawan yang terdaftar di NEXHRIS.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">

                    <span class="rounded-lg bg-[#6259CA]/10 px-3 py-2 text-xs font-semibold text-[#6259CA]">
                        {{ number_format($employees->total()) }} data
                    </span>

                    {{-- Export PDF (mengikuti filter yang sedang aktif) --}}
                    <a href="{{ route('administrator.employees.export-pdf', request()->query()) }}"
                        title="Export PDF sesuai filter yang sedang aktif"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#F16D75]/10 px-4 py-2 text-sm font-semibold text-[#E04855] transition hover:bg-[#F16D75] hover:text-white">

                        <svg class="h-4 w-4" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M6 3h9l4 4v14H6a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                            <path d="M14 3v5h5M8 13h8M8 17h5"/>
                        </svg>

                        Export PDF
                    </a>

                </div>
            </div>

            {{-- ================= SEARCH & FILTER ================= --}}
            <form action="{{ route('administrator.employees.index') }}"
                method="GET"
                class="mx-6 mt-5 grid grid-cols-1 gap-4 rounded-2xl bg-[#F2F4F9] p-4 md:grid-cols-2 lg:grid-cols-6">

                {{-- Pencarian --}}
                <div class="lg:col-span-2">
                    <label class="mb-1.5 block text-xs font-semibold text-[#7B80A0]">
                        Pencarian
                    </label>

                    <div class="relative">
                        <svg class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#9AA0BC]"
                            fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round"
                            viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="M16 16l4 4"/>
                        </svg>

                        <input type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Nama, kode, atau email..."
                            class="{{ $input }} pl-10">
                    </div>
                </div>

                {{-- Departemen --}}
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#7B80A0]">
                        Departemen
                    </label>

                    <select name="department" class="{{ $input }}">
                        <option value="">Semua Departemen</option>

                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}"
                                @selected(request('department') == $department->id)>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status --}}
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#7B80A0]">
                        Status
                    </label>

                    <select name="status" class="{{ $input }}">
                        <option value="">Semua Status</option>

                        <option value="active"
                            @selected(request('status') === 'active')>
                            Aktif
                        </option>

                        <option value="inactive"
                            @selected(request('status') === 'inactive')>
                            Tidak Aktif
                        </option>

                        <option value="resigned"
                            @selected(request('status') === 'resigned')>
                            Resign
                        </option>

                        <option value="terminated"
                            @selected(request('status') === 'terminated')>
                            Diberhentikan
                        </option>
                    </select>
                </div>

                {{-- Tipe Kepegawaian --}}
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#7B80A0]">
                        Tipe Kepegawaian
                    </label>

                    <select name="employment_type" class="{{ $input }}">
                        <option value="">Semua Tipe</option>

                        <option value="permanent"
                            @selected(request('employment_type') === 'permanent')>
                            Tetap
                        </option>

                        <option value="contract"
                            @selected(request('employment_type') === 'contract')>
                            Kontrak
                        </option>

                        <option value="internship"
                            @selected(request('employment_type') === 'internship')>
                            Magang
                        </option>
                    </select>
                </div>

                {{-- Jumlah Data --}}
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#7B80A0]">
                        Tampilkan Data
                    </label>

                    <select name="per_page" class="{{ $input }}">
                        <option value="10" @selected($perPage === '10')>
                            10 Data
                        </option>

                        <option value="15" @selected($perPage === '15')>
                            15 Data
                        </option>

                        <option value="20" @selected($perPage === '20')>
                            20 Data
                        </option>

                        <option value="50" @selected($perPage === '50')>
                            50 Data
                        </option>

                        <option value="all" @selected($perPage === 'all')>
                            Semua Data
                        </option>
                    </select>
                </div>

                {{-- Tombol Filter --}}
                <div class="flex items-center gap-2 md:col-span-2 lg:col-span-6">

                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#6259CA] px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-[#6259CA]/25 transition hover:bg-[#7168D6]">

                        <svg class="h-4 w-4" fill="none"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"
                            viewBox="0 0 24 24">
                            <path d="M3 4h18M6 9h12m-9 5h6m-4 5h2"/>
                        </svg>

                        Terapkan Filter
                    </button>

                    <a href="{{ route('administrator.employees.index') }}"
                        class="rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-[#7B80A0] shadow-sm transition hover:text-[#11152B]">
                        Reset
                    </a>
                </div>
            </form>

            {{-- ================= EMPLOYEE TABLE ================= --}}
            <div class="mt-5 overflow-x-auto px-6">

                <table class="w-full min-w-[1000px] text-left text-sm">

                    <thead>
                        <tr class="bg-[#F2F4F9] text-xs uppercase tracking-wide text-[#7B80A0]">

                            <th class="rounded-l-xl px-4 py-3.5 font-semibold">
                                Karyawan
                            </th>

                            <th class="px-4 py-3.5 font-semibold">
                                Departemen
                            </th>

                            <th class="px-4 py-3.5 font-semibold">
                                Posisi
                            </th>

                            <th class="px-4 py-3.5 font-semibold">
                                Tipe
                            </th>

                            <th class="px-4 py-3.5 font-semibold">
                                Bergabung
                            </th>

                            <th class="px-4 py-3.5 font-semibold">
                                Status
                            </th>

                            <th class="rounded-r-xl px-4 py-3.5 text-center font-semibold">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#F2F4F9]">

                        @forelse ($employees as $employee)

                            <tr class="transition-colors hover:bg-[#F2F4F9]/50">

                                {{-- Karyawan --}}
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-3">

                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-full bg-[#6259CA] text-sm font-bold text-white">

                                            @if ($employee->photo)
                                                <img src="{{ asset('storage/' . $employee->photo) }}"
                                                    alt="{{ $employee->full_name }}"
                                                    class="h-full w-full object-cover">
                                            @else
                                                {{ strtoupper(substr($employee->full_name, 0, 1)) }}
                                            @endif

                                        </div>

                                        <div class="min-w-0">

                                            <p class="truncate font-semibold text-[#11152B]">
                                                {{ $employee->full_name }}
                                            </p>

                                            <p class="mt-0.5 truncate text-xs text-[#7B80A0]">
                                                {{ $employee->email }}
                                            </p>

                                            <span class="mt-1 inline-block rounded-md bg-[#6259CA]/10 px-2 py-0.5 text-[11px] font-semibold text-[#6259CA]">
                                                {{ $employee->employee_code }}
                                            </span>

                                        </div>
                                    </div>
                                </td>

                                {{-- Departemen --}}
                                <td class="px-4 py-4 text-[#7B80A0]">
                                    {{ $employee->department->name ?? '-' }}
                                </td>

                                {{-- Posisi --}}
                                <td class="px-4 py-4 text-[#7B80A0]">
                                    {{ $employee->position->name ?? '-' }}
                                </td>

                                {{-- Tipe Kepegawaian --}}
                                <td class="px-4 py-4">
                                    <span class="rounded-lg bg-[#F2F4F9] px-3 py-1.5 text-xs font-medium text-[#5B6082]">
                                        {{ $typeLabels[$employee->employment_type] ?? '-' }}
                                    </span>
                                </td>

                                {{-- Tanggal Bergabung --}}
                                <td class="whitespace-nowrap px-4 py-4 text-[#7B80A0]">
                                    {{ $employee->hire_date?->format('d M Y') ?? '-' }}
                                </td>

                                {{-- Status --}}
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold {{ $statusColors[$employee->employment_status] ?? 'bg-[#7B80A0]/15 text-[#5B6082]' }}">

                                        <span class="h-1.5 w-1.5 rounded-full"
                                            style="background: {{ $dotColors[$employee->employment_status] ?? '#7B80A0' }}">
                                        </span>

                                        {{ $statusLabels[$employee->employment_status] ?? ucfirst($employee->employment_status) }}
                                    </span>
                                </td>

                                {{-- Aksi --}}
                                <td class="px-4 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        {{-- Detail --}}
                                        <a href="{{ route('administrator.employees.show', $employee->id) }}"
                                            title="Lihat Detail"
                                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#6259CA]/10 text-[#6259CA] transition hover:bg-[#6259CA] hover:text-white">

                                            <svg class="h-4 w-4" fill="none"
                                                stroke="currentColor" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                viewBox="0 0 24 24">
                                                <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>

                                        {{-- Edit --}}
                                        <a href="{{ route('administrator.employees.edit', $employee->id) }}"
                                            title="Edit Karyawan"
                                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#22C03C]/10 text-[#1E9E32] transition hover:bg-[#22C03C] hover:text-white">

                                            <svg class="h-4 w-4" fill="none"
                                                stroke="currentColor" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                viewBox="0 0 24 24">
                                                <path d="M16.862 4.487l2.651 2.651M4 20l4.5-1 11-11a1.875 1.875 0 00-2.652-2.652l-11 11L4 20z"/>
                                            </svg>
                                        </a>

                                        {{-- Nonaktifkan / Arsipkan --}}
                                        @if ($employee->employment_status === 'active')

                                            <form action="{{ route('administrator.employees.deactivate', $employee->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menonaktifkan {{ addslashes($employee->full_name) }}? Akun login karyawan yang terhubung juga akan dinonaktifkan.')">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                    title="Nonaktifkan Karyawan"
                                                    class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#7B80A0]/15 text-[#5B6082] transition hover:bg-[#5B6082] hover:text-white">

                                                    <svg class="h-4 w-4" fill="none"
                                                        stroke="currentColor" stroke-width="1.8"
                                                        stroke-linecap="round" stroke-linejoin="round"
                                                        viewBox="0 0 24 24">
                                                        <circle cx="12" cy="12" r="9"/>
                                                        <path d="M8 12h8"/>
                                                    </svg>
                                                </button>
                                            </form>

                                        @else

                                            <form action="{{ route('administrator.employees.destroy', $employee->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin mengarsipkan data {{ addslashes($employee->full_name) }}? Data akan disembunyikan dari Employee Directory, tetapi tetap tersimpan di database.')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    title="Arsipkan Karyawan"
                                                    class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#F16D75]/10 text-[#E04855] transition hover:bg-[#F16D75] hover:text-white">

                                                    <svg class="h-4 w-4" fill="none"
                                                        stroke="currentColor" stroke-width="1.8"
                                                        stroke-linecap="round" stroke-linejoin="round"
                                                        viewBox="0 0 24 24">
                                                        <path d="M3 6h18M8 6V4h8v2m-9 0l1 14h8l1-14M10 11v5m4-5v5"/>
                                                    </svg>
                                                </button>
                                            </form>

                                        @endif

                                    </div>
                                </td>
                            </tr>

                        @empty

                            {{-- Data Kosong --}}
                            <tr>
                                <td colspan="7" class="px-5 py-16 text-center">

                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#6259CA]/10 text-[#6259CA]">

                                        <svg class="h-8 w-8" fill="none"
                                            stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            viewBox="0 0 24 24">
                                            <path d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 015-3.87M16 3.13a4 4 0 010 7.75M8 3.13a4 4 0 000 7.75M12 14a4 4 0 100-8 4 4 0 000 8z"/>
                                        </svg>

                                    </div>

                                    <p class="mt-4 font-semibold text-[#11152B]">
                                        Data karyawan tidak ditemukan.
                                    </p>

                                    <p class="mt-1 text-sm text-[#7B80A0]">
                                        Coba ubah kata pencarian atau filter yang digunakan.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- ================= PAGINATION ================= --}}
            @if ($employees->total() > 0)

                <div class="mt-3 border-t border-[#F2F4F9] px-6 py-5">

                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                        {{-- Informasi jumlah data --}}
                        <div class="text-xs leading-relaxed text-[#7B80A0]">

                            Menampilkan

                            <span class="font-bold text-[#11152B]">
                                {{ number_format($employees->firstItem() ?? 0) }}
                                –
                                {{ number_format($employees->lastItem() ?? 0) }}
                            </span>

                            dari

                            <span class="font-bold text-[#11152B]">
                                {{ number_format($employees->total()) }}
                            </span>

                            karyawan

                            @if ($perPage === 'all')
                                <span class="ml-1 inline-block rounded-md bg-[#6259CA]/10 px-2 py-1 font-semibold text-[#6259CA]">
                                    Semua data ditampilkan
                                </span>
                            @endif

                        </div>

                        {{-- Navigasi halaman --}}
                        @if ($employees->hasPages())

                            <div class="flex flex-wrap items-center gap-2">

                                {{-- Halaman sebelumnya --}}
                                @if ($employees->onFirstPage())

                                    <span class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-xl border border-[#E8EAF2] text-[#C5C8D6]">

                                        <svg class="h-4 w-4" fill="none"
                                            stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path d="m15 18-6-6 6-6"/>
                                        </svg>

                                    </span>

                                @else

                                    <a href="{{ $employees->previousPageUrl() }}"
                                        class="flex h-9 w-9 items-center justify-center rounded-xl border border-[#E8EAF2] text-[#5B6082] transition hover:border-[#6259CA] hover:bg-[#6259CA] hover:text-white">

                                        <svg class="h-4 w-4" fill="none"
                                            stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path d="m15 18-6-6 6-6"/>
                                        </svg>

                                    </a>

                                @endif

                                {{-- Nomor halaman --}}
                                @foreach ($employees->getUrlRange(
                                    max(1, $employees->currentPage() - 1),
                                    min($employees->lastPage(), $employees->currentPage() + 1)
                                ) as $page => $url)

                                    <a href="{{ $url }}"
                                        class="flex h-9 min-w-9 items-center justify-center rounded-xl px-3 text-xs font-semibold transition
                                        {{ $employees->currentPage() === $page
                                            ? 'bg-[#6259CA] text-white shadow-md shadow-[#6259CA]/20'
                                            : 'border border-[#E8EAF2] text-[#7B80A0] hover:border-[#6259CA] hover:text-[#6259CA]' }}">

                                        {{ $page }}

                                    </a>

                                @endforeach

                                {{-- Halaman berikutnya --}}
                                @if ($employees->hasMorePages())

                                    <a href="{{ $employees->nextPageUrl() }}"
                                        class="flex h-9 w-9 items-center justify-center rounded-xl border border-[#E8EAF2] text-[#5B6082] transition hover:border-[#6259CA] hover:bg-[#6259CA] hover:text-white">

                                        <svg class="h-4 w-4" fill="none"
                                            stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path d="m9 18 6-6-6-6"/>
                                        </svg>

                                    </a>

                                @else

                                    <span class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-xl border border-[#E8EAF2] text-[#C5C8D6]">

                                        <svg class="h-4 w-4" fill="none"
                                            stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path d="m9 18 6-6-6-6"/>
                                        </svg>

                                    </span>

                                @endif

                            </div>

                        @endif

                    </div>
                </div>

            @endif

        </div>

    </div>

    @endsection