@extends('layouts.employee.app')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div>
        <a href="{{ route('employee.overtimes.index') }}"
            class="inline-flex items-center gap-2 text-sm text-gray-500
            hover:text-blue-600 transition mb-3">
            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Riwayat Lembur
        </a>

        <h1 class="text-2xl font-bold text-gray-800">
            Form Pengajuan Lembur
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Isi informasi lembur dengan lengkap untuk diajukan kepada administrator.
        </p>
    </div>


    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            <p class="font-semibold mb-2">Pengajuan belum dapat dikirim:</p>

            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Main Form --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">

                <div class="p-5 sm:p-6 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-800">
                        Informasi Pengajuan
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Lengkapi tanggal, waktu, dan alasan lembur.
                    </p>
                </div>

                <form action="{{ route('employee.overtimes.store') }}"
                    method="POST"
                    class="p-5 sm:p-6 space-y-6">

                    @csrf

                    {{-- Employee Information --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Karyawan
                        </label>

                        <input type="text"
                            value="{{ $employee->full_name }}"
                            readonly
                            class="w-full px-4 py-3 rounded-xl border border-gray-200
                            bg-gray-50 text-gray-500 text-sm cursor-not-allowed">
                    </div>


                    {{-- Overtime Date --}}
                    <div>
                        <label for="overtime_date"
                            class="block text-sm font-semibold text-gray-700 mb-2">
                            Tanggal Lembur
                            <span class="text-red-500">*</span>
                        </label>

                        <input type="date"
                            name="overtime_date"
                            id="overtime_date"
                            min="{{ date('Y-m-d') }}"
                            value="{{ old('overtime_date') }}"
                            required
                            class="w-full px-4 py-3 rounded-xl border border-gray-200
                            focus:border-blue-500 focus:ring-2 focus:ring-blue-100
                            outline-none transition text-sm @error('overtime_date') border-red-400 @enderror">

                        @error('overtime_date')
                            <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                        @enderror

                        <p class="text-xs text-gray-400 mt-2">
                            Tanggal lembur tidak boleh sebelum hari ini.
                        </p>
                    </div>


                    {{-- Time --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <div>
                            <label for="start_time"
                                class="block text-sm font-semibold text-gray-700 mb-2">
                                Jam Mulai
                                <span class="text-red-500">*</span>
                            </label>

                            <input type="time"
                                name="start_time"
                                id="start_time"
                                value="{{ old('start_time') }}"
                                required
                                class="w-full px-4 py-3 rounded-xl border border-gray-200
                                focus:border-blue-500 focus:ring-2 focus:ring-blue-100
                                outline-none transition text-sm @error('start_time') border-red-400 @enderror">

                            @error('start_time')
                                <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="end_time"
                                class="block text-sm font-semibold text-gray-700 mb-2">
                                Jam Selesai
                                <span class="text-red-500">*</span>
                            </label>

                            <input type="time"
                                name="end_time"
                                id="end_time"
                                value="{{ old('end_time') }}"
                                required
                                class="w-full px-4 py-3 rounded-xl border border-gray-200
                                focus:border-blue-500 focus:ring-2 focus:ring-blue-100
                                outline-none transition text-sm @error('end_time') border-red-400 @enderror">

                            @error('end_time')
                                <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>


                    {{-- Duration Preview --}}
                    <div id="duration-preview"
                        class="hidden p-4 rounded-xl bg-blue-50 border border-blue-100">

                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-blue-800">
                                    Estimasi Durasi Lembur
                                </p>
                                <p class="text-xs text-blue-600 mt-1">
                                    Berdasarkan jam mulai dan selesai.
                                </p>
                            </div>

                            <div class="text-right">
                                <p id="duration-value"
                                    class="text-xl font-bold text-blue-700">
                                    0 jam
                                </p>
                                <p id="duration-minutes"
                                    class="text-xs text-blue-600">
                                    0 menit
                                </p>
                            </div>
                        </div>

                    </div>

                    <div id="time-error"
                        class="hidden p-3 rounded-xl bg-red-50 border border-red-200 text-sm text-red-600">
                        Jam selesai harus lebih besar dari jam mulai.
                    </div>


                    {{-- Reason --}}
                    <div>
                        <label for="reason"
                            class="block text-sm font-semibold text-gray-700 mb-2">
                            Alasan Lembur
                            <span class="text-red-500">*</span>
                        </label>

                        <textarea name="reason"
                            id="reason"
                            rows="5"
                            maxlength="2000"
                            required
                            placeholder="Jelaskan alasan kamu perlu melakukan lembur..."
                            class="w-full px-4 py-3 rounded-xl border border-gray-200
                            focus:border-blue-500 focus:ring-2 focus:ring-blue-100
                            outline-none transition text-sm resize-y @error('reason') border-red-400 @enderror">{{ old('reason') }}</textarea>

                        @error('reason')
                            <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                        @enderror

                        <div class="flex justify-between mt-2">
                            <p class="text-xs text-gray-400">
                                Jelaskan pekerjaan yang perlu diselesaikan.
                            </p>

                            <p class="text-xs text-gray-400">
                                Maksimal 2000 karakter
                            </p>
                        </div>
                    </div>


                    {{-- Form Actions --}}
                    <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-gray-100">

                        <a href="{{ route('employee.overtimes.index') }}"
                            class="inline-flex items-center justify-center px-5 py-3
                            rounded-xl border border-gray-200 text-gray-600
                            hover:bg-gray-50 text-sm font-semibold transition">
                            Batal
                        </a>

                        <button type="submit"
                            id="submit-button"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3
                            bg-blue-600 hover:bg-blue-700 text-white text-sm
                            font-semibold rounded-xl transition shadow-sm">

                            <svg class="w-5 h-5" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>

                            Kirim Pengajuan
                        </button>

                    </div>

                </form>
            </div>
        </div>


        {{-- Information Sidebar --}}
        <div class="space-y-5">

            {{-- Approval Information --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">

                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 3
                                c-2.755 0-5.293.93-7.312 2.5
                                A12.035 12.035 0 003 12c0 5.523 4.477 10
                                10 10s10-4.477 10-10c0-1.611-.381-3.134-1.058-4.484z" />
                        </svg>
                    </div>

                    <h3 class="font-bold text-gray-800">
                        Proses Persetujuan
                    </h3>
                </div>

                <div class="space-y-4">

                    <div class="flex gap-3">
                        <div class="w-7 h-7 shrink-0 rounded-full bg-blue-100
                            text-blue-700 flex items-center justify-center text-xs font-bold">
                            1
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-gray-700">
                                Kirim Pengajuan
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                Isi form dan kirim pengajuan lembur.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <div class="w-7 h-7 shrink-0 rounded-full bg-yellow-100
                            text-yellow-700 flex items-center justify-center text-xs font-bold">
                            2
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-gray-700">
                                Menunggu Persetujuan
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                Administrator akan memeriksa pengajuanmu.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <div class="w-7 h-7 shrink-0 rounded-full bg-green-100
                            text-green-700 flex items-center justify-center text-xs font-bold">
                            3
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-gray-700">
                                Hasil Persetujuan
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                Status pengajuan dapat dilihat pada riwayat lembur.
                            </p>
                        </div>
                    </div>

                </div>
            </div>


            {{-- Important Notes --}}
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5">

                <div class="flex items-center gap-2 mb-3">
                    <svg class="w-5 h-5 text-amber-600" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856
                            c1.54 0 2.502-1.667 1.732-3L13.732 4
                            c-.77-1.333-2.694-1.333-3.464 0L3.34 16
                            c-.77 1.333.192 3 1.732 3z" />
                    </svg>

                    <h3 class="font-bold text-amber-800 text-sm">
                        Hal yang Perlu Diperhatikan
                    </h3>
                </div>

                <ul class="space-y-2 text-xs text-amber-800">
                    <li class="flex gap-2">
                        <span>•</span>
                        <span>Pastikan tanggal dan waktu lembur sudah benar.</span>
                    </li>

                    <li class="flex gap-2">
                        <span>•</span>
                        <span>Jam selesai harus lebih besar dari jam mulai pada tanggal yang sama.</span>
                    </li>

                    <li class="flex gap-2">
                        <span>•</span>
                        <span>Pengajuan yang waktunya bertabrakan dengan pengajuan pending atau approved tidak dapat dikirim.</span>
                    </li>

                    <li class="flex gap-2">
                        <span>•</span>
                        <span>Pengajuan yang sudah dikirim akan berstatus menunggu persetujuan.</span>
                    </li>

                    <li class="flex gap-2">
                        <span>•</span>
                        <span>Pengajuan hanya dapat dibatalkan selama statusnya masih pending.</span>
                    </li>
                </ul>

            </div>

        </div>

    </div>

</div>


{{-- Duration Preview Script --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const startInput = document.getElementById('start_time');
    const endInput = document.getElementById('end_time');

    const preview = document.getElementById('duration-preview');
    const durationValue = document.getElementById('duration-value');
    const durationMinutes = document.getElementById('duration-minutes');
    const timeError = document.getElementById('time-error');
    const submitButton = document.getElementById('submit-button');

    function calculateDuration() {
        const start = startInput.value;
        const end = endInput.value;

        preview.classList.add('hidden');
        timeError.classList.add('hidden');
        submitButton.disabled = false;
        submitButton.classList.remove('opacity-50', 'cursor-not-allowed');

        if (!start || !end) {
            return;
        }

        const startParts = start.split(':').map(Number);
        const endParts = end.split(':').map(Number);

        const startMinutes = (startParts[0] * 60) + startParts[1];
        const endMinutes = (endParts[0] * 60) + endParts[1];

        if (endMinutes <= startMinutes) {
            timeError.classList.remove('hidden');
            submitButton.disabled = true;
            submitButton.classList.add('opacity-50', 'cursor-not-allowed');
            return;
        }

        const totalMinutes = endMinutes - startMinutes;
        const hours = Math.floor(totalMinutes / 60);
        const minutes = totalMinutes % 60;

        let durationText = '';

        if (hours > 0) {
            durationText += hours + ' jam';
        }

        if (minutes > 0) {
            durationText += (hours > 0 ? ' ' : '') + minutes + ' menit';
        }

        durationValue.textContent = durationText;
        durationMinutes.textContent = totalMinutes + ' menit total';

        preview.classList.remove('hidden');
    }

    startInput.addEventListener('change', calculateDuration);
    endInput.addEventListener('change', calculateDuration);

    calculateDuration();
});
</script>
@endsection