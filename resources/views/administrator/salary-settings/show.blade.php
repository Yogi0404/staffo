
@extends('layouts.administrator.app')

@section('content')
<div class="space-y-6">

    <div>
        <a href="{{ route('administrator.salary-settings.index') }}"
           class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
            ← Kembali ke Daftar Karyawan
        </a>

        <div class="mt-4">
            <h1 class="text-2xl font-bold text-slate-800">
                Pengaturan Gaji Karyawan
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Atur komponen pendapatan dan potongan karyawan.
            </p>
        </div>
    </div>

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

    {{-- Informasi Karyawan --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                    Informasi Karyawan
                </p>
                <h2 class="mt-2 text-xl font-bold text-slate-800">
                    {{ $employee->full_name }}
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $employee->employee_code }}
                </p>
            </div>

            <div class="text-sm text-slate-600">
                <p>
                    Departemen:
                    <span class="font-semibold text-slate-800">
                        {{ $employee->department?->name ?? '-' }}
                    </span>
                </p>
                <p class="mt-1">
                    Jabatan:
                    <span class="font-semibold text-slate-800">
                        {{ $employee->position?->name ?? '-' }}
                    </span>
                </p>
            </div>
        </div>
    </div>

    {{-- Ringkasan Gaji --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Pendapatan</p>
            <h3 class="mt-2 text-2xl font-bold text-green-600">
                Rp{{ number_format((float) $totalEarnings, 0, ',', '.') }}
            </h3>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Potongan</p>
            <h3 class="mt-2 text-2xl font-bold text-red-600">
                Rp{{ number_format((float) $totalDeductions, 0, ',', '.') }}
            </h3>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Estimasi Gaji Bersih</p>
            <h3 class="mt-2 text-2xl font-bold text-indigo-600">
                Rp{{ number_format((float) $netSalary, 0, ',', '.') }}
            </h3>
        </div>

    </div>

    {{-- Form Tambah Komponen --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-5">
            <h2 class="font-bold text-slate-800">Tambah Komponen Gaji</h2>
            <p class="mt-1 text-xs text-slate-500">
                Tentukan nominal komponen yang berlaku untuk karyawan ini.
            </p>
        </div>

        <form method="POST"
              action="{{ route('administrator.salary-settings.store', $employee->id) }}"
              class="grid grid-cols-1 gap-4 md:grid-cols-2">

            @csrf

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Komponen Gaji
                </label>

                <select name="salary_component_id"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                    <option value="">Pilih komponen gaji</option>

                    @foreach($salaryComponents as $component)
                        <option value="{{ $component->id }}"
                            {{ old('salary_component_id') == $component->id ? 'selected' : '' }}>
                            {{ $component->name }}
                            ({{ $component->type === 'earning' ? 'Pendapatan' : 'Potongan' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Nominal (Rp)
                </label>

                <input type="number"
                       name="amount"
                       min="0"
                       step="0.01"
                       value="{{ old('amount') }}"
                       placeholder="Contoh: 5000000"
                       required
                       class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Tanggal Mulai Berlaku
                </label>

                <input type="date"
                       name="effective_date"
                       value="{{ old('effective_date', now()->toDateString()) }}"
                       required
                       class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Tanggal Berakhir
                </label>

                <input type="date"
                       name="end_date"
                       value="{{ old('end_date') }}"
                       class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">

                <p class="mt-1 text-xs text-slate-400">
                    Kosongkan jika belum ada tanggal berakhir.
                </p>
            </div>

            <div class="flex items-end">
                <button type="submit"
                        class="w-full rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                    Simpan Komponen Gaji
                </button>
            </div>

        </form>
    </div>

    {{-- Komponen Aktif --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-bold text-slate-800">Komponen Gaji yang Berlaku</h2>
            <p class="mt-1 text-xs text-slate-500">
                Komponen yang berlaku pada tanggal hari ini.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Komponen</th>
                        <th class="px-5 py-4">Jenis</th>
                        <th class="px-5 py-4">Nominal</th>
                        <th class="px-5 py-4">Mulai Berlaku</th>
                        <th class="px-5 py-4">Berakhir</th>
                        <th class="px-5 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($currentComponents as $item)
                        <tr>
                            <td class="px-5 py-4 font-semibold text-slate-800">
                                {{ $item->salaryComponent?->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @if($item->salaryComponent?->type === 'earning')
                                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                        Pendapatan
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                        Potongan
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-700">
                                Rp{{ number_format((float) $item->amount, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $item->effective_date->format('d/m/Y') }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $item->end_date?->format('d/m/Y') ?? 'Tidak terbatas' }}
                            </td>

                            <td class="px-5 py-4">
                                @if($item->end_date === null)
                                    <form method="POST"
                                          action="{{ route('administrator.salary-settings.end', [$employee->id, $item->id]) }}"
                                          onsubmit="return confirm('Akhiri masa berlaku komponen gaji ini?')">
                                        @csrf
                                        @method('PATCH')

                                        <input type="date"
                                               name="end_date"
                                               min="{{ $item->effective_date->toDateString() }}"
                                               value="{{ now()->toDateString() }}"
                                               required
                                               class="mb-2 w-full rounded-lg border border-slate-300 px-2 py-1.5 text-xs">

                                        <button type="submit"
                                                class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-100">
                                            Akhiri
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">Sudah berakhir</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                Belum ada komponen gaji yang berlaku hari ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Riwayat Komponen --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-bold text-slate-800">Riwayat Komponen Gaji</h2>
            <p class="mt-1 text-xs text-slate-500">
                Seluruh komponen gaji yang pernah ditetapkan untuk karyawan ini.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Komponen</th>
                        <th class="px-5 py-4">Jenis</th>
                        <th class="px-5 py-4">Nominal</th>
                        <th class="px-5 py-4">Periode Berlaku</th>
                        <th class="px-5 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($employee->salaryComponents->sortByDesc('effective_date') as $item)
                        <tr>
                            <td class="px-5 py-4 font-medium text-slate-800">
                                {{ $item->salaryComponent?->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $item->salaryComponent?->type === 'earning' ? 'Pendapatan' : 'Potongan' }}
                            </td>

                            <td class="px-5 py-4 text-slate-700">
                                Rp{{ number_format((float) $item->amount, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $item->effective_date->format('d/m/Y') }}
                                –
                                {{ $item->end_date?->format('d/m/Y') ?? 'Tidak terbatas' }}
                            </td>

                            <td class="px-5 py-4">
                                @if($item->is_active && ($item->end_date === null || $item->end_date->isFuture() || $item->end_date->isToday()))
                                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                Belum ada riwayat komponen gaji.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
