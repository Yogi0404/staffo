@extends('layouts.employee.app')

@section('title', 'Slip Gaji')
@section('page-title', 'Slip Gaji Saya')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-900">
        Slip Gaji Saya
    </h1>

    <p class="mt-2 text-sm text-slate-500">
        Lihat riwayat penggajian dan unduh slip gaji Anda.
    </p>
</div>

<div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

    <div class="mb-6">
        <h3 class="font-bold text-slate-900">
            Riwayat Penggajian
        </h3>

        <p class="mt-1 text-xs text-slate-400">
            Daftar slip gaji yang telah disetujui perusahaan.
        </p>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-left text-sm">

            <thead class="border-b border-slate-100 text-xs text-slate-400">
                <tr>
                    <th class="px-4 py-4 font-medium">Periode</th>
                    <th class="px-4 py-4 font-medium">Tanggal Pembayaran</th>
                    <th class="px-4 py-4 font-medium">Gaji Bersih</th>
                    <th class="px-4 py-4 font-medium">Status</th>
                    <th class="px-4 py-4 text-right font-medium">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse ($payslips as $payslip)

                    <tr class="hover:bg-slate-50">

                        <td class="px-4 py-4">
                            <div class="font-semibold text-slate-800">
                                {{ $payslip->payrollPeriod?->name ?? '-' }}
                            </div>

                            <div class="mt-1 text-xs text-slate-400">
                                {{ $payslip->payrollPeriod?->start_date?->translatedFormat('d M Y') }}
                                -
                                {{ $payslip->payrollPeriod?->end_date?->translatedFormat('d M Y') }}
                            </div>
                        </td>

                        <td class="px-4 py-4 text-slate-600">
                            {{ $payslip->payrollPeriod?->payment_date?->translatedFormat('d F Y') ?? '-' }}
                        </td>

                        <td class="px-4 py-4 font-semibold text-slate-900">
                            Rp {{ number_format((float) $payslip->net_salary, 0, ',', '.') }}
                        </td>

                        <td class="px-4 py-4">

                            @if ($payslip->status === 'paid')

                                <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-600">
                                    Sudah Dibayar
                                </span>

                            @else

                                <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-600">
                                    Disetujui
                                </span>

                            @endif

                        </td>

                        <td class="px-4 py-4">

                            <div class="flex items-center justify-end gap-2">

                                <a href="{{ route('employee.payslips.show', $payslip->id) }}"
                                   class="rounded-lg bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-600 hover:bg-indigo-100">
                                    Detail
                                </a>

                                <a href="{{ route('employee.payslips.download', $payslip->id) }}"
                                   class="rounded-lg bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-600 hover:bg-emerald-100">
                                    PDF
                                </a>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="px-4 py-12 text-center">

                            <div class="text-4xl text-slate-300">
                                <i class="fa-regular fa-file-lines"></i>
                            </div>

                            <p class="mt-3 text-sm font-semibold text-slate-600">
                                Belum Ada Slip Gaji
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                Slip gaji akan tersedia setelah payroll disetujui.
                            </p>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-6">
        {{ $payslips->links() }}
    </div>

</div>

@endsection