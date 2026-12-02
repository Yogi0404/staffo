@extends('layouts.administrator.app')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Employee Salary Settings
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Kelola struktur dan komponen gaji setiap karyawan.
        </p>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <form method="GET"
              action="{{ route('administrator.salary-settings.index') }}"
              class="flex flex-col gap-3 sm:flex-row">

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nama, kode, atau email karyawan..."
                class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">

            <button type="submit"
                    class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                Cari Karyawan
            </button>

            @if($search)
                <a href="{{ route('administrator.salary-settings.index') }}"
                   class="rounded-lg border border-slate-300 px-5 py-2.5 text-center text-sm font-medium text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-semibold text-slate-800">Daftar Karyawan</h2>
            <p class="mt-1 text-xs text-slate-500">
                Pilih karyawan untuk mengatur komponen gajinya.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Karyawan</th>
                        <th class="px-5 py-4">Departemen</th>
                        <th class="px-5 py-4">Jabatan</th>
                        <th class="px-5 py-4 text-center">Komponen Gaji</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($employees as $employee)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4">
                                <div class="font-semibold text-slate-800">
                                    {{ $employee->full_name }}
                                </div>
                                <div class="mt-1 text-xs text-slate-500">
                                    {{ $employee->employee_code }}
                                </div>
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $employee->department?->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $employee->position?->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                                    {{ $employee->salary_components_count }} komponen
                                </span>
                            </td>

                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('administrator.salary-settings.show', $employee->id) }}"
                                   class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-700">
                                    Atur Gaji
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <div class="font-medium text-slate-600">
                                    Karyawan tidak ditemukan.
                                </div>
                                <p class="mt-1 text-xs text-slate-400">
                                    Coba gunakan kata kunci pencarian lain.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($employees->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $employees->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
