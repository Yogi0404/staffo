
@extends('layouts.administrator.app')

@section('title', 'Tambah Absensi Manual')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Tambah Absensi Manual
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Input kehadiran karyawan melalui administrator atau HR.
            </p>
        </div>

        <a href="{{ route('administrator.manual-attendances.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5
                  bg-gray-100 text-gray-600 rounded-xl
                  hover:bg-gray-200 transition text-sm font-semibold">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- Information --}}
    <div class="flex items-start gap-3 p-4 bg-blue-50
                border border-blue-100 rounded-xl">
        <i class="fas fa-info-circle text-blue-600 mt-0.5"></i>

        <div>
            <p class="text-sm font-semibold text-blue-800">
                Informasi Absensi Manual
            </p>
            <p class="text-xs text-blue-700 mt-1 leading-relaxed">
                Gunakan formulir ini apabila karyawan mengalami kendala
                saat melakukan absensi normal. Pastikan tanggal dan jam
                kehadiran sesuai dengan laporan karyawan.
            </p>
        </div>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-200
                    text-red-700 rounded-xl">
            <p class="font-semibold text-sm mb-2">
                Terdapat kesalahan:
            </p>

            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Main Form --}}
    <div class="bg-white border border-gray-100 rounded-2xl
                shadow-sm overflow-hidden">

        {{-- Form Header --}}
        <div class="p-6 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50
                            flex items-center justify-center">
                    <i class="fas fa-user-clock text-blue-600"></i>
                </div>

                <div>
                    <h2 class="font-semibold text-gray-800">
                        Formulir Kehadiran
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">
                        Lengkapi seluruh informasi absensi karyawan.
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('administrator.manual-attendances.store') }}"
              method="POST"
              class="p-6 space-y-6">

            @csrf

            {{-- Employee Information --}}
            <div>
                <h3 class="text-sm font-semibold text-gray-800 mb-4">
                    Informasi Karyawan
                </h3>

                @php
                    $selectedEmployee = $employees->firstWhere(
                        'id',
                        old('employee_id')
                    );
                @endphp

                <div class="relative" id="employeeSearchWrapper">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Pilih Karyawan
                        <span class="text-red-500">*</span>
                    </label>

                    {{-- Search Input --}}
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>

                        <input
                            type="text"
                            id="employeeSearch"
                            autocomplete="off"
                            placeholder="Cari nama, kode, atau departemen karyawan..."
                            value="{{ $selectedEmployee
                                ? $selectedEmployee->employee_code . ' - ' . $selectedEmployee->full_name
                                : '' }}"
                            class="w-full pl-11 pr-12 py-3.5 border border-gray-200
                                   rounded-xl text-sm bg-white text-gray-700
                                   placeholder:text-gray-400
                                   focus:ring-4 focus:ring-blue-500/10
                                   focus:border-blue-500 outline-none transition
                                   @error('employee_id') border-red-400 @enderror"
                            {{ $employees->isEmpty() ? 'disabled' : '' }}
                        >

                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                        </div>
                    </div>

                    {{-- Hidden Employee ID --}}
                    <input
                        type="hidden"
                        name="employee_id"
                        id="employeeId"
                        value="{{ old('employee_id') }}"
                    >

                    {{-- Selected Employee Preview --}}
                    <div id="selectedEmployeePreview"
                         class="{{ $selectedEmployee ? '' : 'hidden' }} mt-3 p-4 rounded-xl border border-blue-100 bg-blue-50/60">

                        <div class="flex items-center gap-3">

                            <div class="w-12 h-12 flex-shrink-0">
                                @if($selectedEmployee && $selectedEmployee->photo)
                                    <img
                                        id="selectedEmployeeImage"
                                        src="{{ asset('storage/' . $selectedEmployee->photo) }}"
                                        class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-sm"
                                        alt="Foto karyawan"
                                    >
                                    <div id="selectedEmployeeFallback"
                                         class="hidden w-12 h-12 rounded-full bg-blue-100 text-blue-600 items-center justify-center font-bold text-sm">
                                        {{ strtoupper(substr($selectedEmployee->full_name, 0, 1)) }}
                                    </div>
                                @else
                                    <img
                                        id="selectedEmployeeImage"
                                        class="hidden w-12 h-12 rounded-full object-cover border-2 border-white shadow-sm"
                                        alt="Foto karyawan"
                                    >
                                    <div id="selectedEmployeeFallback"
                                         class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm">
                                        {{ $selectedEmployee ? strtoupper(substr($selectedEmployee->full_name, 0, 1)) : '' }}
                                    </div>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <p id="selectedEmployeeName" class="text-sm font-bold text-gray-800">
                                    {{ $selectedEmployee->full_name ?? '' }}
                                </p>

                                <p id="selectedEmployeeDetail" class="text-xs text-gray-500 mt-1">
                                    {{ $selectedEmployee
                                        ? $selectedEmployee->employee_code . ' • ' . ($selectedEmployee->department->name ?? 'Tanpa Departemen')
                                        : '' }}
                                </p>
                            </div>

                            <div class="flex items-center gap-1.5 text-blue-600 text-xs font-semibold">
                                <i class="fas fa-check-circle"></i>
                                Terpilih
                            </div>
                        </div>
                    </div>

                    {{-- Dropdown Search Results --}}
                    <div
                        id="employeeSearchResults"
                        class="hidden absolute z-50 w-full mt-2 bg-white
                               border border-gray-100 rounded-2xl shadow-xl
                               max-h-72 overflow-y-auto"
                    >

                        <div class="px-4 py-3 bg-gray-50 border-b border-gray-100">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Daftar Karyawan
                            </p>
                        </div>

                        @foreach($employees as $employee)
                            <button
                                type="button"
                                class="employee-option w-full text-left px-4 py-3
                                       hover:bg-blue-50/70 transition
                                       border-b border-gray-50 last:border-0"
                                data-id="{{ $employee->id }}"
                                data-search="{{ strtolower(
                                    $employee->employee_code . ' ' .
                                    $employee->full_name . ' ' .
                                    ($employee->department->name ?? '')
                                ) }}"
                                data-label="{{ $employee->employee_code }} - {{ $employee->full_name }}"
                                data-name="{{ $employee->full_name }}"
                                data-code="{{ $employee->employee_code }}"
                                data-department="{{ $employee->department->name ?? 'Tanpa Departemen' }}"
                                data-photo="{{ $employee->photo ? asset('storage/' . $employee->photo) : '' }}"
                                data-initial="{{ strtoupper(substr($employee->full_name, 0, 1)) }}"
                            >

                                <div class="flex items-center gap-3">

                                    {{-- Employee Photo --}}
                                    <div class="w-11 h-11 flex-shrink-0">
                                        @if($employee->photo)
                                            <img
                                                src="{{ asset('storage/' . $employee->photo) }}"
                                                alt="{{ $employee->full_name }}"
                                                class="w-11 h-11 rounded-full object-cover border border-gray-200"
                                                onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');"
                                            >

                                            <div class="hidden w-11 h-11 rounded-full bg-blue-100 text-blue-600 items-center justify-center font-bold">
                                                {{ strtoupper(substr($employee->full_name, 0, 1)) }}
                                            </div>
                                        @else
                                            <div class="w-11 h-11 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold">
                                                {{ strtoupper(substr($employee->full_name, 0, 1)) }}
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Employee Details --}}
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-semibold text-gray-800 truncate">
                                            {{ $employee->full_name }}
                                        </p>

                                        <div class="flex flex-wrap items-center gap-2 mt-1">
                                            <span class="text-xs text-blue-600 font-medium">
                                                {{ $employee->employee_code }}
                                            </span>

                                            <span class="text-gray-300">•</span>

                                            <span class="text-xs text-gray-500 truncate">
                                                {{ $employee->department->name ?? 'Tanpa Departemen' }}
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Selected Icon --}}
                                    <i class="fas fa-check-circle text-blue-600 ml-auto employee-selected-icon hidden"></i>

                                </div>
                            </button>
                        @endforeach

                        {{-- Empty Search Result --}}
                        <div
                            id="employeeNoResults"
                            class="hidden px-4 py-8 text-center"
                        >
                            <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-user-slash text-gray-400 text-lg"></i>
                            </div>

                            <p class="text-sm font-semibold text-gray-700">
                                Karyawan tidak ditemukan
                            </p>

                            <p class="text-xs text-gray-400 mt-1">
                                Coba gunakan kata kunci lainnya.
                            </p>
                        </div>

                    </div>

                    {{-- Employee Validation --}}
                    @error('employee_id')
                        <p class="text-xs text-red-500 mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                    @if($employees->isEmpty())
                        <p class="text-xs text-orange-600 mt-2">
                            Belum ada karyawan aktif yang tersedia.
                        </p>
                    @else
                        <p class="text-xs text-gray-400 mt-2">
                            <i class="fas fa-info-circle mr-1"></i>
                            Cari berdasarkan nama, kode karyawan, atau departemen.
                        </p>
                    @endif

                </div>
            </div>

            <div class="border-t border-gray-100"></div>

            {{-- Attendance Information --}}
            <div>
                <h3 class="text-sm font-semibold text-gray-800 mb-4">
                    Informasi Kehadiran
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                    {{-- Date --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal Absensi
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="date"
                            name="attendance_date"
                            value="{{ old('attendance_date', now()->toDateString()) }}"
                            max="{{ now()->toDateString() }}"
                            required
                            class="w-full px-4 py-3 border border-gray-200
                                   rounded-xl text-sm focus:ring-2
                                   focus:ring-blue-500 outline-none
                                   @error('attendance_date') border-red-400 @enderror"
                        >

                        @error('attendance_date')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Check In --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jam Masuk
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="time"
                            name="check_in"
                            value="{{ old('check_in', '08:00') }}"
                            required
                            class="w-full px-4 py-3 border border-gray-200
                                   rounded-xl text-sm focus:ring-2
                                   focus:ring-blue-500 outline-none
                                   @error('check_in') border-red-400 @enderror"
                        >

                        @error('check_in')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Check Out --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jam Pulang
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="time"
                            name="check_out"
                            value="{{ old('check_out', '17:00') }}"
                            required
                            class="w-full px-4 py-3 border border-gray-200
                                   rounded-xl text-sm focus:ring-2
                                   focus:ring-blue-500 outline-none
                                   @error('check_out') border-red-400 @enderror"
                        >

                        @error('check_out')
                            <p class="text-xs text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                </div>
            </div>

            <div class="border-t border-gray-100"></div>

            {{-- Reason --}}
            <div>
                <h3 class="text-sm font-semibold text-gray-800 mb-4">
                    Keterangan Kendala
                </h3>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Alasan Absensi Manual
                        <span class="text-red-500">*</span>
                    </label>

                    <textarea
                        name="manual_reason"
                        rows="4"
                        required
                        maxlength="1000"
                        placeholder="Contoh: Karyawan mengalami gangguan GPS pada perangkat sehingga tidak dapat melakukan absensi melalui sistem normal."
                        class="w-full px-4 py-3 border border-gray-200
                               rounded-xl text-sm focus:ring-2
                               focus:ring-blue-500 outline-none
                               resize-y
                               @error('manual_reason') border-red-400 @enderror"
                    >{{ old('manual_reason') }}</textarea>

                    @error('manual_reason')
                        <p class="text-xs text-red-500 mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                    <p class="text-xs text-gray-400 mt-2">
                        Jelaskan alasan mengapa karyawan membutuhkan absensi manual.
                    </p>
                </div>
            </div>

            {{-- Submit --}}
            <div class="flex flex-col-reverse sm:flex-row
                        justify-end gap-3 pt-4 border-t border-gray-100">

                <a href="{{ route('administrator.manual-attendances.index') }}"
                   class="px-5 py-3 text-center bg-gray-100
                          text-gray-600 rounded-xl hover:bg-gray-200
                          transition text-sm font-semibold">
                    Batal
                </a>

                <button
                    type="submit"
                    @disabled($employees->isEmpty())
                    class="inline-flex items-center justify-center gap-2
                           px-6 py-3 bg-blue-600 text-white rounded-xl
                           hover:bg-blue-700 transition text-sm
                           font-semibold shadow-sm
                           disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <i class="fas fa-save"></i>
                    Simpan Absensi
                </button>

            </div>

        </form>
    </div>

</div>

{{-- Employee Search Script --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('employeeSearch');
    const employeeId = document.getElementById('employeeId');
    const results = document.getElementById('employeeSearchResults');
    const noResults = document.getElementById('employeeNoResults');
    const wrapper = document.getElementById('employeeSearchWrapper');

    const preview = document.getElementById('selectedEmployeePreview');
    const previewImage = document.getElementById('selectedEmployeeImage');
    const previewFallback = document.getElementById('selectedEmployeeFallback');
    const previewName = document.getElementById('selectedEmployeeName');
    const previewDetail = document.getElementById('selectedEmployeeDetail');

    if (!searchInput || !employeeId || !results || !wrapper) {
        return;
    }

    const options = Array.from(document.querySelectorAll('.employee-option'));
    const form = searchInput.closest('form');

    // Filter karyawan berdasarkan kata kunci.
    function filterEmployees() {
        const keyword = searchInput.value.toLowerCase().trim();
        let found = 0;

        options.forEach(option => {
            const searchText = option.dataset.search || '';
            const match = searchText.includes(keyword);

            option.classList.toggle('hidden', !match);

            if (match) {
                found++;
            }
        });

        noResults.classList.toggle('hidden', found > 0);
        results.classList.remove('hidden');
    }

    // Tampilkan preview karyawan yang dipilih.
    function showPreview(option) {
        const photo = option.dataset.photo;
        const initial = option.dataset.initial || '?';

        preview.classList.remove('hidden');

        previewName.textContent = option.dataset.name;
        previewDetail.textContent =
            option.dataset.code + ' • ' + option.dataset.department;

        if (photo) {
            previewImage.src = photo;
            previewImage.classList.remove('hidden');
            previewFallback.classList.add('hidden');

            previewImage.onerror = function () {
                previewImage.classList.add('hidden');
                previewFallback.textContent = initial;
                previewFallback.classList.remove('hidden');
                previewFallback.classList.add('flex');
            };
        } else {
            previewImage.removeAttribute('src');
            previewImage.classList.add('hidden');

            previewFallback.textContent = initial;
            previewFallback.classList.remove('hidden');
            previewFallback.classList.add('flex');
        }
    }

    // Reset pilihan ketika pencarian diubah.
    function clearSelection() {
        employeeId.value = '';
        preview.classList.add('hidden');

        options.forEach(option => {
            option.querySelector('.employee-selected-icon')
                ?.classList.add('hidden');
        });
    }

    // Buka dropdown saat input difokuskan.
    searchInput.addEventListener('focus', filterEmployees);
    searchInput.addEventListener('click', filterEmployees);

    // Pencarian real-time.
    searchInput.addEventListener('input', function () {
        clearSelection();
        filterEmployees();
        searchInput.setCustomValidity('');
    });

    // Pilih karyawan.
    options.forEach(option => {
        option.addEventListener('click', function () {

            employeeId.value = this.dataset.id;
            searchInput.value = this.dataset.label;

            options.forEach(item => {
                item.querySelector('.employee-selected-icon')
                    ?.classList.add('hidden');
            });

            this.querySelector('.employee-selected-icon')
                ?.classList.remove('hidden');

            showPreview(this);

            results.classList.add('hidden');
            searchInput.setCustomValidity('');
        });
    });

    // Tutup dropdown ketika klik di luar area pencarian.
    document.addEventListener('click', function (event) {
        if (!wrapper.contains(event.target)) {
            results.classList.add('hidden');
        }
    });

    // Validasi sebelum formulir dikirim.
    if (form) {
        form.addEventListener('submit', function (event) {

            if (!employeeId.value) {
                event.preventDefault();

                searchInput.setCustomValidity(
                    'Silakan pilih karyawan dari daftar pencarian.'
                );

                searchInput.reportValidity();
                searchInput.focus();
            } else {
                searchInput.setCustomValidity('');
            }
        });
    }

});
</script>
@endsection
