@extends('layouts.administrator.app')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div>
        <div class="mb-2 text-sm text-slate-500">
            Payroll Management / Salary Components
        </div>

        <h1 class="text-2xl font-bold text-slate-800">
            Salary Components
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Kelola master gaji pokok, tunjangan, bonus, dan potongan karyawan.
        </p>
    </div>

    {{-- Flash Message --}}
    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Terdapat kesalahan input:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Komponen</p>
            <h3 class="mt-2 text-2xl font-bold text-slate-800">
                {{ $totalComponents }}
            </h3>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Komponen Aktif</p>
            <h3 class="mt-2 text-2xl font-bold text-green-600">
                {{ $activeComponents }}
            </h3>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Penghasilan</p>
            <h3 class="mt-2 text-2xl font-bold text-indigo-600">
                {{ $earningComponents }}
            </h3>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Potongan</p>
            <h3 class="mt-2 text-2xl font-bold text-red-600">
                {{ $deductionComponents }}
            </h3>
        </div>

    </div>

    {{-- Create Component --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-6 py-5">
            <h3 class="font-bold text-slate-800">
                Tambah Komponen Gaji
            </h3>
            <p class="mt-1 text-sm text-slate-500">
                Tambahkan jenis penghasilan atau potongan baru.
            </p>
        </div>

        <form action="{{ route('administrator.salary-components.store') }}"
              method="POST"
              class="space-y-5 p-6">

            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Nama Komponen
                    </label>
                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           placeholder="Contoh: Gaji Pokok"
                           required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Kode Komponen
                    </label>
                    <input type="text"
                           name="code"
                           value="{{ old('code') }}"
                           placeholder="Contoh: BASIC"
                           required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm uppercase outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                    <p class="mt-1 text-xs text-slate-400">
                        Gunakan kode unik, misalnya BASIC, TRANSPORT, BONUS.
                    </p>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Jenis Komponen
                    </label>
                    <select name="type"
                            required
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-500">
                        <option value="">Pilih jenis</option>
                        <option value="earning" @selected(old('type') === 'earning')>
                            Penghasilan
                        </option>
                        <option value="deduction" @selected(old('type') === 'deduction')>
                            Potongan
                        </option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Tipe Perhitungan
                    </label>
                    <select name="calculation_type"
                            required
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-500">
                        <option value="">Pilih tipe</option>
                        <option value="fixed" @selected(old('calculation_type') === 'fixed')>
                            Tetap (Fixed)
                        </option>
                        <option value="variable" @selected(old('calculation_type') === 'variable')>
                            Variabel (Variable)
                        </option>
                    </select>
                </div>

            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Deskripsi
                </label>
                <textarea name="description"
                          rows="3"
                          placeholder="Keterangan komponen gaji..."
                          class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-500">{{ old('description') }}</textarea>
            </div>

            <label class="flex items-center gap-3 text-sm text-slate-600">
                <input type="checkbox"
                       name="is_taxable"
                       value="1"
                       @checked(old('is_taxable'))
                       class="h-4 w-4 rounded border-slate-300 text-indigo-600">
                Komponen termasuk objek pajak
            </label>

            <div class="flex justify-end">
                <button type="submit"
                        class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">
                    + Tambah Komponen
                </button>
            </div>

        </form>
    </div>

    {{-- Component List --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-6 py-5">
            <h3 class="font-bold text-slate-800">
                Daftar Komponen Gaji
            </h3>
            <p class="mt-1 text-sm text-slate-500">
                Kelola komponen yang tersedia untuk digunakan pada karyawan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Komponen</th>
                        <th class="px-6 py-4">Kode</th>
                        <th class="px-6 py-4">Jenis</th>
                        <th class="px-6 py-4">Perhitungan</th>
                        <th class="px-6 py-4">Objek Pajak</th>
                        <th class="px-6 py-4">Digunakan</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($components as $component)

                        <tr class="align-top hover:bg-slate-50">

                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $component->name }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $component->description ?: 'Tidak ada deskripsi' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                <span class="rounded-lg bg-slate-100 px-2.5 py-1 font-mono text-xs font-semibold text-slate-700">
                                    {{ $component->code }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                @if ($component->type === 'earning')
                                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                        Penghasilan
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                        Potongan
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $component->calculation_type === 'fixed' ? 'Tetap' : 'Variabel' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $component->is_taxable ? 'Ya' : 'Tidak' }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $component->employee_salary_components_count }} karyawan
                            </td>

                            <td class="px-6 py-4">
                                @if ($component->is_active)
                                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex flex-col gap-3">

                                    <details>
                                        <summary class="cursor-pointer font-semibold text-indigo-600 hover:text-indigo-800">
                                            Edit
                                        </summary>

                                        <form action="{{ route('administrator.salary-components.update', $component) }}"
                                              method="POST"
                                              class="mt-3 w-72 space-y-3 rounded-xl border border-slate-200 bg-white p-4">

                                            @csrf
                                            @method('PUT')

                                            <input type="text"
                                                   name="name"
                                                   value="{{ $component->name }}"
                                                   required
                                                   placeholder="Nama komponen"
                                                   class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">

                                            <input type="text"
                                                   name="code"
                                                   value="{{ $component->code }}"
                                                   required
                                                   placeholder="Kode"
                                                   class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm uppercase">

                                            <select name="type"
                                                    required
                                                    class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                                                <option value="earning" @selected($component->type === 'earning')>
                                                    Penghasilan
                                                </option>
                                                <option value="deduction" @selected($component->type === 'deduction')>
                                                    Potongan
                                                </option>
                                            </select>

                                            <select name="calculation_type"
                                                    required
                                                    class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                                                <option value="fixed" @selected($component->calculation_type === 'fixed')>
                                                    Tetap
                                                </option>
                                                <option value="variable" @selected($component->calculation_type === 'variable')>
                                                    Variabel
                                                </option>
                                            </select>

                                            <textarea name="description"
                                                      rows="2"
                                                      placeholder="Deskripsi"
                                                      class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">{{ $component->description }}</textarea>

                                            <label class="flex items-center gap-2 text-xs text-slate-600">
                                                <input type="checkbox"
                                                       name="is_taxable"
                                                       value="1"
                                                       @checked($component->is_taxable)>
                                                Termasuk objek pajak
                                            </label>

                                            <button type="submit"
                                                    class="w-full rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-700">
                                                Simpan Perubahan
                                            </button>

                                        </form>
                                    </details>

                                    <form action="{{ route('administrator.salary-components.status', $component) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="text-xs font-semibold {{ $component->is_active ? 'text-red-600 hover:text-red-800' : 'text-green-600 hover:text-green-800' }}">
                                            {{ $component->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <p class="font-semibold text-slate-600">
                                    Belum ada komponen gaji.
                                </p>
                                <p class="mt-1 text-sm text-slate-400">
                                    Tambahkan komponen pertama melalui formulir di atas.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection
