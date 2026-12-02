@extends('layouts.employee.app')

@section('title', 'Overtime Management')

@section('content')

@php
    /*
     * Palet: navy #11152B | ungu #6259CA | bg #F2F4F9 | coral #F16D75 | hijau #22C03C
     * Semua angka ditampilkan sebagai bilangan bulat (jam & menit, tanpa desimal).
     */
    $card = 'rounded-2xl bg-white shadow-[0_4px_20px_rgba(17,21,43,0.05)]';

    $totalHours   = intdiv((int) $totalApprovedMinutes, 60);
    $totalMinutes = (int) $totalApprovedMinutes % 60;

    $statCards = [
        [
            'label'   => 'Menunggu Persetujuan',
            'value'   => number_format((int) $pendingCount),
            'unit'    => 'Pengajuan',
            'caption' => 'Pengajuan pending',
            'color'   => '#8A82E8', 'to' => '#A69FFF',
            'icon'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        ],
        [
            'label'   => 'Disetujui',
            'value'   => number_format((int) $approvedCount),
            'unit'    => 'Pengajuan',
            'caption' => 'Pengajuan approved',
            'color'   => '#22C03C', 'to' => '#5EDB74',
            'icon'    => '<circle cx="12" cy="12" r="9"/><path d="M8.5 12.5l2.5 2.5 4.5-5"/>',
        ],
        [
            'label'   => 'Ditolak',
            'value'   => number_format((int) $rejectedCount),
            'unit'    => 'Pengajuan',
            'caption' => 'Pengajuan rejected',
            'color'   => '#F16D75', 'to' => '#FF9AA0',
            'icon'    => '<circle cx="12" cy="12" r="9"/><path d="M9 9l6 6M15 9l-6 6"/>',
        ],
        [
            'solid'   => true,
            'label'   => 'Total Lembur Disetujui',
            'value'   => number_format($totalHours),
            'unit'    => 'Jam',
            'caption' => $totalMinutes . ' menit tambahan',
            'color'   => '#6259CA', 'to' => '#8A82E8',
            'icon'    => '<circle cx="12" cy="13" r="8"/><path d="M12 9v4l2.5 2M9 2h6"/>',
        ],
    ];

    $statusMap = [
        'pending'   => ['Menunggu',   'bg-[#6259CA]/10 text-[#6259CA]',   '#6259CA'],
        'approved'  => ['Disetujui',  'bg-[#22C03C]/10 text-[#1E9E32]',   '#22C03C'],
        'rejected'  => ['Ditolak',    'bg-[#F16D75]/10 text-[#E04855]',   '#F16D75'],
        'cancelled' => ['Dibatalkan', 'bg-[#7B80A0]/15 text-[#5B6082]',   '#7B80A0'],
    ];
@endphp

<div class="space-y-6">

    {{-- ================= HEADER ================= --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-xl font-bold text-[#11152B]">Overtime Management</h1>
            <p class="mt-1 text-sm text-[#7B80A0]">
                Kelola pengajuan lembur dan pantau status persetujuannya.
            </p>
        </div>

        <a href="{{ route('employee.overtimes.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#6259CA] px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-[#6259CA]/30 transition hover:bg-[#7168D6]">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M12 5v14m-7-7h14"/>
            </svg>
            Ajukan Lembur
        </a>
    </div>

    {{-- ================= ALERT ================= --}}
    @if (session('success'))
        <div class="flex items-center gap-3 rounded-xl bg-[#22C03C]/10 px-5 py-4 text-sm font-medium text-[#1E9E32]">
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.5 2.5L16 9.5"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="flex items-center gap-3 rounded-xl bg-[#F16D75]/10 px-5 py-4 text-sm font-medium text-[#E04855]">
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9"/><path d="M12 8v4m0 4h.01"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl bg-[#F16D75]/10 px-5 py-4">
            <div class="flex items-center gap-2 text-sm font-semibold text-[#E04855]">
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9"/><path d="M12 8v4m0 4h.01"/>
                </svg>
                Terjadi kesalahan:
            </div>
            <ul class="mt-2 list-inside list-disc space-y-1 pl-1 text-sm text-[#E04855]/90">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- ================= STATISTIK ================= --}}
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

                    <h3 class="mt-5 text-4xl font-bold leading-none {{ $solid ? '' : 'text-[#11152B]' }}">
                        {{ $c['value'] }}
                        <span class="ml-0.5 text-base font-semibold {{ $solid ? 'text-white/80' : 'text-[#7B80A0]' }}">{{ $c['unit'] }}</span>
                    </h3>

                    <p class="mt-3 text-xs {{ $solid ? 'text-white/75' : 'text-[#7B80A0]' }}">
                        {{ $c['caption'] }}
                    </p>

                </div>
            </div>
        @endforeach
    </div>


    {{-- ================= RIWAYAT ================= --}}
    <div class="{{ $card }} overflow-hidden">

        <div class="flex flex-col justify-between gap-2 px-6 pt-6 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-base font-bold text-[#11152B]">Riwayat Pengajuan Lembur</h2>
                <p class="mt-1 text-sm text-[#7B80A0]">Daftar seluruh pengajuan lembur yang pernah kamu buat.</p>
            </div>

            @if ($overtimeRequests->total() > 0)
                <span class="w-fit rounded-lg bg-[#6259CA]/10 px-3 py-1.5 text-xs font-semibold text-[#6259CA]">
                    {{ number_format($overtimeRequests->total()) }} pengajuan
                </span>
            @endif
        </div>

        @if ($overtimeRequests->count() > 0)

            <div class="mt-5 overflow-x-auto px-6">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-[#F2F4F9] text-xs uppercase tracking-wide text-[#7B80A0]">
                            <th class="whitespace-nowrap rounded-l-xl px-4 py-3.5 font-semibold">No.</th>
                            <th class="whitespace-nowrap px-4 py-3.5 font-semibold">Tanggal</th>
                            <th class="whitespace-nowrap px-4 py-3.5 font-semibold">Waktu Lembur</th>
                            <th class="whitespace-nowrap px-4 py-3.5 font-semibold">Durasi</th>
                            <th class="min-w-[200px] px-4 py-3.5 font-semibold">Alasan</th>
                            <th class="whitespace-nowrap px-4 py-3.5 font-semibold">Status</th>
                            <th class="whitespace-nowrap px-4 py-3.5 font-semibold">Disetujui Oleh</th>
                            <th class="whitespace-nowrap rounded-r-xl px-4 py-3.5 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#F2F4F9]">

                        @foreach ($overtimeRequests as $index => $overtime)
                            @php
                                $hours   = intdiv((int) $overtime->total_minutes, 60);
                                $minutes = (int) $overtime->total_minutes % 60;
                                [$stLabel, $stClass, $stDot] = $statusMap[$overtime->status]
                                    ?? [ucfirst($overtime->status), 'bg-[#7B80A0]/15 text-[#5B6082]', '#7B80A0'];
                            @endphp

                            <tr class="transition-colors hover:bg-[#F2F4F9]/50">

                                <td class="px-4 py-4 text-[#9AA0BC]">
                                    {{ $overtimeRequests->firstItem() + $index }}
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 font-semibold text-[#11152B]">
                                    {{ \Carbon\Carbon::parse($overtime->overtime_date)->translatedFormat('d M Y') }}
                                </td>

                                <td class="whitespace-nowrap px-4 py-4">
                                    <span class="inline-flex items-center gap-2 rounded-lg bg-[#F2F4F9] px-3 py-1.5 text-xs font-semibold tabular-nums text-[#11152B]">
                                        {{ substr($overtime->start_time, 0, 5) }}
                                        <svg class="h-3 w-3 text-[#9AA0BC]" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                        {{ substr($overtime->end_time, 0, 5) }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 font-semibold text-[#11152B]">
                                    @if ($hours > 0)
                                        {{ $hours }} jam
                                    @endif

                                    @if ($minutes > 0)
                                        {{ $minutes }} menit
                                    @endif

                                    @if ($hours === 0 && $minutes === 0)
                                        <span class="text-[#9AA0BC]">-</span>
                                    @endif
                                </td>

                                <td class="px-4 py-4">
                                    <p class="max-w-xs text-[#7B80A0]" title="{{ $overtime->reason }}">
                                        {{ \Illuminate\Support\Str::limit($overtime->reason, 70) }}
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-4 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold {{ $stClass }}">
                                        <span class="h-1.5 w-1.5 rounded-full" style="background: {{ $stDot }}"></span>
                                        {{ $stLabel }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 text-[#7B80A0]">
                                    {{ $overtime->approver?->name ?? '-' }}
                                </td>

                                <td class="whitespace-nowrap px-4 py-4 text-center">
                                    @if ($overtime->status === 'pending')
                                        <form action="{{ route('employee.overtimes.cancel', $overtime->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin membatalkan pengajuan lembur ini?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-lg bg-[#F16D75]/10 px-3 py-2 text-xs font-semibold text-[#E04855] transition hover:bg-[#F16D75] hover:text-white">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                                    <path d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                                Batalkan
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-[#9AA0BC]">Tidak ada aksi</span>
                                    @endif
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-2 flex flex-col justify-between gap-3 px-6 py-5 sm:flex-row sm:items-center">
                <p class="text-xs text-[#7B80A0]">
                    Menampilkan
                    <span class="font-semibold text-[#11152B]">{{ $overtimeRequests->firstItem() ?? 0 }} - {{ $overtimeRequests->lastItem() ?? 0 }}</span>
                    dari
                    <span class="font-semibold text-[#11152B]">{{ $overtimeRequests->total() }}</span>
                    pengajuan
                </p>

                <div>{{ $overtimeRequests->links() }}</div>
            </div>

        @else

            <div class="px-6 py-16 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#6259CA]/10 text-[#6259CA]">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <circle cx="12" cy="13" r="8"/><path d="M12 9v4l2.5 2M9 2h6"/>
                    </svg>
                </div>

                <h3 class="mt-4 text-base font-semibold text-[#11152B]">Belum Ada Pengajuan Lembur</h3>
                <p class="mt-2 text-sm text-[#7B80A0]">Kamu belum memiliki riwayat pengajuan lembur.</p>

                <a href="{{ route('employee.overtimes.create') }}"
                    class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#6259CA] px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-[#6259CA]/30 transition hover:bg-[#7168D6]">
                    Ajukan Lembur Sekarang
                </a>
            </div>

        @endif

    </div>

</div>

@endsection