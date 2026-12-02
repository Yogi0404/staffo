
@extends('layouts.employee.app')

@section('title', 'Attendance History')

@section('content')

@php
    $statusLabels = [
        'present' => 'Present',
        'late' => 'Late',
        'absent' => 'Absent',
        'incomplete' => 'Incomplete',
    ];

    $statusStyles = [
        'present' => 'bg-green-100 text-green-700',
        'late' => 'bg-red-100 text-red-700',
        'absent' => 'bg-gray-100 text-gray-700',
        'incomplete' => 'bg-yellow-100 text-yellow-700',
    ];
@endphp

<div class="space-y-6">

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-xl font-bold text-[#11152B]">Attendance History</h1>
            <p class="mt-1 text-sm text-[#7B80A0]">
                Seluruh catatan kehadiran kamu.
            </p>
        </div>

        <a href="{{ route('employee.attendances.index') }}"
           class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50">
            Kembali ke Absensi
        </a>
    </div>

    <div class="rounded-2xl bg-white p-6 shadow-sm">

        <form method="GET"
              action="{{ route('employee.attendances.history') }}"
              class="grid grid-cols-1 gap-4 md:grid-cols-4">

            <div>
                <label class="mb-2 block text-xs font-semibold text-gray-500">
                    Dari Tanggal
                </label>
                <input type="date"
                       name="start_date"
                       value="{{ request('start_date') }}"
                       class="w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm">
            </div>

            <div>
                <label class="mb-2 block text-xs font-semibold text-gray-500">
                    Sampai Tanggal
                </label>
                <input type="date"
                       name="end_date"
                       value="{{ request('end_date') }}"
                       class="w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm">
            </div>

            <div>
                <label class="mb-2 block text-xs font-semibold text-gray-500">
                    Status
                </label>
                <select name="status"
                        class="w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm">
                    <option value="">Semua Status</option>
                    <option value="present" @selected(request('status') === 'present')>Present</option>
                    <option value="late" @selected(request('status') === 'late')>Late</option>
                    <option value="absent" @selected(request('status') === 'absent')>Absent</option>
                    <option value="incomplete" @selected(request('status') === 'incomplete')>Incomplete</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="flex-1 rounded-xl bg-[#6259CA] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#5148B5]">
                    Filter
                </button>

                <a href="{{ route('employee.attendances.history') }}"
                   class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-600">
                    Reset
                </a>
            </div>
        </form>

        <div class="mt-5 flex flex-wrap gap-2 border-t border-gray-100 pt-5">
            <a href="{{ route('employee.attendances.history-export', request()->query()) }}"
               class="rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-700">
                Export Excel (CSV)
            </a>

            <a href="{{ route('employee.attendances.history-export-pdf', request()->query()) }}"
               target="_blank"
               class="rounded-xl bg-red-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-600">
                Cetak / Simpan PDF
            </a>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl bg-white p-6 shadow-sm">

        <div class="mb-5">
            <h2 class="font-bold text-[#11152B]">Daftar Riwayat</h2>
            <p class="mt-1 text-sm text-gray-500">
                Menampilkan {{ $attendances->firstItem() ?? 0 }}
                sampai {{ $attendances->lastItem() ?? 0 }}
                dari {{ $attendances->total() }} catatan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-[#F2F4F9] text-xs uppercase text-gray-500">
                        <th class="rounded-l-xl px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Check-in</th>
                        <th class="px-4 py-3">Check-out</th>
                        <th class="px-4 py-3">Durasi</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="rounded-r-xl px-4 py-3 text-center">Detail</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($attendances as $item)
                        <tr class="hover:bg-gray-50">

                            <td class="whitespace-nowrap px-4 py-4 font-semibold text-gray-800">
                                {{ $item->attendance_date->format('d M Y') }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-4 text-gray-600">
                                {{ $item->check_in?->format('H:i') ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-4 text-gray-600">
                                {{ $item->check_out?->format('H:i') ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-4 text-gray-600">
                                @if($item->work_duration !== null)
                                    {{ intdiv((int) $item->work_duration, 60) }} jam
                                    {{ (int) $item->work_duration % 60 }} menit
                                @else
                                    -
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-4 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$item->status] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ $statusLabels[$item->status] ?? ucfirst($item->status) }}
                                </span>
                            </td>

                            <td class="px-4 py-4 text-center">
                                <a href="{{ route('employee.attendances.history-detail', $item->id) }}"
                                   class="font-semibold text-[#6259CA] hover:underline">
                                    Lihat Detail
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-gray-500">
                                Belum ada riwayat absensi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $attendances->links() }}
        </div>

    </div>
</div>

@endsection
