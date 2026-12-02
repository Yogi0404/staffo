@extends('layouts.administrator.app')

@section('title', 'Detail Karyawan')
@section('page-title', 'Detail Karyawan')

@section('content')

@php
    /*
     * Palet: navy #11152B | ungu #6259CA | bg #F2F4F9 | coral #F16D75 | hijau #22C03C
     */
    $card = 'rounded-2xl bg-white shadow-[0_4px_20px_rgba(17,21,43,0.05)]';

    $statusLabels = [
        'active' => 'Aktif',
        'inactive' => 'Tidak Aktif',
        'resigned' => 'Resign',
        'terminated' => 'Diberhentikan',
    ];

    $typeLabels = [
        'permanent' => 'Karyawan Tetap',
        'contract' => 'Karyawan Kontrak',
        'internship' => 'Magang',
    ];

    $historyLabels = [
        'initial' => 'Penambahan Karyawan',
        'promotion' => 'Promosi Jabatan',
        'transfer' => 'Perpindahan Departemen',
        'demotion' => 'Penurunan Jabatan',
        'status_change' => 'Perubahan Status',
    ];

    $statusColor = [
        'active'     => 'bg-[#22C03C]/10 text-[#1E9E32]',
        'inactive'   => 'bg-[#7B80A0]/15 text-[#5B6082]',
        'resigned'   => 'bg-[#6259CA]/10 text-[#6259CA]',
        'terminated' => 'bg-[#F16D75]/10 text-[#E04855]',
    ];
    $dotColor = [
        'active' => '#22C03C', 'inactive' => '#7B80A0',
        'resigned' => '#6259CA', 'terminated' => '#F16D75',
    ];

    $st = $employee->employment_status;

    // Ringkasan di bawah profil
    $facts = [
        ['label' => 'Departemen', 'value' => $employee->department->name ?? '-',
         'icon' => '<path d="M3 7h18M5 7V5a2 2 0 012-2h10a2 2 0 012 2v2M5 7v12a2 2 0 002 2h10a2 2 0 002-2V7"/>'],
        ['label' => 'Posisi', 'value' => $employee->position->name ?? '-',
         'icon' => '<path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z"/>'],
        ['label' => 'Tanggal Bergabung', 'value' => $employee->hire_date?->format('d M Y') ?? '-',
         'icon' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>'],
        ['label' => 'Tipe Kepegawaian', 'value' => $typeLabels[$employee->employment_type] ?? '-',
         'icon' => '<path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-13a4 4 0 11-8 0 4 4 0 018 0zm2 5a4 4 0 014 4v4"/>'],
    ];
@endphp

<div class="space-y-6">

    {{-- ================= HEADER ================= --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <div class="mb-1.5 flex items-center gap-2 text-sm text-[#7B80A0]">
                <a href="{{ route('administrator.employees.index') }}" class="transition hover:text-[#6259CA]">
                    Employee Management
                </a>
                <span>/</span>
                <span class="font-medium text-[#11152B]">Detail Karyawan</span>
            </div>

            <h1 class="text-xl font-bold text-[#11152B]">Detail Karyawan</h1>
            <p class="mt-1 text-sm text-[#7B80A0]">Informasi lengkap dan riwayat kepegawaian karyawan.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('administrator.employees.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-[#7B80A0] shadow-sm transition hover:text-[#11152B]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali
            </a>

            <a href="{{ route('administrator.employees.edit', $employee->id) }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#6259CA] px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-[#6259CA]/30 transition hover:bg-[#7168D6]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M16.862 4.487l2.651 2.651M4 20l4.5-1 11-11a1.875 1.875 0 00-2.652-2.652l-11 11L4 20z"/>
                </svg>
                Edit
            </a>
        </div>

    </div>


    {{-- ================= PROFIL ================= --}}
    <div class="{{ $card }} p-6 sm:p-8">

        <div class="flex flex-col gap-8 lg:flex-row lg:items-center">

            {{-- Identitas --}}
            <div class="flex items-center gap-5 lg:w-[44%]">

                <div class="flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-gradient-to-br from-[#6259CA] to-[#8A82E8] shadow-lg shadow-[#6259CA]/25">
                    @if ($employee->photo)
                        <img src="{{ asset('storage/' . $employee->photo) }}"
                            alt="{{ $employee->full_name }}"
                            class="h-full w-full object-cover">
                    @else
                        <span class="text-4xl font-bold text-white">
                            {{ strtoupper(substr($employee->full_name, 0, 1)) }}
                        </span>
                    @endif
                </div>

                <div class="min-w-0">
                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $statusColor[$st] ?? 'bg-[#7B80A0]/15 text-[#5B6082]' }}">
                        <span class="h-1.5 w-1.5 rounded-full" style="background: {{ $dotColor[$st] ?? '#7B80A0' }}"></span>
                        {{ $statusLabels[$st] ?? ucfirst($st) }}
                    </span>

                    <h2 class="mt-2 text-2xl font-bold leading-tight text-[#11152B]">{{ $employee->full_name }}</h2>

                    <div class="mt-2 flex flex-wrap items-center gap-x-2.5 gap-y-1.5 text-sm text-[#7B80A0]">
                        <span class="rounded-md bg-[#6259CA]/10 px-2 py-0.5 text-xs font-semibold text-[#6259CA]">
                            {{ $employee->employee_code }}
                        </span>
                        <span>{{ $employee->position->name ?? '-' }}</span>
                    </div>
                </div>

            </div>

            {{-- Garis pemisah --}}
            <div class="hidden w-px self-stretch bg-[#F2F4F9] lg:block"></div>
            <div class="h-px bg-[#F2F4F9] lg:hidden"></div>

            {{-- Ringkasan --}}
            <div class="grid flex-1 grid-cols-1 gap-3 sm:grid-cols-2">
                @foreach ($facts as $fact)
                    <div class="flex items-center gap-3 rounded-xl p-3.5 ring-1 ring-[#EEF0F7]">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#6259CA]/10 text-[#6259CA]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                {!! $fact['icon'] !!}
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold uppercase tracking-wide text-[#7B80A0]">{{ $fact['label'] }}</p>
                            <p class="mt-0.5 truncate text-sm font-bold text-[#11152B]">{{ $fact['value'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>

    </div>


    {{-- ================= KONTEN 2 KOLOM ================= --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- ===== KIRI ===== --}}
        <div class="space-y-6 xl:col-span-2">

            {{-- Informasi Pribadi --}}
            <div class="{{ $card }}">
                <div class="px-6 pt-6">
                    <h3 class="text-base font-bold text-[#11152B]">Informasi Pribadi</h3>
                    <p class="mt-1 text-sm text-[#7B80A0]">Data identitas dan kontak karyawan.</p>
                </div>

                <dl class="grid grid-cols-1 gap-x-8 gap-y-5 p-6 md:grid-cols-2">
                    <div>
                        <dt class="text-xs font-medium text-[#7B80A0]">Nama Lengkap</dt>
                        <dd class="mt-1 text-sm font-semibold text-[#11152B]">{{ $employee->full_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#7B80A0]">Email</dt>
                        <dd class="mt-1 break-all text-sm font-semibold text-[#11152B]">{{ $employee->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#7B80A0]">Nomor Telepon</dt>
                        <dd class="mt-1 text-sm font-semibold text-[#11152B]">{{ $employee->phone ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#7B80A0]">Jenis Kelamin</dt>
                        <dd class="mt-1 text-sm font-semibold text-[#11152B]">
                            {{ $employee->gender === 'male' ? 'Laki-laki' : ($employee->gender === 'female' ? 'Perempuan' : '-') }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#7B80A0]">Tanggal Lahir</dt>
                        <dd class="mt-1 text-sm font-semibold text-[#11152B]">{{ $employee->birth_date?->format('d M Y') ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#7B80A0]">Alamat</dt>
                        <dd class="mt-1 text-sm font-semibold text-[#11152B]">{{ $employee->address ?: '-' }}</dd>
                    </div>
                </dl>
            </div>


            {{-- Informasi Pekerjaan --}}
            <div class="{{ $card }}">
                <div class="px-6 pt-6">
                    <h3 class="text-base font-bold text-[#11152B]">Informasi Pekerjaan</h3>
                    <p class="mt-1 text-sm text-[#7B80A0]">Penempatan dan informasi kepegawaian.</p>
                </div>

                <dl class="grid grid-cols-1 gap-x-8 gap-y-5 p-6 md:grid-cols-2">
                    <div>
                        <dt class="text-xs font-medium text-[#7B80A0]">Kode Karyawan</dt>
                        <dd class="mt-1 text-sm font-semibold text-[#6259CA]">{{ $employee->employee_code }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#7B80A0]">Departemen</dt>
                        <dd class="mt-1 text-sm font-semibold text-[#11152B]">{{ $employee->department->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#7B80A0]">Posisi</dt>
                        <dd class="mt-1 text-sm font-semibold text-[#11152B]">{{ $employee->position->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#7B80A0]">Atasan Langsung</dt>
                        <dd class="mt-1 text-sm font-semibold text-[#11152B]">{{ $supervisor->full_name ?? 'Tidak ada atasan' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#7B80A0]">Tanggal Bergabung</dt>
                        <dd class="mt-1 text-sm font-semibold text-[#11152B]">{{ $employee->hire_date?->format('d M Y') ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#7B80A0]">Tipe Kepegawaian</dt>
                        <dd class="mt-1 text-sm font-semibold text-[#11152B]">{{ $typeLabels[$employee->employment_type] ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#7B80A0]">Status Kepegawaian</dt>
                        <dd class="mt-1 text-sm font-semibold text-[#11152B]">{{ $statusLabels[$st] ?? '-' }}</dd>
                    </div>
                </dl>
            </div>


            {{-- Kontrak Kerja --}}
            <div class="{{ $card }} overflow-hidden">
                <div class="px-6 pt-6">
                    <h3 class="text-base font-bold text-[#11152B]">Kontrak Kerja</h3>
                    <p class="mt-1 text-sm text-[#7B80A0]">Daftar kontrak kerja yang tercatat pada sistem.</p>
                </div>

                <div class="mt-5 overflow-x-auto px-6 pb-6">
                    <table class="w-full min-w-[650px] text-left text-sm">
                        <thead>
                            <tr class="bg-[#F2F4F9] text-xs uppercase tracking-wide text-[#7B80A0]">
                                <th class="rounded-l-xl px-4 py-3 font-semibold">Nomor Kontrak</th>
                                <th class="px-4 py-3 font-semibold">Jenis</th>
                                <th class="px-4 py-3 font-semibold">Mulai</th>
                                <th class="px-4 py-3 font-semibold">Berakhir</th>
                                <th class="rounded-r-xl px-4 py-3 font-semibold">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#F2F4F9]">
                            @forelse ($contracts as $contract)
                                <tr class="transition-colors hover:bg-[#F2F4F9]/50">
                                    <td class="px-4 py-3.5 font-semibold text-[#11152B]">{{ $contract->contract_number }}</td>

                                    <td class="px-4 py-3.5 text-[#7B80A0]">
                                        {{ ucfirst(str_replace('_', ' ', $contract->contract_type)) }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3.5 text-[#7B80A0]">
                                        {{ $contract->start_date ? \Carbon\Carbon::parse($contract->start_date)->format('d M Y') : '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3.5 text-[#7B80A0]">
                                        {{ $contract->end_date ? \Carbon\Carbon::parse($contract->end_date)->format('d M Y') : 'Tidak ditentukan' }}
                                    </td>

                                    <td class="px-4 py-3.5">
                                        @php
                                            $contractColor = match($contract->status) {
                                                'active'     => 'bg-[#22C03C]/10 text-[#1E9E32]',
                                                'expired'    => 'bg-[#6259CA]/10 text-[#6259CA]',
                                                'terminated' => 'bg-[#F16D75]/10 text-[#E04855]',
                                                default      => 'bg-[#7B80A0]/15 text-[#5B6082]',
                                            };
                                        @endphp

                                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $contractColor }}">
                                            {{ ucfirst($contract->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-10 text-center">
                                        <p class="font-medium text-[#11152B]">Belum ada kontrak kerja.</p>
                                        <p class="mt-1 text-xs text-[#7B80A0]">Data kontrak karyawan akan muncul di sini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>


        {{-- ===== KANAN ===== --}}
        <div class="space-y-6">

            {{-- Akun Login --}}
            <div class="{{ $card }}">
                <div class="px-6 pt-6">
                    <h3 class="text-base font-bold text-[#11152B]">Akun Login</h3>
                    <p class="mt-1 text-sm text-[#7B80A0]">Akun untuk masuk ke sistem NEXHRIS.</p>
                </div>

                <div class="p-6">

                    @if ($employee->user)

                        <div class="flex items-center gap-3">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#6259CA]/10 text-[#6259CA]">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 016-6h4a6 6 0 016 6v1"/>
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <p class="truncate font-semibold text-[#11152B]">{{ $employee->user->name }}</p>
                                <p class="mt-0.5 truncate text-sm text-[#7B80A0]">{{ $employee->user->email }}</p>
                            </div>
                        </div>

                        <div class="mt-4">
                            @if ($employee->user->is_active)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#22C03C]/10 px-3 py-1.5 text-xs font-semibold text-[#1E9E32]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#22C03C]"></span>
                                    Akun Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F16D75]/10 px-3 py-1.5 text-xs font-semibold text-[#E04855]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#F16D75]"></span>
                                    Akun Nonaktif
                                </span>
                            @endif
                        </div>

                        <p class="mt-4 rounded-xl bg-[#F2F4F9] p-4 text-sm leading-relaxed text-[#7B80A0]">
                            Akun ini sudah terhubung dengan profil karyawan dan dapat digunakan untuk login sesuai status akun.
                        </p>

                    @else

                        <div class="flex items-start gap-3 rounded-xl bg-[#F16D75]/10 p-4">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#E04855]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M12 9v4m0 4h.01M10.3 3.86l-8.1 14A2 2 0 004 21h16a2 2 0 001.8-3.14l-8.1-14a2 2 0 00-3.4 0z"/>
                            </svg>

                            <div>
                                <p class="text-sm font-semibold text-[#E04855]">Belum Terhubung dengan Akun Login</p>
                                <p class="mt-1 text-sm leading-relaxed text-[#7B80A0]">
                                    Karyawan ini belum memiliki akun untuk masuk ke sistem NEXHRIS.
                                    Silakan hubungkan melalui menu Edit Karyawan.
                                </p>
                            </div>
                        </div>

                    @endif

                </div>
            </div>


            {{-- Riwayat Karyawan (tampil 3 terbaru, sisanya bisa dibuka) --}}
            @php
                $histLimit = 3;
                $histTotal = $histories->count();
            @endphp

            <div class="{{ $card }}">
                <div class="flex items-start justify-between gap-3 px-6 pt-6">
                    <div>
                        <h3 class="text-base font-bold text-[#11152B]">Riwayat Karyawan</h3>
                        <p class="mt-1 text-sm text-[#7B80A0]">Perubahan jabatan, departemen, dan status.</p>
                    </div>

                    @if ($histTotal > 0)
                        <span class="shrink-0 rounded-lg bg-[#6259CA]/10 px-2.5 py-1 text-xs font-semibold text-[#6259CA]">
                            {{ $histTotal }} catatan
                        </span>
                    @endif
                </div>

                <div class="p-6">

                    <div id="hist-list" class="{{ $histTotal > $histLimit ? 'max-h-[26rem] overflow-y-auto pr-2' : '' }}">
                        @forelse ($histories as $history)

                            <div class="relative flex gap-4 pb-6 last:pb-0"
                                @if ($loop->index >= $histLimit) data-hist-extra @endif>

                                <div class="flex flex-col items-center">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#6259CA] text-white shadow-md shadow-[#6259CA]/30">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                            <path d="M12 6v6l4 2m5-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>

                                    @if (!$loop->last)
                                        <div class="mt-2 w-0.5 flex-1 rounded-full bg-[#E1E4F0]"></div>
                                    @endif
                                </div>

                                <div class="min-w-0 flex-1">

                                    <h4 class="text-sm font-bold text-[#11152B]">
                                        {{ $historyLabels[$history->change_type] ?? ucfirst(str_replace('_', ' ', $history->change_type)) }}
                                    </h4>

                                    <p class="mt-0.5 text-xs text-[#7B80A0]">
                                        Berlaku sejak
                                        {{ $history->effective_date ? \Carbon\Carbon::parse($history->effective_date)->format('d M Y') : '-' }}
                                        · {{ $history->changed_by_name ?? 'Sistem' }}
                                    </p>

                                    @if ($history->previous_department || $history->new_department)
                                        <p class="mt-3 text-sm text-[#7B80A0]">
                                            Departemen:
                                            <span class="font-medium text-[#11152B]">{{ $history->previous_department ?? '-' }}</span>
                                            →
                                            <span class="font-semibold text-[#6259CA]">{{ $history->new_department ?? '-' }}</span>
                                        </p>
                                    @endif

                                    @if ($history->previous_position || $history->new_position)
                                        <p class="mt-1 text-sm text-[#7B80A0]">
                                            Posisi:
                                            <span class="font-medium text-[#11152B]">{{ $history->previous_position ?? '-' }}</span>
                                            →
                                            <span class="font-semibold text-[#6259CA]">{{ $history->new_position ?? '-' }}</span>
                                        </p>
                                    @endif

                                    @if ($history->notes)
                                        <p class="mt-2 rounded-lg bg-[#F2F4F9] px-3 py-2 text-sm text-[#7B80A0]">
                                            {{ $history->notes }}
                                        </p>
                                    @endif

                                </div>

                            </div>

                        @empty

                            <div class="py-6 text-center">
                                <p class="font-medium text-[#11152B]">Belum ada riwayat karyawan.</p>
                                <p class="mt-1 text-xs text-[#7B80A0]">Riwayat perubahan karyawan akan muncul di sini.</p>
                            </div>

                        @endforelse
                    </div>

                    @if ($histTotal > $histLimit)
                        <button type="button" id="hist-toggle" data-more="{{ $histTotal - $histLimit }}"
                            class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-[#6259CA]/10 px-4 py-3 text-sm font-semibold text-[#6259CA] transition hover:bg-[#6259CA] hover:text-white">
                            <span id="hist-toggle-text">Sembunyikan</span>
                            <svg id="hist-toggle-icon" class="h-4 w-4 rotate-180 transition-transform" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>
                    @endif

                </div>
            </div>

        </div>

    </div>

</div>

<script>
    (() => {
        const btn  = document.getElementById('hist-toggle');
        const list = document.getElementById('hist-list');
        if (!btn || !list) return;

        const text  = document.getElementById('hist-toggle-text');
        const icon  = document.getElementById('hist-toggle-icon');
        const extra = list.querySelectorAll('[data-hist-extra]');
        const more  = btn.dataset.more;
        let open = true; // default: semua riwayat tampil (tinggi dibatasi & bisa di-scroll)

        btn.addEventListener('click', () => {
            open = !open;
            extra.forEach(el => el.hidden = !open);
            // saat dibuka, tinggi dibatasi & bisa di-scroll agar halaman tidak memanjang
            list.classList.toggle('max-h-[26rem]', open);
            list.classList.toggle('overflow-y-auto', open);
            list.classList.toggle('pr-2', open);
            text.textContent = open ? 'Sembunyikan' : 'Lihat ' + more + ' riwayat lainnya';
            icon.style.transform = open ? 'rotate(180deg)' : 'rotate(0deg)';
            if (!open) list.scrollTop = 0;
        });
    })();
</script>

@endsection