@extends('layouts.administrator.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <a href="{{ route('administrator.payrolls.index') }}"
           class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
            ← Kembali ke Payroll Management
        </a>

        <div class="mt-4 flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">
                    {{ $payrollPeriod->name }}
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Detail perhitungan penggajian karyawan.
                </p>

                <p class="mt-2 text-xs text-slate-400">
                    Periode:
                    {{ $payrollPeriod->start_date->format('d F Y') }}
                    sampai
                    {{ $payrollPeriod->end_date->format('d F Y') }}
                </p>
            </div>

            @php
                $periodStatusClasses = [
                    'draft' => 'bg-slate-100 text-slate-600',
                    'processing' => 'bg-amber-50 text-amber-700',
                    'approved' => 'bg-blue-50 text-blue-700',
                    'paid' => 'bg-green-50 text-green-700',
                    'closed' => 'bg-purple-50 text-purple-700',
                ];

                $periodStatusLabels = [
                    'draft' => 'Draft',
                    'processing' => 'Processing',
                    'approved' => 'Approved',
                    'paid' => 'Paid',
                    'closed' => 'Closed',
                ];
            @endphp

            <span class="inline-flex h-fit rounded-full px-4 py-2 text-xs font-bold {{ $periodStatusClasses[$payrollPeriod->status] ?? 'bg-slate-100 text-slate-600' }}">
                {{ $periodStatusLabels[$payrollPeriod->status] ?? ucfirst($payrollPeriod->status) }}
            </span>
        </div>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-semibold">Terjadi kesalahan:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Informasi Periode --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="mb-4 font-bold text-slate-800">
            Informasi Periode
        </h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <p class="text-xs text-slate-400">Tanggal Mulai</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $payrollPeriod->start_date->format('d/m/Y') }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-400">Tanggal Akhir</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $payrollPeriod->end_date->format('d/m/Y') }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-400">Tanggal Pembayaran</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $payrollPeriod->payment_date?->format('d/m/Y') ?? 'Belum ditentukan' }}
                </p>
            </div>
        </div>

        @if($payrollPeriod->notes)
            <div class="mt-4 border-t border-slate-100 pt-4">
                <p class="text-xs text-slate-400">Catatan</p>
                <p class="mt-1 text-sm text-slate-700">
                    {{ $payrollPeriod->notes }}
                </p>
            </div>
        @endif
    </div>

    {{-- Ringkasan Payroll --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Karyawan</p>
            <h3 class="mt-2 text-2xl font-bold text-slate-800">
                {{ $payrollPeriod->payrolls_count }}
            </h3>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Pendapatan Kotor</p>
            <h3 class="mt-2 text-xl font-bold text-green-600">
                Rp{{ number_format((float) $totalGrossSalary, 0, ',', '.') }}
            </h3>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Potongan</p>
            <h3 class="mt-2 text-xl font-bold text-red-600">
                Rp{{ number_format((float) $totalDeductions, 0, ',', '.') }}
            </h3>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Gaji Bersih</p>
            <h3 class="mt-2 text-xl font-bold text-indigo-600">
                Rp{{ number_format((float) $totalNetSalary, 0, ',', '.') }}
            </h3>
        </div>

    </div>

    {{-- Status Payroll --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="text-xs text-slate-500">Menunggu Approval</p>
            <p class="mt-1 text-xl font-bold text-amber-600">
                {{ $calculatedCount }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="text-xs text-slate-500">Disetujui</p>
            <p class="mt-1 text-xl font-bold text-blue-600">
                {{ $approvedCount }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="text-xs text-slate-500">Sudah Dibayar</p>
            <p class="mt-1 text-xl font-bold text-green-600">
                {{ $paidCount }}
            </p>
        </div>

    </div>

    {{-- Aksi Payroll --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="font-bold text-slate-800">
                    Proses Payroll
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    @if($payrollPeriod->status === 'draft')
                        Generate perhitungan gaji untuk seluruh karyawan aktif.
                    @elseif($payrollPeriod->status === 'processing')
                        Periksa hasil perhitungan sebelum melanjutkan approval.
                    @elseif($payrollPeriod->status === 'approved')
                        Payroll telah disetujui. Silakan ekspor data transfer.
                    @elseif($payrollPeriod->status === 'paid')
                        Seluruh payroll telah ditandai sebagai sudah dibayar.
                    @else
                        Periode payroll ini telah ditutup.
                    @endif
                </p>
            </div>

            <div class="flex flex-wrap gap-2">

                {{-- Generate Payroll --}}
                @if($payrollPeriod->status === 'draft' && $payrollPeriod->payrolls->isEmpty())
                    <form method="POST"
                          action="{{ route('administrator.payrolls.generate', $payrollPeriod->id) }}"
                          onsubmit="return confirm('Generate payroll untuk seluruh karyawan aktif? Pastikan komponen gaji sudah benar.')">

                        @csrf

                        <button type="submit"
                                class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                            Generate Payroll
                        </button>
                    </form>
                @endif

                {{-- Lanjut Approval --}}
                @if($payrollPeriod->status === 'processing')
                    <a href="{{ route('administrator.approvals.payroll.show', $payrollPeriod->id) }}"
                       class="rounded-lg bg-amber-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-amber-600">
                        Lanjut ke Approval
                    </a>
                @endif

                {{-- Export CSV --}}
                @if($payrollPeriod->status === 'approved')
                    <a href="{{ route('administrator.payrolls.export', $payrollPeriod->id) }}"
                       class="rounded-lg bg-green-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-700">
                        Export CSV Transfer
                    </a>

                    {{-- Tandai Sudah Dibayar --}}
                    <form method="POST"
                          action="{{ route('administrator.payrolls.paid', $payrollPeriod->id) }}"
                          onsubmit="return confirm('Apakah seluruh gaji karyawan pada periode ini sudah benar-benar ditransfer?')">

                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                            Tandai Sudah Dibayar
                        </button>
                    </form>
                @endif

            </div>
        </div>

        @if($payrollPeriod->status === 'approved')
            <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3">
                <p class="text-xs leading-relaxed text-amber-700">
                    <strong>Perhatian:</strong>
                    File CSV yang dihasilkan saat ini menggunakan nomor rekening dummy
                    untuk simulasi. File ini belum merupakan template resmi upload
                    payroll BCA. Pastikan transfer benar-benar sudah dilakukan
                    sebelum menekan tombol Tandai Sudah Dibayar.
                </p>
            </div>
        @endif

    </div>

    {{-- Tabel Hasil Payroll --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-bold text-slate-800">
                Hasil Perhitungan Gaji
            </h2>

            <p class="mt-1 text-xs text-slate-500">
                Rincian payroll seluruh karyawan pada periode ini.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Karyawan</th>
                        <th class="px-5 py-4">Gaji Pokok</th>
                        <th class="px-5 py-4">Bonus</th>
                        <th class="px-5 py-4">Potongan</th>
                        <th class="px-5 py-4">Gaji Bersih</th>
                        <th class="px-5 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($payrollPeriod->payrolls as $payroll)
                        <tr class="hover:bg-slate-50">

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $payroll->employee?->full_name ?? 'Karyawan tidak tersedia' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $payroll->employee?->employee_code ?? '-' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $payroll->employee?->department?->name ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-slate-700">
                                Rp{{ number_format((float) $payroll->basic_salary, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-green-600">
                                Rp{{ number_format((float) $payroll->total_earnings, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-red-600">
                                Rp{{ number_format((float) $payroll->total_deductions, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 font-bold text-indigo-600">
                                Rp{{ number_format((float) $payroll->net_salary, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                @php
                                    $payrollStatusClasses = [
                                        'draft' => 'bg-slate-100 text-slate-600',
                                        'calculated' => 'bg-amber-50 text-amber-700',
                                        'approved' => 'bg-blue-50 text-blue-700',
                                        'paid' => 'bg-green-50 text-green-700',
                                    ];

                                    $payrollStatusLabels = [
                                        'draft' => 'Draft',
                                        'calculated' => 'Calculated',
                                        'approved' => 'Approved',
                                        'paid' => 'Paid',
                                    ];
                                @endphp

                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $payrollStatusClasses[$payroll->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $payrollStatusLabels[$payroll->status] ?? ucfirst($payroll->status) }}
                                </span>
                            </td>

                        </tr>

                        {{-- Rincian Komponen Gaji --}}
                        <tr class="bg-slate-50/70">
                            <td colspan="6" class="px-5 py-3">
                                <details>
                                    <summary class="cursor-pointer text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                        Lihat rincian komponen gaji
                                    </summary>

                                    <div class="mt-3 overflow-x-auto rounded-lg border border-slate-200 bg-white">
                                        <table class="w-full text-left text-xs">
                                            <thead class="bg-slate-50 text-slate-500">
                                                <tr>
                                                    <th class="px-4 py-3">Komponen</th>
                                                    <th class="px-4 py-3">Jenis</th>
                                                    <th class="px-4 py-3">Nominal</th>
                                                </tr>
                                            </thead>

                                            <tbody class="divide-y divide-slate-100">
                                                @forelse($payroll->details as $detail)
                                                    <tr>
                                                        <td class="px-4 py-3 font-medium text-slate-700">
                                                            {{ $detail->component_name }}
                                                        </td>

                                                        <td class="px-4 py-3">
                                                            @if($detail->type === 'earning')
                                                                <span class="text-green-600">Pendapatan</span>
                                                            @else
                                                                <span class="text-red-600">Potongan</span>
                                                            @endif
                                                        </td>

                                                        <td class="px-4 py-3 font-semibold text-slate-700">
                                                            Rp{{ number_format((float) $detail->amount, 0, ',', '.') }}
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="3" class="px-4 py-4 text-center text-slate-400">
                                                            Tidak ada rincian komponen.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </details>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <p class="font-medium text-slate-600">
                                    Belum ada hasil perhitungan payroll.
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    Gunakan tombol Generate Payroll untuk memulai.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>

                @if($payrollPeriod->payrolls->isNotEmpty())
                    <tfoot class="border-t-2 border-slate-200 bg-slate-50">
                        <tr>
                            <td class="px-5 py-4 font-bold text-slate-800">
                                TOTAL
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-800">
                                Rp{{ number_format((float) $totalBasicSalary, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-green-600">
                                Rp{{ number_format((float) $totalEarnings, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-red-600">
                                Rp{{ number_format((float) $totalDeductions, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 font-bold text-indigo-600">
                                Rp{{ number_format((float) $totalNetSalary, 0, ',', '.') }}
                            </td>

                            <td></td>
                        </tr>
                    </tfoot>
                @endif

            </table>
        </div>

    </div>

</div>
@endsection