
@extends('layouts.administrator.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Payroll Management
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Kelola periode penggajian dan proses perhitungan gaji karyawan.
        </p>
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

    {{-- Form Buat Periode --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-5">
            <h2 class="font-bold text-slate-800">
                Buat Periode Payroll
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                Tentukan periode penggajian yang akan diproses.
            </p>
        </div>

        <form method="POST"
              action="{{ route('administrator.payrolls.store') }}"
              class="grid grid-cols-1 gap-4 md:grid-cols-2">

            @csrf

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Nama Periode
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Contoh: Payroll Januari 2027"
                       required
                       class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Tanggal Mulai
                </label>

                <input type="date"
                       name="start_date"
                       value="{{ old('start_date') }}"
                       required
                       class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Tanggal Akhir
                </label>

                <input type="date"
                       name="end_date"
                       value="{{ old('end_date') }}"
                       required
                       class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Tanggal Pembayaran
                </label>

                <input type="date"
                       name="payment_date"
                       value="{{ old('payment_date') }}"
                       class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">

                <p class="mt-1 text-xs text-slate-400">
                    Opsional, dapat diisi kemudian.
                </p>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Catatan
                </label>

                <input type="text"
                       name="notes"
                       value="{{ old('notes') }}"
                       placeholder="Catatan periode payroll..."
                       class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
            </div>

            <div class="md:col-span-2 flex justify-end">
                <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                    + Buat Periode Payroll
                </button>
            </div>

        </form>
    </div>

    {{-- Daftar Periode --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-bold text-slate-800">
                Riwayat Periode Payroll
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                Daftar seluruh periode penggajian perusahaan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Periode</th>
                        <th class="px-5 py-4">Rentang Tanggal</th>
                        <th class="px-5 py-4">Tanggal Pembayaran</th>
                        <th class="px-5 py-4 text-center">Jumlah Karyawan</th>
                        <th class="px-5 py-4">Total Gaji Bersih</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($payrollPeriods as $period)
                        <tr class="hover:bg-slate-50">

                            <td class="px-5 py-4">
                                <div class="font-semibold text-slate-800">
                                    {{ $period->name }}
                                </div>
                                <div class="mt-1 text-xs text-slate-400">
                                    Payroll #{{ $period->id }}
                                </div>
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $period->start_date->format('d/m/Y') }}
                                -
                                {{ $period->end_date->format('d/m/Y') }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $period->payment_date?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                {{ $period->payrolls_count }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-800">
                                Rp{{ number_format((float) ($period->payrolls_sum_net_salary ?? 0), 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                @php
                                    $statusClasses = [
                                        'draft' => 'bg-slate-100 text-slate-600',
                                        'processing' => 'bg-amber-50 text-amber-700',
                                        'approved' => 'bg-blue-50 text-blue-700',
                                        'paid' => 'bg-green-50 text-green-700',
                                        'closed' => 'bg-purple-50 text-purple-700',
                                    ];

                                    $statusLabels = [
                                        'draft' => 'Draft',
                                        'processing' => 'Processing',
                                        'approved' => 'Approved',
                                        'paid' => 'Paid',
                                        'closed' => 'Closed',
                                    ];
                                @endphp

                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses[$period->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $statusLabels[$period->status] ?? ucfirst($period->status) }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('administrator.payrolls.show', $period->id) }}"
                                   class="inline-flex rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-700">
                                    Detail
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <p class="font-medium text-slate-600">
                                    Belum ada periode payroll.
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    Buat periode payroll pertama untuk memulai.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        @if($payrollPeriods->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $payrollPeriods->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
