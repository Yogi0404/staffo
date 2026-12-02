@extends('layouts.administrator.app')

@section('title', 'Detail Permintaan Cuti')
@section('page-title', 'Detail Permintaan Cuti')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

        <div>
            <h1 class="text-xl font-bold text-slate-800">
                Detail Permintaan Cuti
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Periksa informasi pengajuan sebelum memberikan keputusan.
            </p>
        </div>

        <a
            href="{{ route('administrator.approvals.index') }}"
            class="inline-flex w-fit items-center gap-2 rounded-lg border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>

            Kembali ke Approval
        </a>

    </div>


    {{-- Flash Message --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif


    {{-- Validation Error --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3">
            <p class="text-sm font-semibold text-red-700">
                Terdapat kesalahan:
            </p>

            <ul class="mt-2 list-inside list-disc text-xs text-red-600">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- Request Status --}}
    <div class="flex flex-col justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center">

        <div>
            <p class="text-xs text-slate-400">
                Nomor Pengajuan
            </p>

            <h2 class="mt-1 text-lg font-bold text-slate-800">
                CUTI-{{ str_pad($leaveRequest->id, 5, '0', STR_PAD_LEFT) }}
            </h2>
        </div>

        @if($leaveRequest->status === 'pending')

            <span class="w-fit rounded-full bg-amber-50 px-4 py-2 text-xs font-semibold text-amber-600">
                Menunggu Persetujuan
            </span>

        @elseif($leaveRequest->status === 'approved')

            <span class="w-fit rounded-full bg-green-50 px-4 py-2 text-xs font-semibold text-green-600">
                Disetujui
            </span>

        @elseif($leaveRequest->status === 'rejected')

            <span class="w-fit rounded-full bg-red-50 px-4 py-2 text-xs font-semibold text-red-600">
                Ditolak
            </span>

        @else

            <span class="w-fit rounded-full bg-slate-100 px-4 py-2 text-xs font-semibold text-slate-600">
                {{ ucfirst($leaveRequest->status) }}
            </span>

        @endif

    </div>


    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- Employee and Request Information --}}
        <div class="space-y-6 xl:col-span-2">

            {{-- Employee Information --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

                <h3 class="font-bold text-slate-800">
                    Informasi Karyawan
                </h3>

                <p class="mt-1 text-xs text-slate-400">
                    Identitas karyawan yang mengajukan cuti.
                </p>

                <div class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-center">

                    <div class="flex h-16 w-16 flex-shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-indigo-50 text-xl font-bold text-indigo-600">

                        @if($leaveRequest->employee?->photo)
                            <img
                                src="{{ asset('storage/' . $leaveRequest->employee->photo) }}"
                                alt="Foto karyawan"
                                class="h-full w-full object-cover"
                            >
                        @else
                            {{ strtoupper(substr($leaveRequest->employee->full_name ?? 'K', 0, 1)) }}
                        @endif

                    </div>

                    <div>
                        <h4 class="text-base font-bold text-slate-800">
                            {{ $leaveRequest->employee->full_name ?? 'Karyawan tidak ditemukan' }}
                        </h4>

                        <p class="mt-1 text-xs text-slate-500">
                            {{ $leaveRequest->employee->employee_code ?? '-' }}
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            {{ $leaveRequest->employee->email ?? '-' }}
                        </p>
                    </div>

                </div>

                <div class="mt-5 grid grid-cols-1 gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">

                    <div>
                        <p class="text-xs text-slate-400">
                            Departemen
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-700">
                            {{ $leaveRequest->employee->department->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">
                            Jabatan
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-700">
                            {{ $leaveRequest->employee->position->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">
                            Tanggal Bergabung
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-700">
                            {{ $leaveRequest->employee?->hire_date?->format('d F Y') ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">
                            Status Kepegawaian
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-700">
                            {{ ucfirst($leaveRequest->employee->employment_status ?? '-') }}
                        </p>
                    </div>

                </div>

            </div>


            {{-- Leave Information --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

                <h3 class="font-bold text-slate-800">
                    Informasi Pengajuan Cuti
                </h3>

                <p class="mt-1 text-xs text-slate-400">
                    Rincian permintaan cuti yang diajukan.
                </p>

                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>
                        <p class="text-xs text-slate-400">
                            Jenis Cuti
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $leaveRequest->leaveType->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">
                            Jumlah Hari
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ number_format((float) $leaveRequest->total_days, 1, ',', '.') }} hari
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">
                            Tanggal Mulai
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $leaveRequest->start_date->translatedFormat('d F Y') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">
                            Tanggal Selesai
                        </p>

                        <p class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $leaveRequest->end_date->translatedFormat('d F Y') }}
                        </p>
                    </div>

                </div>

                <div class="mt-5 border-t border-slate-100 pt-5">

                    <p class="text-xs text-slate-400">
                        Alasan Pengajuan
                    </p>

                    <div class="mt-2 rounded-xl bg-slate-50 p-4 text-sm leading-relaxed text-slate-700">
                        {{ $leaveRequest->reason }}
                    </div>

                </div>

                @if($leaveRequest->attachment)

                    <div class="mt-5">

                        <p class="text-xs text-slate-400">
                            Dokumen Pendukung
                        </p>

                        <a
                            href="{{ asset('storage/' . $leaveRequest->attachment) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-2 inline-flex items-center gap-2 rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-indigo-600 transition hover:bg-indigo-50"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H7L3 8v10a2 2 0 002 2z"/>
                            </svg>

                            Lihat Dokumen Pendukung
                        </a>

                    </div>

                @endif

            </div>

        </div>


        {{-- Leave Balance and Decision --}}
        <div class="space-y-6">

            {{-- Leave Balance --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

                <h3 class="font-bold text-slate-800">
                    Saldo Cuti
                </h3>

                <p class="mt-1 text-xs text-slate-400">
                    Saldo berdasarkan tahun pengajuan.
                </p>

                @if($leaveBalance)

                    <div class="mt-5">

                        <div class="flex items-end justify-between">
                            <span class="text-xs text-slate-500">
                                Sisa Saldo
                            </span>

                            <span class="text-2xl font-bold text-indigo-600">
                                {{ number_format((float) $leaveBalance->remaining_days, 1, ',', '.') }}
                            </span>
                        </div>

                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100">

                            @php
                                $allocated = (float) $leaveBalance->allocated_days;
                                $remaining = (float) $leaveBalance->remaining_days;

                                $percentage = $allocated > 0
                                    ? max(0, min(100, ($remaining / $allocated) * 100))
                                    : 0;
                            @endphp

                            <div
                                class="h-full rounded-full bg-indigo-500"
                                style="width: {{ $percentage }}%"
                            ></div>

                        </div>

                        <div class="mt-4 space-y-3">

                            <div class="flex justify-between text-xs">
                                <span class="text-slate-500">Total Alokasi</span>
                                <span class="font-semibold text-slate-700">
                                    {{ number_format((float) $leaveBalance->allocated_days, 1, ',', '.') }} hari
                                </span>
                            </div>

                            <div class="flex justify-between text-xs">
                                <span class="text-slate-500">Sudah Digunakan</span>
                                <span class="font-semibold text-slate-700">
                                    {{ number_format((float) $leaveBalance->used_days, 1, ',', '.') }} hari
                                </span>
                            </div>

                            <div class="flex justify-between text-xs">
                                <span class="text-slate-500">Tahun Saldo</span>
                                <span class="font-semibold text-slate-700">
                                    {{ $leaveBalance->year }}
                                </span>
                            </div>

                        </div>

                    </div>

                @else

                    <div class="mt-5 rounded-xl bg-amber-50 p-4">
                        <p class="text-sm font-semibold text-amber-700">
                            Saldo belum tersedia
                        </p>

                        <p class="mt-1 text-xs leading-relaxed text-amber-600">
                            Belum ditemukan saldo untuk jenis cuti dan tahun pengajuan ini.
                        </p>
                    </div>

                @endif

            </div>


            {{-- Decision Form --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

                <h3 class="font-bold text-slate-800">
                    Keputusan Persetujuan
                </h3>

                <p class="mt-1 text-xs text-slate-400">
                    Tentukan keputusan atas permintaan cuti ini.
                </p>

                @if($leaveRequest->status === 'pending')

                    <form
                        action="{{ route('administrator.approvals.leave.decision', $leaveRequest->id) }}"
                        method="POST"
                        class="mt-5 space-y-4"
                        id="leaveDecisionForm"
                    >

                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="approval_notes" class="mb-2 block text-xs font-semibold text-slate-700">
                                Catatan Administrator
                            </label>

                            <textarea
                                name="approval_notes"
                                id="approval_notes"
                                rows="4"
                                maxlength="1000"
                                placeholder="Tambahkan catatan atau alasan keputusan..."
                                class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                            >{{ old('approval_notes') }}</textarea>

                            <p class="mt-1 text-[10px] text-slate-400">
                                Maksimal 1.000 karakter.
                            </p>
                        </div>

                        <button
                            type="submit"
                            name="status"
                            value="approved"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-green-600 px-4 py-3 text-xs font-semibold text-white transition hover:bg-green-700"
                            onclick="return confirm('Apakah kamu yakin ingin menyetujui permintaan cuti ini?')"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>

                            Setujui Permintaan
                        </button>

                        <button
                            type="submit"
                            name="status"
                            value="rejected"
                            class="flex w-full items-center justify-center gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-600 transition hover:bg-red-100"
                            onclick="return confirm('Apakah kamu yakin ingin menolak permintaan cuti ini?')"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>

                            Tolak Permintaan
                        </button>

                    </form>

                @else

                    <div class="mt-5 rounded-xl bg-slate-50 p-4">

                        <p class="text-sm font-semibold text-slate-700">
                            Permintaan sudah diproses.
                        </p>

                        <div class="mt-4 space-y-3 text-xs">

                            <div>
                                <p class="text-slate-400">Keputusan</p>

                                <p class="mt-1 font-semibold text-slate-700">
                                    {{ $leaveRequest->status === 'approved' ? 'Disetujui' : 'Ditolak' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-slate-400">Tanggal Keputusan</p>

                                <p class="mt-1 font-semibold text-slate-700">
                                    {{ $leaveRequest->approved_at?->translatedFormat('d F Y H:i') ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-slate-400">Catatan Administrator</p>

                                <p class="mt-1 leading-relaxed text-slate-700">
                                    {{ $leaveRequest->approval_notes ?: 'Tidak ada catatan.' }}
                                </p>
                            </div>

                        </div>

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection
