@extends('layouts.administrator.app')

@section('title', 'Detail Pengajuan Lembur')

@section('content')

@php
    $statusConfig = [
        'pending' => [
            'label' => 'Menunggu Persetujuan',
            'class' => 'bg-amber-100 text-amber-700',
        ],
        'approved' => [
            'label' => 'Disetujui',
            'class' => 'bg-green-100 text-green-700',
        ],
        'rejected' => [
            'label' => 'Ditolak',
            'class' => 'bg-red-100 text-red-700',
        ],
        'cancelled' => [
            'label' => 'Dibatalkan',
            'class' => 'bg-gray-100 text-gray-600',
        ],
    ];

    $status = $statusConfig[$overtimeRequest->status] ?? [
        'label' => ucfirst($overtimeRequest->status),
        'class' => 'bg-gray-100 text-gray-600',
    ];

    $totalMinutes = (int) $overtimeRequest->total_minutes;
    $hours = intdiv($totalMinutes, 60);
    $minutes = $totalMinutes % 60;

    $durationLabel = $hours > 0
        ? $hours . ' jam ' . $minutes . ' menit'
        : $minutes . ' menit';

    $employee = $overtimeRequest->employee;
@endphp

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
                <a href="{{ route('administrator.approvals.index') }}"
                   class="hover:text-indigo-600">
                    Approval Management
                </a>

                <span>/</span>

                <span>Detail Lembur</span>
            </div>

            <h1 class="text-2xl font-bold text-gray-800">
                Detail Pengajuan Lembur
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Periksa informasi pengajuan lembur karyawan sebelum memberikan keputusan.
            </p>
        </div>

        <a href="{{ route('administrator.approvals.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 transition">

            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>

            Kembali
        </a>

    </div>


    {{-- Status --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-5">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

            <div>
                <p class="text-sm text-gray-500">
                    Status Pengajuan
                </p>

                <div class="mt-2">
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold {{ $status['class'] }}">
                        {{ $status['label'] }}
                    </span>
                </div>
            </div>

            <div class="text-sm text-gray-500">
                ID Pengajuan:
                <span class="font-semibold text-gray-800">
                    #{{ str_pad($overtimeRequest->id, 5, '0', STR_PAD_LEFT) }}
                </span>
            </div>

        </div>

    </div>


    {{-- Informasi Karyawan --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-100">
            <h2 class="font-bold text-gray-800">
                Informasi Karyawan
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Identitas karyawan yang mengajukan lembur.
            </p>
        </div>

        <div class="p-6">

            <div class="flex flex-col sm:flex-row gap-5">

                <div class="flex-shrink-0">

                    @if($employee?->photo)
                        <img src="{{ asset('storage/' . $employee->photo) }}"
                             alt="Foto karyawan"
                             class="w-20 h-20 rounded-2xl object-cover border border-gray-200">
                    @else
                        <div class="w-20 h-20 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-2xl font-bold">
                            {{ strtoupper(substr($employee?->full_name ?? 'NA', 0, 2)) }}
                        </div>
                    @endif

                </div>

                <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-5">

                    <div>
                        <p class="text-xs text-gray-500 mb-1">
                            Nama Lengkap
                        </p>

                        <p class="font-semibold text-gray-800">
                            {{ $employee?->full_name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500 mb-1">
                            Kode Karyawan
                        </p>

                        <p class="font-semibold text-gray-800">
                            {{ $employee?->employee_code ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500 mb-1">
                            Email
                        </p>

                        <p class="font-medium text-gray-700">
                            {{ $employee?->email ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500 mb-1">
                            Nomor Telepon
                        </p>

                        <p class="font-medium text-gray-700">
                            {{ $employee?->phone ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500 mb-1">
                            Departemen
                        </p>

                        <p class="font-medium text-gray-700">
                            {{ $employee?->department?->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500 mb-1">
                            Jabatan
                        </p>

                        <p class="font-medium text-gray-700">
                            {{ $employee?->position?->name ?? '-' }}
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- Informasi Lembur --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-100">
            <h2 class="font-bold text-gray-800">
                Informasi Pengajuan Lembur
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Rincian waktu dan alasan pengajuan lembur.
            </p>
        </div>

        <div class="p-6">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-xs text-gray-500 mb-2">
                        Tanggal Lembur
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ \Carbon\Carbon::parse($overtimeRequest->overtime_date)->translatedFormat('d F Y') }}
                    </p>
                </div>

                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-xs text-gray-500 mb-2">
                        Jam Mulai
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ \Carbon\Carbon::parse($overtimeRequest->start_time)->format('H:i') }} WIB
                    </p>
                </div>

                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-xs text-gray-500 mb-2">
                        Jam Selesai
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ \Carbon\Carbon::parse($overtimeRequest->end_time)->format('H:i') }} WIB
                    </p>
                </div>

            </div>


            {{-- Durasi --}}
            <div class="mt-5 p-5 bg-indigo-50 border border-indigo-100 rounded-xl">

                <div class="flex items-center gap-3">

                    <div class="w-11 h-11 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center">

                        <svg class="w-6 h-6" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-width="2"
                                  d="M12 7v5l3 2"/>
                        </svg>

                    </div>

                    <div>
                        <p class="text-sm text-indigo-600 font-medium">
                            Total Durasi Lembur
                        </p>

                        <p class="text-2xl font-bold text-indigo-800">
                            {{ $durationLabel }}
                        </p>
                    </div>

                </div>

            </div>


            {{-- Alasan --}}
            <div class="mt-6">

                <p class="text-sm font-semibold text-gray-700 mb-2">
                    Alasan Pengajuan
                </p>

                <div class="p-4 bg-gray-50 rounded-xl text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                    {{ $overtimeRequest->reason }}
                </div>

            </div>

        </div>

    </div>


    {{-- Form Keputusan --}}
    @if($overtimeRequest->status === 'pending')

        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-100">

                <h2 class="font-bold text-gray-800">
                    Keputusan Persetujuan
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Berikan keputusan berdasarkan informasi pengajuan lembur.
                </p>

            </div>

            <form action="{{ route('administrator.approvals.overtime.decision', $overtimeRequest->id) }}"
                  method="POST"
                  class="p-6">

                @csrf
                @method('PATCH')

                <div class="mb-6">

                    <label for="approval_notes"
                           class="block text-sm font-semibold text-gray-700 mb-2">
                        Catatan Administrator
                        <span class="font-normal text-gray-400">(Opsional)</span>
                    </label>

                    <textarea
                        name="approval_notes"
                        id="approval_notes"
                        rows="4"
                        maxlength="1000"
                        placeholder="Tambahkan catatan atau alasan keputusan..."
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none resize-none"
                    >{{ old('approval_notes') }}</textarea>

                    @error('approval_notes')
                        <p class="text-sm text-red-600 mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                    @error('status')
                        <p class="text-sm text-red-600 mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                    <button
                        type="submit"
                        name="status"
                        value="rejected"
                        onclick="return confirm('Apakah kamu yakin ingin menolak pengajuan lembur ini?')"
                        class="inline-flex justify-center items-center gap-2 px-5 py-3 rounded-xl border border-red-200 bg-red-50 text-red-700 font-semibold text-sm hover:bg-red-100 transition">

                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>

                        Tolak Pengajuan
                    </button>


                    <button
                        type="submit"
                        name="status"
                        value="approved"
                        onclick="return confirm('Apakah kamu yakin ingin menyetujui pengajuan lembur ini?')"
                        class="inline-flex justify-center items-center gap-2 px-5 py-3 rounded-xl bg-indigo-600 text-white font-semibold text-sm hover:bg-indigo-700 transition">

                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>

                        Setujui Pengajuan
                    </button>

                </div>

            </form>

        </div>

    @else

        {{-- Riwayat Keputusan --}}
        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-100">
                <h2 class="font-bold text-gray-800">
                    Riwayat Keputusan
                </h2>
            </div>

            <div class="p-6 space-y-5">

                <div>
                    <p class="text-xs text-gray-500 mb-1">
                        Status Akhir
                    </p>

                    <span class="inline-flex px-3 py-1.5 rounded-full text-sm font-semibold {{ $status['class'] }}">
                        {{ $status['label'] }}
                    </span>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">
                        Waktu Keputusan
                    </p>

                    <p class="font-medium text-gray-800">
                        {{ $overtimeRequest->approved_at
                            ? $overtimeRequest->approved_at->translatedFormat('d F Y, H:i') . ' WIB'
                            : '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">
                        Catatan Administrator
                    </p>

                    <div class="p-4 bg-gray-50 rounded-xl text-sm text-gray-700 whitespace-pre-line">
                        {{ $overtimeRequest->approval_notes ?: 'Tidak ada catatan.' }}
                    </div>
                </div>

            </div>

        </div>

    @endif

</div>

@endsection
