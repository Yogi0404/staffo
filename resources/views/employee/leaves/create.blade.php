@extends('layouts.employee.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Leave Request</h1>
            <p class="text-sm text-gray-500 mt-1">
                Lengkapi formulir berikut untuk mengajukan cuti.
            </p>
        </div>

        <a href="{{ route('employee.leaves.index') }}"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5
            bg-white border border-gray-200 hover:bg-gray-50 text-gray-700
            text-sm font-semibold rounded-xl transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            <p class="font-semibold mb-2">Periksa kembali data pengajuan:</p>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- Form --}}
        <div class="xl:col-span-2">
            <form action="{{ route('employee.leaves.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

                @csrf

                <div class="p-5 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-800">
                        Leave Information
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Masukkan informasi cuti yang ingin diajukan.
                    </p>
                </div>

                <div class="p-5 space-y-5">

                    {{-- Leave Type --}}
                    <div>
                        <label for="leave_type_id"
                            class="block text-sm font-semibold text-gray-700 mb-2">
                            Jenis Cuti <span class="text-red-500">*</span>
                        </label>

                        <select name="leave_type_id" id="leave_type_id"
                            required
                            class="w-full px-4 py-3 rounded-xl border border-gray-200
                            text-sm text-gray-700 bg-white focus:outline-none
                            focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                            <option value="">Pilih jenis cuti</option>

                            @foreach ($leaveTypes as $type)
                                @php
                                    $balance = $leaveBalances->firstWhere(
                                        'leave_type_id',
                                        $type->id
                                    );
                                @endphp

                                <option value="{{ $type->id }}"
                                    data-remaining="{{ $balance ? (float) $balance->remaining_days : 0 }}"
                                    data-deduct="{{ $type->deduct_from_balance ? '1' : '0' }}"
                                    data-attachment="{{ $type->requires_attachment ? '1' : '0' }}"
                                    @selected(old('leave_type_id') == $type->id)>

                                    {{ $type->name }}
                                    {{ $type->deduct_from_balance ? '(Potong Saldo)' : '(Tidak Potong Saldo)' }}
                                </option>
                            @endforeach
                        </select>

                        @error('leave_type_id')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Balance Information --}}
                    <div id="balanceInfo"
                        class="hidden p-4 rounded-xl border border-blue-100 bg-blue-50">

                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-medium text-blue-600">
                                    Sisa Saldo Cuti
                                </p>
                                <p class="text-2xl font-bold text-blue-700 mt-1">
                                    <span id="remainingBalance">0</span>
                                    <span class="text-sm font-medium">hari</span>
                                </p>
                            </div>

                            <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600"
                                    fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>

                        <p id="balanceDescription"
                            class="text-xs text-blue-600 mt-2">
                            Saldo cuti yang tersedia.
                        </p>
                    </div>

                    {{-- Date Range --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <div>
                            <label for="start_date"
                                class="block text-sm font-semibold text-gray-700 mb-2">
                                Tanggal Mulai <span class="text-red-500">*</span>
                            </label>

                            <input type="date"
                                name="start_date"
                                id="start_date"
                                min="{{ now()->toDateString() }}"
                                value="{{ old('start_date') }}"
                                required
                                class="w-full px-4 py-3 rounded-xl border border-gray-200
                                text-sm text-gray-700 focus:outline-none
                                focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                            @error('start_date')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="end_date"
                                class="block text-sm font-semibold text-gray-700 mb-2">
                                Tanggal Selesai <span class="text-red-500">*</span>
                            </label>

                            <input type="date"
                                name="end_date"
                                id="end_date"
                                min="{{ now()->toDateString() }}"
                                value="{{ old('end_date') }}"
                                required
                                class="w-full px-4 py-3 rounded-xl border border-gray-200
                                text-sm text-gray-700 focus:outline-none
                                focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                            @error('end_date')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- Duration Preview --}}
                    <div id="durationInfo"
                        class="hidden p-4 rounded-xl bg-gray-50 border border-gray-200">

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-gray-500">Estimasi Durasi Cuti</p>
                                <p class="text-xl font-bold text-gray-800 mt-1">
                                    <span id="totalDays">0</span> hari
                                </p>
                            </div>

                            <span class="text-xs text-gray-400">
                                Perhitungan kalender
                            </span>
                        </div>

                        <p class="text-xs text-gray-400 mt-2">
                            Termasuk hari Sabtu, Minggu, dan hari libur.
                        </p>
                    </div>

                    {{-- Reason --}}
                    <div>
                        <label for="reason"
                            class="block text-sm font-semibold text-gray-700 mb-2">
                            Alasan Cuti <span class="text-red-500">*</span>
                        </label>

                        <textarea name="reason" id="reason" rows="4"
                            required maxlength="2000"
                            placeholder="Jelaskan alasan pengajuan cuti..."
                            class="w-full px-4 py-3 rounded-xl border border-gray-200
                            text-sm text-gray-700 resize-none focus:outline-none
                            focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('reason') }}</textarea>

                        @error('reason')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Attachment --}}
                    <div>
                        <label for="attachment"
                            class="block text-sm font-semibold text-gray-700 mb-2">
                            Dokumen Pendukung
                            <span id="attachmentRequired" class="text-red-500 hidden">*</span>
                            <span id="attachmentOptional"
                                class="text-xs font-normal text-gray-400">
                                (Opsional)
                            </span>
                        </label>

                        <input type="file"
                            name="attachment"
                            id="attachment"
                            accept=".pdf,.jpg,.jpeg,.png"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200
                            text-sm text-gray-600 file:mr-4 file:py-2 file:px-4
                            file:rounded-lg file:border-0 file:bg-blue-50
                            file:text-blue-700 file:font-semibold
                            hover:file:bg-blue-100">

                        <p class="text-xs text-gray-400 mt-2">
                            Format PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.
                        </p>

                        <p id="attachmentNotice"
                            class="hidden text-xs text-amber-600 mt-2">
                            Jenis cuti ini mewajibkan dokumen pendukung.
                        </p>

                        @error('attachment')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Form Actions --}}
                <div class="p-5 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                    <a href="{{ route('employee.leaves.index') }}"
                        class="px-5 py-3 text-center text-sm font-semibold
                        text-gray-600 bg-gray-100 hover:bg-gray-200
                        rounded-xl transition">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-5 py-3 text-sm font-semibold text-white
                        bg-blue-600 hover:bg-blue-700 rounded-xl
                        transition shadow-sm">
                        Kirim Pengajuan
                    </button>

                </div>

            </form>
        </div>

        {{-- Information Sidebar --}}
        <div class="space-y-5">

            <div class="bg-white border border-gray-200 rounded-2xl p-5">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600"
                            fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800">Informasi Pengajuan</h3>
                </div>

                <ul class="space-y-3 text-sm text-gray-600">
                    <li class="flex gap-2">
                        <span class="text-blue-500">•</span>
                        Pastikan tanggal cuti sudah sesuai.
                    </li>
                    <li class="flex gap-2">
                        <span class="text-blue-500">•</span>
                        Pengajuan akan berstatus Pending setelah dikirim.
                    </li>
                    <li class="flex gap-2">
                        <span class="text-blue-500">•</span>
                        Pengajuan menunggu persetujuan administrator.
                    </li>
                    <li class="flex gap-2">
                        <span class="text-blue-500">•</span>
                        Pengajuan yang masih Pending dapat dibatalkan.
                    </li>
                </ul>
            </div>

            <div class="bg-amber-50 border border-amber-100 rounded-2xl p-5">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-5 h-5 text-amber-600"
                        fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2"
                            d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                    </svg>
                    <h3 class="font-bold text-amber-800 text-sm">
                        Perhatian
                    </h3>
                </div>

                <p class="text-xs text-amber-700 leading-relaxed">
                    Pastikan pengajuan sudah benar sebelum dikirim.
                    Saldo cuti hanya akan dikurangi apabila pengajuan
                    disetujui dan jenis cuti menggunakan saldo.
                </p>
            </div>

        </div>
    </div>

</div>

{{-- Form Interaction --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const leaveType = document.getElementById('leave_type_id');
    const balanceInfo = document.getElementById('balanceInfo');
    const remainingBalance = document.getElementById('remainingBalance');
    const balanceDescription = document.getElementById('balanceDescription');

    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');
    const durationInfo = document.getElementById('durationInfo');
    const totalDays = document.getElementById('totalDays');

    const attachment = document.getElementById('attachment');
    const attachmentRequired = document.getElementById('attachmentRequired');
    const attachmentOptional = document.getElementById('attachmentOptional');
    const attachmentNotice = document.getElementById('attachmentNotice');

    function updateLeaveType() {
        const option = leaveType.options[leaveType.selectedIndex];

        if (!option || !option.value) {
            balanceInfo.classList.add('hidden');
            attachment.required = false;
            attachmentRequired.classList.add('hidden');
            attachmentOptional.classList.remove('hidden');
            attachmentNotice.classList.add('hidden');
            return;
        }

        const remaining = parseFloat(option.dataset.remaining || 0);
        const deduct = option.dataset.deduct === '1';
        const requiresAttachment = option.dataset.attachment === '1';

        balanceInfo.classList.remove('hidden');

        if (deduct) {
            remainingBalance.textContent = remaining.toLocaleString('id-ID');
            balanceDescription.textContent =
                'Saldo yang tersedia untuk jenis cuti ini.';

            remainingBalance.classList.toggle('text-red-600', remaining <= 0);
            remainingBalance.classList.toggle('text-blue-700', remaining > 0);
        } else {
            remainingBalance.textContent = 'Tidak terbatas';
            balanceDescription.textContent =
                'Jenis cuti ini tidak mengurangi saldo cuti.';
        }

        attachment.required = requiresAttachment;
        attachmentRequired.classList.toggle('hidden', !requiresAttachment);
        attachmentOptional.classList.toggle('hidden', requiresAttachment);
        attachmentNotice.classList.toggle('hidden', !requiresAttachment);
    }

    function updateDuration() {
        if (!startDate.value || !endDate.value) {
            durationInfo.classList.add('hidden');
            return;
        }

        const start = new Date(startDate.value + 'T00:00:00');
        const end = new Date(endDate.value + 'T00:00:00');

        if (end < start) {
            durationInfo.classList.add('hidden');
            endDate.setCustomValidity(
                'Tanggal selesai tidak boleh sebelum tanggal mulai.'
            );
            return;
        }

        endDate.setCustomValidity('');

        const difference = Math.round(
            (end - start) / (1000 * 60 * 60 * 24)
        );

        totalDays.textContent = difference + 1;
        durationInfo.classList.remove('hidden');
    }

    startDate.addEventListener('change', function () {
        endDate.min = startDate.value || '{{ now()->toDateString() }}';
        updateDuration();
    });

    endDate.addEventListener('change', updateDuration);
    leaveType.addEventListener('change', updateLeaveType);

    updateLeaveType();
    updateDuration();
});
</script>
@endsection
