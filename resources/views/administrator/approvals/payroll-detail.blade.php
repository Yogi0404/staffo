@extends('layouts.administrator.app')

@section('title', 'Detail Approval Payroll')
@section('page-title', 'Detail Approval Payroll')

@section('content')

@php
    $statusConfig = [
        'draft' => [
            'label' => 'Draft',
            'class' => 'bg-gray-100 text-gray-600',
        ],
        'processing' => [
            'label' => 'Menunggu Persetujuan',
            'class' => 'bg-amber-100 text-amber-700',
        ],
        'approved' => [
            'label' => 'Disetujui',
            'class' => 'bg-green-100 text-green-700',
        ],
        'paid' => [
            'label' => 'Sudah Dibayarkan',
            'class' => 'bg-blue-100 text-blue-700',
        ],
        'closed' => [
            'label' => 'Ditutup',
            'class' => 'bg-gray-100 text-gray-600',
        ],
    ];

    $status = $statusConfig[$payrollPeriod->status] ?? [
        'label' => ucfirst($payrollPeriod->status),
        'class' => 'bg-gray-100 text-gray-600',
    ];

    $formatRupiah = function ($amount) {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    };
@endphp

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('administrator.approvals.index') }}"
                   class="hover:text-indigo-600">
                    Approval Management
                </a>

                <span>/</span>
                <span>Detail Payroll</span>
            </div>

            <h1 class="text-2xl font-bold text-slate-800">
                Detail Approval Payroll
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Periksa ringkasan dan rincian penggajian sebelum memberikan persetujuan.
            </p>
        </div>

        <a href="{{ route('administrator.approvals.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">

            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>

            Kembali
        </a>

    </div>


    {{-- Flash Message --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-semibold">Terjadi kesalahan:</p>

            <ul class="mt-2 list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- Payroll Period Information --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center">

            <div>
                <p class="text-sm text-slate-500">
                    Periode Penggajian
                </p>

                <h2 class="mt-1 text-xl font-bold text-slate-800">
                    {{ $payrollPeriod->name }}
                </h2>
            </div>

            <span class="w-fit rounded-full px-3 py-1.5 text-xs font-semibold {{ $status['class'] }}">
                {{ $status['label'] }}
            </span>

        </div>

        <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-3">

            <div>
                <p class="text-xs text-slate-500">
                    Tanggal Mulai
                </p>

                <p class="mt-1 font-semibold text-slate-800">
                    {{ $payrollPeriod->start_date->translatedFormat('d F Y') }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">
                    Tanggal Selesai
                </p>

                <p class="mt-1 font-semibold text-slate-800">
                    {{ $payrollPeriod->end_date->translatedFormat('d F Y') }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">
                    Tanggal Pembayaran
                </p>

                <p class="mt-1 font-semibold text-slate-800">
                    {{ $payrollPeriod->payment_date?->translatedFormat('d F Y') ?? '-' }}
                </p>
            </div>

        </div>

    </div>


    {{-- Payroll Summary --}}
    <div>
        <div class="mb-4">
            <h2 class="font-bold text-slate-800">
                Ringkasan Penggajian
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Rekapitulasi nominal penggajian seluruh karyawan pada periode ini.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

            {{-- Total Employees --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.8"
                              d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 017.75-1.35M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a3 3 0 11-6 0 3 3 0 016 0zM9 10a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>

                <p class="mt-4 text-sm text-slate-500">
                    Total Karyawan
                </p>

                <h3 class="mt-1 text-2xl font-bold text-slate-800">
                    {{ number_format($payrollSummary['total_employees']) }}
                </h3>

                <p class="mt-1 text-xs text-slate-400">
                    Karyawan dalam periode payroll
                </p>
            </div>


            {{-- Basic Salary --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.8"
                              d="M12 8c-2.2 0-4 1-4 2.5S9.8 13 12 13s4 1 4 2.5S14.2 18 12 18m0-10V6m0 14v-2m9-6a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>

                <p class="mt-4 text-sm text-slate-500">
                    Total Gaji Pokok
                </p>

                <h3 class="mt-1 text-xl font-bold text-slate-800">
                    {{ $formatRupiah($payrollSummary['total_basic_salary']) }}
                </h3>
            </div>


            {{-- Earnings --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M5 12h14m-7-7l7 7-7 7"/>
                    </svg>
                </div>

                <p class="mt-4 text-sm text-slate-500">
                    Total Pendapatan Tambahan
                </p>

                <h3 class="mt-1 text-xl font-bold text-green-700">
                    {{ $formatRupiah($payrollSummary['total_earnings']) }}
                </h3>
            </div>


            {{-- Deductions --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M5 12h14"/>
                    </svg>
                </div>

                <p class="mt-4 text-sm text-slate-500">
                    Total Potongan
                </p>

                <h3 class="mt-1 text-xl font-bold text-red-600">
                    {{ $formatRupiah($payrollSummary['total_deductions']) }}
                </h3>
            </div>


            {{-- Gross Salary --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.8"
                              d="M12 8c-2.2 0-4 1-4 2.5S9.8 13 12 13s4 1 4 2.5S14.2 18 12 18m0-10V6m0 14v-2"/>
                    </svg>
                </div>

                <p class="mt-4 text-sm text-slate-500">
                    Total Gaji Kotor
                </p>

                <h3 class="mt-1 text-xl font-bold text-slate-800">
                    {{ $formatRupiah($payrollSummary['total_gross_salary']) }}
                </h3>
            </div>


            {{-- Net Salary --}}
            <div class="rounded-2xl border border-indigo-200 bg-indigo-50 p-5 shadow-sm">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M5 13l4 4L19 7"/>
                    </svg>
                </div>

                <p class="mt-4 text-sm text-indigo-600">
                    Total Gaji Bersih
                </p>

                <h3 class="mt-1 text-xl font-bold text-indigo-800">
                    {{ $formatRupiah($payrollSummary['total_net_salary']) }}
                </h3>

                <p class="mt-1 text-xs text-indigo-500">
                    Total pembayaran karyawan
                </p>
            </div>

        </div>
    </div>


    {{-- Payroll Employee Details --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-6 py-5">

            <h2 class="font-bold text-slate-800">
                Rincian Penggajian Karyawan
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Daftar penggajian seluruh karyawan dalam periode ini.
            </p>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[1050px] text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Karyawan</th>
                        <th class="px-5 py-4 font-semibold">Departemen</th>
                        <th class="px-5 py-4 font-semibold">Gaji Pokok</th>
                        <th class="px-5 py-4 font-semibold">Pendapatan</th>
                        <th class="px-5 py-4 font-semibold">Potongan</th>
                        <th class="px-5 py-4 font-semibold">Gaji Kotor</th>
                        <th class="px-5 py-4 font-semibold">Gaji Bersih</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($payrolls as $payroll)

                        <tr class="transition hover:bg-slate-50">

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $payroll->employee?->full_name ?? 'Karyawan tidak ditemukan' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $payroll->employee?->employee_code ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $payroll->employee?->department?->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap text-slate-600">
                                {{ $formatRupiah($payroll->basic_salary) }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap text-green-700">
                                {{ $formatRupiah($payroll->total_earnings) }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap text-red-600">
                                {{ $formatRupiah($payroll->total_deductions) }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap font-medium text-slate-700">
                                {{ $formatRupiah($payroll->gross_salary) }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap font-bold text-slate-800">
                                {{ $formatRupiah($payroll->net_salary) }}
                            </td>

                            <td class="px-5 py-4">

                                @if($payroll->status === 'calculated')
                                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
                                        Calculated
                                    </span>
                                @elseif($payroll->status === 'approved')
                                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-600">
                                        Approved
                                    </span>
                                @elseif($payroll->status === 'paid')
                                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-600">
                                        Paid
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                        {{ ucfirst($payroll->status) }}
                                    </span>
                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center">

                                <p class="font-medium text-slate-600">
                                    Belum ada data penggajian.
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    Data payroll belum tersedia untuk periode ini.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

                @if($payrolls->isNotEmpty())
                    <tfoot class="border-t border-slate-200 bg-slate-50">

                        <tr>
                            <td colspan="2" class="px-5 py-4 font-bold text-slate-800">
                                TOTAL
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap font-bold text-slate-800">
                                {{ $formatRupiah($payrollSummary['total_basic_salary']) }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap font-bold text-green-700">
                                {{ $formatRupiah($payrollSummary['total_earnings']) }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap font-bold text-red-600">
                                {{ $formatRupiah($payrollSummary['total_deductions']) }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap font-bold text-slate-800">
                                {{ $formatRupiah($payrollSummary['total_gross_salary']) }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap font-bold text-indigo-700">
                                {{ $formatRupiah($payrollSummary['total_net_salary']) }}
                            </td>

                            <td></td>
                        </tr>

                    </tfoot>
                @endif

            </table>

        </div>

    </div>


    {{-- Approval Decision --}}
    @if($payrollPeriod->status === 'processing')

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">

                <h2 class="font-bold text-slate-800">
                    Keputusan Persetujuan Payroll
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Setujui periode payroll atau kembalikan ke draft apabila masih terdapat kesalahan.
                </p>

            </div>

            <form
                action="{{ route('administrator.approvals.payroll.decision', $payrollPeriod->id) }}"
                method="POST"
                class="p-6"
            >

                @csrf
                @method('PATCH')

                <div class="mb-6">

                    <label for="approval_notes"
                           class="mb-2 block text-sm font-semibold text-slate-700">

                        Catatan Administrator

                        <span class="font-normal text-slate-400">
                            (Opsional)
                        </span>

                    </label>

                    <textarea
                        name="approval_notes"
                        id="approval_notes"
                        rows="4"
                        maxlength="1000"
                        placeholder="Tambahkan catatan persetujuan atau alasan pengembalian payroll..."
                        class="w-full resize-none rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                    >{{ old('approval_notes') }}</textarea>

                    @error('approval_notes')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                    @error('decision')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                @if($payrolls->isEmpty())

                    <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">
                        Periode ini belum memiliki data payroll sehingga belum dapat disetujui.
                    </div>

                @else

                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                        <button
                            type="submit"
                            name="decision"
                            value="draft"
                            onclick="return confirm('Kembalikan periode payroll ke status draft untuk diperbaiki?')"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-5 py-3 text-sm font-semibold text-amber-700 transition hover:bg-amber-100"
                        >

                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M3 10h11a5 5 0 010 10h-1m-10-10l4-4m-4 4l4 4"/>
                            </svg>

                            Kembalikan ke Draft

                        </button>


                        <button
                            type="submit"
                            name="decision"
                            value="approved"
                            onclick="return confirm('Apakah kamu yakin ingin menyetujui seluruh payroll pada periode ini?')"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700"
                        >

                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M5 13l4 4L19 7"/>
                            </svg>

                            Setujui Payroll

                        </button>

                    </div>

                @endif

            </form>

        </div>

    @elseif(in_array($payrollPeriod->status, ['approved', 'paid', 'closed']))

        <div class="rounded-2xl border border-green-200 bg-green-50 p-5">

            <h3 class="font-bold text-green-800">
                Payroll Telah Diproses
            </h3>

            <p class="mt-1 text-sm text-green-700">
                Periode payroll ini sudah disetujui atau telah memasuki tahap pembayaran.
            </p>

            @if($payrollPeriod->approved_at)
                <p class="mt-3 text-xs text-green-700">
                    Waktu persetujuan:
                    {{ $payrollPeriod->approved_at->translatedFormat('d F Y, H:i') }}
                </p>
            @endif

            @if($payrollPeriod->notes)
                <div class="mt-3 rounded-xl bg-white/70 p-3 text-sm text-green-800">
                    {{ $payrollPeriod->notes }}
                </div>
            @endif

        </div>

    @endif

</div>

@endsection
