@extends('layouts.employee.app')

@section('title', 'Detail Slip Gaji')
@section('page-title', 'Detail Slip Gaji')

@section('content')

<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

    <div>
        <h1 class="text-2xl font-bold text-slate-900">
            Detail Slip Gaji
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Rincian penghasilan dan potongan gaji Anda.
        </p>
    </div>

    <div class="flex flex-wrap gap-2">

        <a href="{{ route('employee.payslips.index') }}"
           class="rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
            Kembali
        </a>

        <a href="{{ route('employee.payslips.download', $payslip->id) }}"
           class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
            Download PDF
        </a>

    </div>

</div>

<div class="mx-auto max-w-4xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

    {{-- Header --}}

    <div class="flex flex-col justify-between gap-4 border-b border-slate-200 pb-6 sm:flex-row">

        <div>
            <h2 class="text-xl font-bold text-slate-900">
                SLIP GAJI KARYAWAN
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                {{ $payslip->payrollPeriod?->name ?? '-' }}
            </p>
        </div>

        <div class="text-left sm:text-right">

            @if ($payslip->status === 'paid')

                <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-600">
                    Sudah Dibayar
                </span>

            @else

                <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
                    Disetujui
                </span>

            @endif

            <p class="mt-2 text-xs text-slate-400">
                Tanggal pembayaran:
                {{ $payslip->payrollPeriod?->payment_date?->translatedFormat('d F Y') ?? '-' }}
            </p>

        </div>

    </div>


    {{-- Employee Information --}}

    <div class="grid grid-cols-1 gap-5 border-b border-slate-200 py-6 sm:grid-cols-2">

        <div>
            <p class="text-xs text-slate-400">Nama Karyawan</p>
            <p class="mt-1 font-semibold text-slate-800">
                {{ $employee->full_name }}
            </p>
        </div>

        <div>
            <p class="text-xs text-slate-400">Kode Karyawan</p>
            <p class="mt-1 font-semibold text-slate-800">
                {{ $employee->employee_code }}
            </p>
        </div>

        <div>
            <p class="text-xs text-slate-400">Departemen</p>
            <p class="mt-1 font-semibold text-slate-800">
                {{ $employee->department?->name ?? '-' }}
            </p>
        </div>

        <div>
            <p class="text-xs text-slate-400">Jabatan</p>
            <p class="mt-1 font-semibold text-slate-800">
                {{ $employee->position?->name ?? '-' }}
            </p>
        </div>

        <div>
            <p class="text-xs text-slate-400">Periode Mulai</p>
            <p class="mt-1 font-semibold text-slate-800">
                {{ $payslip->payrollPeriod?->start_date?->translatedFormat('d F Y') ?? '-' }}
            </p>
        </div>

        <div>
            <p class="text-xs text-slate-400">Periode Akhir</p>
            <p class="mt-1 font-semibold text-slate-800">
                {{ $payslip->payrollPeriod?->end_date?->translatedFormat('d F Y') ?? '-' }}
            </p>
        </div>

    </div>


    {{-- Salary Summary --}}

    <div class="py-6">

        <h3 class="mb-4 font-bold text-slate-900">
            Ringkasan Penghasilan
        </h3>

        <div class="space-y-3">

            <div class="flex justify-between gap-4 text-sm">
                <span class="text-slate-500">Gaji Pokok</span>

                <span class="font-medium text-slate-800">
                    Rp {{ number_format((float) $payslip->basic_salary, 0, ',', '.') }}
                </span>
            </div>

            <div class="flex justify-between gap-4 text-sm">
                <span class="text-slate-500">Total Pendapatan Tambahan</span>

                <span class="font-medium text-emerald-600">
                    Rp {{ number_format((float) $payslip->total_earnings, 0, ',', '.') }}
                </span>
            </div>

            <div class="flex justify-between gap-4 text-sm">
                <span class="text-slate-500">Total Potongan</span>

                <span class="font-medium text-red-600">
                    Rp {{ number_format((float) $payslip->total_deductions, 0, ',', '.') }}
                </span>
            </div>

            <div class="flex justify-between gap-4 border-t border-slate-200 pt-4 text-sm">
                <span class="font-semibold text-slate-700">Gaji Kotor</span>

                <span class="font-semibold text-slate-900">
                    Rp {{ number_format((float) $payslip->gross_salary, 0, ',', '.') }}
                </span>
            </div>

        </div>

    </div>


    {{-- Earning Details --}}

    <div class="border-t border-slate-200 py-6">

        <h3 class="mb-4 font-bold text-slate-900">
            Rincian Pendapatan
        </h3>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="border-b border-slate-100 text-xs text-slate-400">
                    <tr>
                        <th class="py-3 pr-4 font-medium">Komponen</th>
                        <th class="py-3 pr-4 font-medium">Keterangan</th>
                        <th class="py-3 text-right font-medium">Nominal</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($earnings as $detail)

                        <tr>
                            <td class="py-3 pr-4 font-medium text-slate-800">
                                {{ $detail->component_name }}
                            </td>

                            <td class="py-3 pr-4 text-xs text-slate-500">
                                {{ $detail->description ?: '-' }}
                            </td>

                            <td class="py-3 text-right font-medium text-slate-800">
                                Rp {{ number_format((float) $detail->amount, 0, ',', '.') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="py-5 text-center text-slate-400">
                                Tidak ada rincian pendapatan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- Deduction Details --}}

    <div class="border-t border-slate-200 py-6">

        <h3 class="mb-4 font-bold text-slate-900">
            Rincian Potongan
        </h3>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="border-b border-slate-100 text-xs text-slate-400">
                    <tr>
                        <th class="py-3 pr-4 font-medium">Komponen</th>
                        <th class="py-3 pr-4 font-medium">Keterangan</th>
                        <th class="py-3 text-right font-medium">Nominal</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($deductions as $detail)

                        <tr>
                            <td class="py-3 pr-4 font-medium text-slate-800">
                                {{ $detail->component_name }}
                            </td>

                            <td class="py-3 pr-4 text-xs text-slate-500">
                                {{ $detail->description ?: '-' }}
                            </td>

                            <td class="py-3 text-right font-medium text-red-600">
                                Rp {{ number_format((float) $detail->amount, 0, ',', '.') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="py-5 text-center text-slate-400">
                                Tidak ada potongan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- Net Salary --}}

    <div class="rounded-xl bg-indigo-50 p-5">

        <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">

            <div>
                <p class="text-sm font-semibold text-indigo-900">
                    Total Gaji Bersih
                </p>

                <p class="mt-1 text-xs text-indigo-600">
                    Nominal yang diterima karyawan.
                </p>
            </div>

            <h2 class="text-2xl font-bold text-indigo-700">
                Rp {{ number_format((float) $payslip->net_salary, 0, ',', '.') }}
            </h2>

        </div>

    </div>


    <div class="mt-8 border-t border-slate-200 pt-5 text-center">

        <p class="text-xs text-slate-400">
            Dokumen ini diterbitkan secara elektronik oleh sistem NEXHRIS.
        </p>

        <p class="mt-1 text-xs text-slate-400">
            Dicetak pada {{ now()->translatedFormat('d F Y H:i') }}
        </p>

    </div>

</div>

@endsection