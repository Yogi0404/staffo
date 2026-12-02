@extends('layouts.administrator.app')

@section('title', 'Pengaturan Jam Kerja')
@section('page-title', 'Pengaturan Jam Kerja')

@section('content')

@php
    /*
     * Palet: navy #11152B | ungu #6259CA | bg #F2F4F9 | coral #F16D75 | hijau #22C03C
     */
    $card  = 'rounded-2xl bg-white shadow-[0_4px_20px_rgba(17,21,43,0.05)]';
    $input = 'w-full rounded-xl border-0 bg-[#F2F4F9] px-4 py-3 text-sm text-[#11152B] placeholder-[#9AA0BC] outline-none ring-1 ring-transparent transition focus:bg-white focus:ring-2 focus:ring-[#6259CA]/40';

    $startTime = substr($workSchedule->start_time, 0, 5);
    $endTime   = substr($workSchedule->end_time, 0, 5);

    $infoCards = [
        [
            'label' => 'Jam Masuk', 'value' => $startTime, 'color' => '#6259CA', 'to' => '#8A82E8',
            'icon'  => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        ],
        [
            'label' => 'Jam Pulang', 'value' => $endTime, 'color' => '#F16D75', 'to' => '#FF9AA0',
            'icon'  => '<path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/>',
        ],
        [
            'label' => 'Hari Kerja', 'value' => '5 Hari', 'color' => '#22C03C', 'to' => '#5EDB74',
            'icon'  => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M9 15.5l2 2 4-4"/>',
        ],
    ];

    $days = [
        ['Senin', true], ['Selasa', true], ['Rabu', true], ['Kamis', true], ['Jumat', true],
        ['Sabtu', false], ['Minggu', false],
    ];
@endphp

<div class="space-y-6">

    {{-- ================= HEADER ================= --}}
    <div>
        <p class="mb-1 text-xs font-bold uppercase tracking-[0.18em] text-[#6259CA]">Attendance &amp; Shift</p>
        <h1 class="text-xl font-bold text-[#11152B]">Pengaturan Jam Kerja</h1>
        <p class="mt-1 text-sm text-[#7B80A0]">Atur ketentuan jam kerja reguler perusahaan.</p>
    </div>

    {{-- ================= ALERT ================= --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl bg-[#22C03C]/10 px-5 py-4 text-sm font-medium text-[#1E9E32]">
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.5 2.5L16 9.5"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl bg-[#F16D75]/10 px-5 py-4">
            <div class="flex items-center gap-2 text-sm font-semibold text-[#E04855]">
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9"/><path d="M12 8v4m0 4h.01"/>
                </svg>
                Terdapat kesalahan:
            </div>
            <ul class="mt-2 list-inside list-disc space-y-1 pl-1 text-sm text-[#E04855]/90">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- ================= INFO SAAT INI ================= --}}
    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
        @foreach ($infoCards as $c)
            <div class="group relative overflow-hidden rounded-2xl bg-white p-5 shadow-[0_4px_20px_rgba(17,21,43,0.05)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_14px_32px_rgba(17,21,43,0.10)]"
                style="background-image: linear-gradient(135deg, {{ $c['color'] }}1A, #ffffff 62%)">

                <svg class="pointer-events-none absolute -bottom-5 -right-4 h-28 w-28 transition duration-500 group-hover:-rotate-6 group-hover:scale-110"
                    style="color: {{ $c['color'] }}; opacity: 0.10"
                    fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    {!! $c['icon'] !!}
                </svg>

                <div class="relative flex items-center gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-white"
                        style="background: linear-gradient(135deg, {{ $c['color'] }}, {{ $c['to'] }}); box-shadow: 0 8px 18px {{ $c['color'] }}55">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            {!! $c['icon'] !!}
                        </svg>
                    </div>

                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-[#7B80A0]">{{ $c['label'] }}</p>
                        <p class="mt-1 text-3xl font-bold leading-none tabular-nums text-[#11152B]">{{ $c['value'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>


    {{-- ================= FORM + RINGKASAN ================= --}}
    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-3">

        {{-- ===== FORM ===== --}}
        <div class="{{ $card }} overflow-hidden xl:col-span-2">

            <div class="flex items-center gap-3 px-6 pt-6">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#6259CA]/10 text-[#6259CA]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2M3 13h18"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-base font-bold text-[#11152B]">Jam Kerja Reguler</h2>
                    <p class="text-sm text-[#7B80A0]">Konfigurasi jam kerja standar PT Nusa Karya Digital.</p>
                </div>
            </div>

            <form action="{{ route('administrator.work-schedules.update') }}" method="POST" id="scheduleForm" class="space-y-8 p-6">

                @csrf
                @method('PUT')

                {{-- Jam operasional --}}
                <div>
                    <div class="mb-4 flex items-center gap-3">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#6259CA] text-xs font-bold text-white">1</span>
                        <h3 class="text-sm font-bold text-[#11152B]">Jam Operasional</h3>
                    </div>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div>
                            <label for="start_time" class="mb-2 block text-xs font-semibold text-[#7B80A0]">Jam Masuk</label>
                            <input type="time" id="start_time" name="start_time"
                                value="{{ old('start_time', $startTime) }}" required
                                class="{{ $input }} {{ $errors->has('start_time') ? '!ring-[#F16D75]/60' : '' }}">
                            @error('start_time')
                                <p class="mt-1.5 text-xs text-[#E04855]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="end_time" class="mb-2 block text-xs font-semibold text-[#7B80A0]">Jam Pulang</label>
                            <input type="time" id="end_time" name="end_time"
                                value="{{ old('end_time', $endTime) }}" required
                                class="{{ $input }} {{ $errors->has('end_time') ? '!ring-[#F16D75]/60' : '' }}">
                            @error('end_time')
                                <p class="mt-1.5 text-xs text-[#E04855]">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="border-t border-[#F2F4F9]"></div>

                {{-- Ketentuan kehadiran --}}
                <div>
                    <div class="mb-4 flex items-center gap-3">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#6259CA] text-xs font-bold text-white">2</span>
                        <h3 class="text-sm font-bold text-[#11152B]">Ketentuan Kehadiran</h3>
                    </div>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div>
                            <label for="break_duration" class="mb-2 block text-xs font-semibold text-[#7B80A0]">Durasi Istirahat</label>
                            <div class="relative">
                                <input type="number" id="break_duration" name="break_duration"
                                    value="{{ old('break_duration', $workSchedule->break_duration) }}"
                                    min="0" max="180" required
                                    class="{{ $input }} pr-20 {{ $errors->has('break_duration') ? '!ring-[#F16D75]/60' : '' }}">
                                <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-[#9AA0BC]">menit</span>
                            </div>
                            <p class="mt-2 text-xs text-[#9AA0BC]">Contoh: 60 menit untuk istirahat satu jam.</p>
                            @error('break_duration')
                                <p class="mt-1.5 text-xs text-[#E04855]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="late_tolerance" class="mb-2 block text-xs font-semibold text-[#7B80A0]">Toleransi Keterlambatan</label>
                            <div class="relative">
                                <input type="number" id="late_tolerance" name="late_tolerance"
                                    value="{{ old('late_tolerance', $workSchedule->late_tolerance) }}"
                                    min="0" max="120" required
                                    class="{{ $input }} pr-20 {{ $errors->has('late_tolerance') ? '!ring-[#F16D75]/60' : '' }}">
                                <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-[#9AA0BC]">menit</span>
                            </div>
                            <p class="mt-2 text-xs text-[#9AA0BC]">Contoh: 10 menit toleransi setelah jam masuk.</p>
                            @error('late_tolerance')
                                <p class="mt-1.5 text-xs text-[#E04855]">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="border-t border-[#F2F4F9]"></div>

                {{-- Hari kerja --}}
                <div>
                    <div class="mb-4 flex items-center gap-3">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#6259CA] text-xs font-bold text-white">3</span>
                        <h3 class="text-sm font-bold text-[#11152B]">Hari Kerja Perusahaan</h3>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        @foreach ($days as [$dayName, $isWork])
                            @if ($isWork)
                                <span class="inline-flex items-center gap-2 rounded-xl bg-[#6259CA] px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-[#6259CA]/25">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                                    {{ $dayName }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-2 rounded-xl bg-[#F2F4F9] px-4 py-2.5 text-sm font-semibold text-[#9AA0BC]">
                                    {{ $dayName }}
                                    <span class="rounded-md bg-white px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#F16D75]">Libur</span>
                                </span>
                            @endif
                        @endforeach
                    </div>

                    <p class="mt-3 text-xs text-[#9AA0BC]">
                        Jadwal kerja reguler berlaku Senin sampai Jumat. Sabtu dan Minggu merupakan hari libur.
                    </p>
                </div>

                {{-- Submit --}}
                <div class="flex justify-end border-t border-[#F2F4F9] pt-6">
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#6259CA] px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-[#6259CA]/30 transition hover:bg-[#7168D6]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M5 4h11l3 3v13H5z"/><path d="M8 4v5h7V4M8 20v-6h8v6"/>
                        </svg>
                        Simpan Pengaturan
                    </button>
                </div>

            </form>
        </div>


        {{-- ===== KANAN: RINGKASAN LIVE ===== --}}
        <div class="space-y-6 xl:sticky xl:top-24">

            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#6259CA] to-[#7A71DB] p-6 text-white shadow-[0_12px_28px_rgba(98,89,202,0.32)]">
                <div class="pointer-events-none absolute -right-10 -top-12 h-44 w-44 rounded-full bg-white/10"></div>
                <div class="pointer-events-none absolute -bottom-14 left-8 h-36 w-36 rounded-full bg-[#F16D75]/30 blur-2xl"></div>

                <div class="relative">
                    <p class="text-xs font-bold uppercase tracking-wider text-white/80">Ringkasan Jadwal</p>
                    <p class="mt-1 text-xs text-white/70">Berubah otomatis sesuai isian form.</p>

                    <div class="mt-5 flex items-center justify-between gap-2 rounded-2xl bg-white/15 px-4 py-4 backdrop-blur">
                        <div class="text-center">
                            <p class="text-[11px] font-semibold uppercase tracking-wide text-white/70">Masuk</p>
                            <p id="pvStart" class="mt-1 text-2xl font-bold tabular-nums">{{ $startTime }}</p>
                        </div>

                        <svg class="h-5 w-5 shrink-0 text-white/60" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>

                        <div class="text-center">
                            <p class="text-[11px] font-semibold uppercase tracking-wide text-white/70">Pulang</p>
                            <p id="pvEnd" class="mt-1 text-2xl font-bold tabular-nums">{{ $endTime }}</p>
                        </div>
                    </div>

                    <dl class="mt-5 space-y-3 text-sm">
                        <div class="flex items-center justify-between">
                            <dt class="text-white/75">Durasi kerja bersih</dt>
                            <dd id="pvDuration" class="font-bold tabular-nums">-</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-white/75">Istirahat</dt>
                            <dd id="pvBreak" class="font-bold tabular-nums">-</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-white/75">Batas tepat waktu</dt>
                            <dd id="pvLimit" class="font-bold tabular-nums">-</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="flex items-start gap-3 rounded-2xl bg-[#6259CA]/10 px-5 py-4">
                <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#6259CA] text-white">
                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-[#11152B]">Informasi</p>
                    <p class="mt-1 text-xs leading-relaxed text-[#7B80A0]">
                        Pengaturan ini merupakan standar jam kerja perusahaan. Perubahan jam kerja akan digunakan
                        sebagai acuan untuk proses pemantauan kehadiran karyawan.
                    </p>
                </div>
            </div>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const startInput = document.getElementById('start_time');
    const endInput   = document.getElementById('end_time');
    const breakInput = document.getElementById('break_duration');
    const lateInput  = document.getElementById('late_tolerance');

    const pvStart    = document.getElementById('pvStart');
    const pvEnd      = document.getElementById('pvEnd');
    const pvDuration = document.getElementById('pvDuration');
    const pvBreak    = document.getElementById('pvBreak');
    const pvLimit    = document.getElementById('pvLimit');

    const toMinutes = (value) => {
        if (!value || value.indexOf(':') === -1) return null;
        const [h, m] = value.split(':').map(Number);
        return h * 60 + m;
    };

    const pad = (n) => String(n).padStart(2, '0');

    const toTime = (minutes) => {
        const total = ((minutes % 1440) + 1440) % 1440;
        return pad(Math.floor(total / 60)) + ':' + pad(total % 60);
    };

    const toDuration = (minutes) => {
        const h = Math.floor(minutes / 60);
        const m = minutes % 60;
        return h + ' jam' + (m > 0 ? ' ' + m + ' menit' : '');
    };

    function update() {
        const start = toMinutes(startInput.value);
        const end   = toMinutes(endInput.value);
        const brk   = parseInt(breakInput.value, 10) || 0;
        const late  = parseInt(lateInput.value, 10) || 0;

        pvStart.textContent = startInput.value || '--:--';
        pvEnd.textContent   = endInput.value || '--:--';
        pvBreak.textContent = brk + ' menit';

        if (start === null || end === null) {
            pvDuration.textContent = '-';
            pvLimit.textContent = '-';
            return;
        }

        // Jika jam pulang lebih kecil dari jam masuk, anggap melewati tengah malam.
        let gross = end - start;
        if (gross < 0) gross += 1440;

        const net = Math.max(0, gross - brk);

        pvDuration.textContent = toDuration(net);
        pvLimit.textContent    = toTime(start + late);
    }

    [startInput, endInput, breakInput, lateInput].forEach((el) => {
        el.addEventListener('input', update);
        el.addEventListener('change', update);
    });

    update();
});
</script>

@endsection