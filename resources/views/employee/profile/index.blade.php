
@extends('layouts.employee.app')

@section('title', 'My Profile')

@section('content')

@php
    /*
     * Palet: navy #11152B | ungu #6259CA | bg #F2F4F9 | coral #F16D75 | hijau #22C03C
     */
    $card  = 'rounded-2xl bg-white shadow-[0_4px_20px_rgba(17,21,43,0.05)]';
    $input = 'w-full rounded-xl border-0 bg-[#F2F4F9] px-4 py-3 text-sm text-[#11152B] placeholder-[#9AA0BC] outline-none ring-1 ring-transparent transition focus:bg-white focus:ring-2 focus:ring-[#6259CA]/40';

    $statusKey = $employee->employment_status;
    $statusText = $statusKey ? ucfirst(str_replace('_', ' ', $statusKey)) : 'Status belum tersedia';

    $statusColor = [
        'active'     => 'bg-[#22C03C]/10 text-[#1E9E32]',
        'inactive'   => 'bg-[#7B80A0]/15 text-[#5B6082]',
        'resigned'   => 'bg-[#6259CA]/10 text-[#6259CA]',
        'terminated' => 'bg-[#F16D75]/10 text-[#E04855]',
    ];

    $dotColor = [
        'active' => '#22C03C',
        'inactive' => '#7B80A0',
        'resigned' => '#6259CA',
        'terminated' => '#F16D75',
    ];

    $personal = [
        'Full Name'   => $employee->full_name,
        'Employee ID' => $employee->employee_code,
        'Gender'      => $employee->gender ? ucfirst($employee->gender) : '-',
        'Birth Date'  => $employee->birth_date?->format('d F Y') ?? '-',
    ];

    $employment = [
        'Department'        => $employee->department?->name ?? '-',
        'Position'          => $employee->position?->name ?? '-',
        'Supervisor'        => $employee->supervisor?->full_name ?? '-',
        'Employment Type'   => $employee->employment_type ? ucfirst(str_replace('_', ' ', $employee->employment_type)) : '-',
        'Hire Date'         => $employee->hire_date?->format('d F Y') ?? '-',
        'Employment Status' => $employee->employment_status ? ucfirst(str_replace('_', ' ', $employee->employment_status)) : '-',
    ];

    $quick = [
        [
            'label' => 'Department',
            'value' => $employee->department?->name ?? '-',
            'icon' => '<path d="M3 7h18M5 7V5a2 2 0 012-2h10a2 2 0 012 2v2M5 7v12a2 2 0 002 2h10a2 2 0 002-2V7"/>'
        ],
        [
            'label' => 'Supervisor',
            'value' => $employee->supervisor?->full_name ?? '-',
            'icon' => '<circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 016-6h4a6 6 0 016 6v1"/>'
        ],
        [
            'label' => 'Hire Date',
            'value' => $employee->hire_date?->format('d M Y') ?? '-',
            'icon' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>'
        ],
    ];
@endphp

<div class="space-y-6">

    {{-- ================= HEADER ================= --}}
    <div>
        <h1 class="text-xl font-bold text-[#11152B]">My Profile</h1>
        <p class="mt-1 text-sm text-[#7B80A0]">
            Kelola informasi pribadi dan keamanan akun kamu.
        </p>
    </div>

    {{-- ================= ALERT SUCCESS ================= --}}
    @if (session('success'))
        <div class="flex items-center gap-3 rounded-xl bg-[#22C03C]/10 px-5 py-4 text-sm font-medium text-[#1E9E32]">
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9"/>
                <path d="M8 12.5l2.5 2.5L16 9.5"/>
            </svg>

            {{ session('success') }}
        </div>
    @endif

    {{-- ================= ALERT ERROR ================= --}}
    @if ($errors->any())
        <div class="rounded-xl bg-[#F16D75]/10 px-5 py-4">
            <div class="flex items-center gap-2 text-sm font-semibold text-[#E04855]">
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                    viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 8v4m0 4h.01"/>
                </svg>

                Terdapat kesalahan:
            </div>

            <ul class="mt-2 list-inside list-disc space-y-1 pl-1 text-sm text-[#E04855]/90">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- ================= KONTEN 2 KOLOM ================= --}}
    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-3">

        {{-- ================================================= --}}
        {{-- KIRI: KARTU PROFIL --}}
        {{-- ================================================= --}}
        <div class="{{ $card }} overflow-hidden xl:sticky xl:top-24">

            {{-- Header Gradient --}}
            <div class="relative h-24 overflow-hidden bg-gradient-to-r from-[#6259CA] to-[#8A82E8]">
                <div class="pointer-events-none absolute -right-8 -top-12 h-40 w-40 rounded-full bg-white/10"></div>
                <div class="pointer-events-none absolute left-10 -bottom-14 h-28 w-28 rounded-full bg-[#F16D75]/30 blur-xl"></div>
            </div>

            <div class="px-6 pb-6">

                {{-- Avatar dan Informasi Utama --}}
                <div class="relative z-10 -mt-12 flex flex-col items-center text-center">

                    {{-- Avatar --}}
                    <div class="relative">

                        <div id="profilePhotoPreview"
                            class="flex h-24 w-24 items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-[#6259CA] to-[#8A82E8] text-3xl font-bold text-white shadow-lg ring-4 ring-white">

                            @if ($employee->photo)
                                <img
                                    src="{{ asset('storage/' . $employee->photo) }}"
                                    alt="Foto Profil"
                                    class="h-full w-full object-cover">
                            @else
                                {{ strtoupper(substr($employee->full_name, 0, 1)) }}
                            @endif

                        </div>

                        {{-- Tombol Edit Foto --}}
                        <label
                            for="photoInput"
                            title="Ubah foto profil"
                            class="absolute bottom-0 right-0 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border-2 border-white bg-[#6259CA] text-white shadow-md transition hover:scale-110 hover:bg-[#7168D6]">

                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M12 20h9"/>
                                <path d="M16.5 3.5a2.12 2.12 0 013 3L9 17l-4 1 1-4Z"/>
                            </svg>
                        </label>

                    </div>

                    <h2 class="mt-4 text-lg font-bold text-[#11152B]">
                        {{ $employee->full_name }}
                    </h2>

                    <p class="mt-1 text-sm text-[#7B80A0]">
                        {{ $employee->position?->name ?? 'Jabatan belum ditentukan' }}
                    </p>

                    <div class="mt-4 flex flex-wrap items-center justify-center gap-2">

                        <span class="rounded-full bg-[#6259CA]/10 px-3 py-1 text-xs font-semibold text-[#6259CA]">
                            {{ $employee->employee_code }}
                        </span>

                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $statusColor[$statusKey] ?? 'bg-[#7B80A0]/15 text-[#5B6082]' }}">
                            <span
                                class="h-1.5 w-1.5 rounded-full"
                                style="background: {{ $dotColor[$statusKey] ?? '#7B80A0' }}">
                            </span>

                            {{ $statusText }}
                        </span>

                    </div>

                    {{-- Form Upload Foto --}}
                    <form
                        id="photoForm"
                        action="{{ route('employee.profile.update') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="mt-4 flex w-full flex-col items-center gap-3">

                        @csrf
                        @method('PATCH')

                        <input
                            type="file"
                            name="photo"
                            id="photoInput"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="hidden">

                        <p class="text-center text-[11px] text-[#9AA0BC]">
                            JPG, PNG, WEBP · Maksimal 3 MB
                        </p>

                        {{-- Nama File --}}
                        <p id="selectedPhotoName"
                            class="hidden max-w-full truncate text-xs font-medium text-[#6259CA]">
                        </p>

                        {{-- Tombol Simpan Foto --}}
                        <button
                            type="submit"
                            id="savePhotoButton"
                            class="hidden items-center gap-2 rounded-xl bg-[#6259CA] px-5 py-2.5 text-xs font-semibold text-white shadow-md shadow-[#6259CA]/20 transition hover:bg-[#7168D6]">

                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M5 4h11l3 3v13H5z"/>
                                <path d="M8 4v5h7V4M8 20v-6h8v6"/>
                            </svg>

                            Simpan Foto
                        </button>

                        {{-- Batalkan Preview --}}
                        <button
                            type="button"
                            id="cancelPhotoButton"
                            class="hidden text-xs font-medium text-[#E04855] transition hover:underline">
                            Batalkan
                        </button>

                    </form>

                </div>

                {{-- Quick Information --}}
                <div class="mt-6 space-y-3 border-t border-[#F2F4F9] pt-5">

                    @foreach ($quick as $q)
                        <div class="flex items-center gap-3">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#6259CA]/10 text-[#6259CA]">

                                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round" viewBox="0 0 24 24">
                                    {!! $q['icon'] !!}
                                </svg>

                            </div>

                            <div class="min-w-0">
                                <p class="text-[11px] font-semibold uppercase tracking-wide text-[#7B80A0]">
                                    {{ $q['label'] }}
                                </p>

                                <p class="truncate text-sm font-semibold text-[#11152B]">
                                    {{ $q['value'] }}
                                </p>
                            </div>

                        </div>
                    @endforeach

                </div>

            </div>
        </div>


        {{-- ================================================= --}}
        {{-- KANAN --}}
        {{-- ================================================= --}}
        <div class="space-y-6 xl:col-span-2">

            {{-- ============================================= --}}
            {{-- INFORMASI KARYAWAN --}}
            {{-- ============================================= --}}
            <div class="{{ $card }}">

                <div class="flex items-center gap-3 px-6 pt-6">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#6259CA]/10 text-[#6259CA]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round" viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 21v-1a6 6 0 016-6h4a6 6 0 016 6v1"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-base font-bold text-[#11152B]">
                            Informasi Karyawan
                        </h3>

                        <p class="text-sm text-[#7B80A0]">
                            Data identitas dan pekerjaan, dikelola oleh HR.
                        </p>
                    </div>

                </div>

                <div class="space-y-6 p-6">

                    {{-- Personal Information --}}
                    <div>

                        <p class="mb-3 text-[11px] font-bold uppercase tracking-[1.5px] text-[#6259CA]">
                            Personal
                        </p>

                        <dl class="grid grid-cols-1 gap-x-8 gap-y-4 sm:grid-cols-2">

                            @foreach ($personal as $label => $value)
                                <div>
                                    <dt class="text-xs font-medium text-[#7B80A0]">
                                        {{ $label }}
                                    </dt>

                                    <dd class="mt-1 text-sm font-semibold text-[#11152B]">
                                        {{ $value }}
                                    </dd>
                                </div>
                            @endforeach

                        </dl>

                    </div>

                    {{-- Employment Information --}}
                    <div class="border-t border-[#F2F4F9] pt-6">

                        <p class="mb-3 text-[11px] font-bold uppercase tracking-[1.5px] text-[#6259CA]">
                            Employment
                        </p>

                        <dl class="grid grid-cols-1 gap-x-8 gap-y-4 sm:grid-cols-2">

                            @foreach ($employment as $label => $value)
                                <div>
                                    <dt class="text-xs font-medium text-[#7B80A0]">
                                        {{ $label }}
                                    </dt>

                                    <dd class="mt-1 text-sm font-semibold text-[#11152B]">
                                        {{ $value }}
                                    </dd>
                                </div>
                            @endforeach

                        </dl>

                    </div>

                </div>
            </div>


            {{-- ============================================= --}}
            {{-- CONTACT INFORMATION --}}
            {{-- ============================================= --}}
            <div class="{{ $card }}">

                <div class="flex items-center gap-3 px-6 pt-6">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#22C03C]/10 text-[#1E9E32]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round" viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="M3 7l9 6 9-6"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-base font-bold text-[#11152B]">
                            Contact Information
                        </h3>

                        <p class="text-sm text-[#7B80A0]">
                            Informasi kontak yang dapat diperbarui.
                        </p>
                    </div>

                </div>

                <form
                    action="{{ route('employee.profile.update') }}"
                    method="POST"
                    class="p-6">

                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        {{-- Email --}}
                        <div>

                            <label class="mb-2 block text-xs font-semibold text-[#7B80A0]">
                                Email Address
                            </label>

                            <div class="relative">

                                <input
                                    type="email"
                                    value="{{ $employee->email ?: $user->email }}"
                                    readonly
                                    class="{{ $input }} cursor-not-allowed pr-10 text-[#7B80A0]">

                                <svg class="absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-[#9AA0BC]"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round" viewBox="0 0 24 24">
                                    <rect x="5" y="11" width="14" height="10" rx="2"/>
                                    <path d="M8 11V8a4 4 0 018 0v3"/>
                                </svg>

                            </div>

                            <p class="mt-1.5 text-xs text-[#9AA0BC]">
                                Email tidak dapat diubah melalui halaman ini.
                            </p>

                        </div>

                        {{-- Phone --}}
                        <div>

                            <label for="phone"
                                class="mb-2 block text-xs font-semibold text-[#7B80A0]">
                                Phone Number
                            </label>

                            <input
                                type="text"
                                id="phone"
                                name="phone"
                                value="{{ old('phone', $employee->phone) }}"
                                placeholder="Masukkan nomor telepon"
                                maxlength="20"
                                class="{{ $input }}">

                            @error('phone')
                                <p class="mt-1.5 text-xs text-[#E04855]">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- Address --}}
                        <div class="md:col-span-2">

                            <label for="address"
                                class="mb-2 block text-xs font-semibold text-[#7B80A0]">
                                Residential Address
                            </label>

                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                placeholder="Masukkan alamat lengkap"
                                class="{{ $input }} resize-none">{{ old('address', $employee->address) }}</textarea>

                            @error('address')
                                <p class="mt-1.5 text-xs text-[#E04855]">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>

                    <div class="mt-6 flex justify-end border-t border-[#F2F4F9] pt-5">

                        <button
                            type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#6259CA] px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-[#6259CA]/30 transition hover:bg-[#7168D6]">

                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M5 4h11l3 3v13H5z"/>
                                <path d="M8 4v5h7V4M8 20v-6h8v6"/>
                            </svg>

                            Save Changes

                        </button>

                    </div>

                </form>

            </div>


            {{-- ============================================= --}}
            {{-- CHANGE PASSWORD --}}
            {{-- ============================================= --}}
            <div class="{{ $card }}">

                <div class="flex items-center gap-3 px-6 pt-6">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F16D75]/10 text-[#E04855]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round" viewBox="0 0 24 24">
                            <rect x="5" y="11" width="14" height="10" rx="2"/>
                            <path d="M8 11V8a4 4 0 018 0v3"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-base font-bold text-[#11152B]">
                            Change Password
                        </h3>

                        <p class="text-sm text-[#7B80A0]">
                            Perbarui password untuk menjaga keamanan akun.
                        </p>
                    </div>

                </div>

                <form
                    action="{{ route('employee.profile.password') }}"
                    method="POST"
                    class="p-6">

                    @csrf
                    @method('PATCH')

                    <div class="space-y-5">

                        @foreach ([
                            [
                                'id' => 'current_password',
                                'label' => 'Current Password',
                                'auto' => 'current-password',
                                'ph' => 'Masukkan password saat ini'
                            ],
                            [
                                'id' => 'password',
                                'label' => 'New Password',
                                'auto' => 'new-password',
                                'ph' => 'Minimal 8 karakter'
                            ],
                            [
                                'id' => 'password_confirmation',
                                'label' => 'Confirm New Password',
                                'auto' => 'new-password',
                                'ph' => 'Ulangi password baru'
                            ],
                        ] as $f)

                            <div>

                                <label
                                    for="{{ $f['id'] }}"
                                    class="mb-2 block text-xs font-semibold text-[#7B80A0]">
                                    {{ $f['label'] }}
                                </label>

                                <div class="relative">

                                    <input
                                        type="password"
                                        id="{{ $f['id'] }}"
                                        name="{{ $f['id'] }}"
                                        required
                                        autocomplete="{{ $f['auto'] }}"
                                        placeholder="{{ $f['ph'] }}"
                                        class="{{ $input }} pr-12">

                                    <button
                                        type="button"
                                        data-toggle-pw="{{ $f['id'] }}"
                                        tabindex="-1"
                                        class="absolute right-3 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-lg text-[#9AA0BC] transition hover:text-[#6259CA]"
                                        aria-label="Tampilkan password">

                                        <svg class="h-[18px] w-[18px]"
                                            fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round" viewBox="0 0 24 24">

                                            <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>

                                            <path d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z"/>

                                        </svg>

                                    </button>

                                </div>

                            </div>

                        @endforeach

                    </div>

                    <div class="mt-6 flex justify-end border-t border-[#F2F4F9] pt-5">

                        <button
                            type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#11152B] px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-[#11152B]/20 transition hover:bg-[#202642]">

                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round" viewBox="0 0 24 24">
                                <circle cx="8" cy="15" r="4"/>
                                <path d="M11 12l9-9M16 7l3 3"/>
                            </svg>

                            Update Password

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>


{{-- ================================================= --}}
{{-- JAVASCRIPT --}}
{{-- ================================================= --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // PREVIEW FOTO PROFIL
    // ==========================================

    const photoInput = document.getElementById('photoInput');
    const photoPreview = document.getElementById('profilePhotoPreview');
    const savePhotoButton = document.getElementById('savePhotoButton');
    const cancelPhotoButton = document.getElementById('cancelPhotoButton');
    const selectedPhotoName = document.getElementById('selectedPhotoName');

    let previewObjectUrl = null;

    // Simpan tampilan avatar awal untuk tombol batal
    const originalAvatar = photoPreview ? photoPreview.innerHTML : '';

    if (photoInput && photoPreview) {

        photoInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                return;
            }

            // Validasi format
            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {

                alert('Format foto harus JPG, PNG, atau WEBP.');

                this.value = '';

                return;
            }

            // Validasi ukuran maksimal 3 MB
            if (file.size > 3 * 1024 * 1024) {

                alert('Ukuran foto maksimal 3 MB.');

                this.value = '';

                return;
            }

            // Hapus object URL preview sebelumnya
            if (previewObjectUrl) {
                URL.revokeObjectURL(previewObjectUrl);
            }

            // Buat preview foto baru
            previewObjectUrl = URL.createObjectURL(file);

            photoPreview.innerHTML = '';

            const image = document.createElement('img');

            image.src = previewObjectUrl;
            image.alt = 'Preview Foto Profil';
            image.className = 'h-full w-full object-cover';

            photoPreview.appendChild(image);

            // Tampilkan nama file
            selectedPhotoName.textContent = file.name;
            selectedPhotoName.classList.remove('hidden');

            // Tampilkan tombol
            savePhotoButton.classList.remove('hidden');
            savePhotoButton.classList.add('inline-flex');

            cancelPhotoButton.classList.remove('hidden');

        });

    }

    // ==========================================
    // BATALKAN PREVIEW FOTO
    // ==========================================

    if (cancelPhotoButton) {

        cancelPhotoButton.addEventListener('click', function () {

            photoInput.value = '';

            photoPreview.innerHTML = originalAvatar;

            selectedPhotoName.textContent = '';
            selectedPhotoName.classList.add('hidden');

            savePhotoButton.classList.add('hidden');
            savePhotoButton.classList.remove('inline-flex');

            cancelPhotoButton.classList.add('hidden');

            if (previewObjectUrl) {

                URL.revokeObjectURL(previewObjectUrl);

                previewObjectUrl = null;
            }

        });

    }

    // ==========================================
    // KONFIRMASI SIMPAN FOTO
    // ==========================================

    const photoForm = document.getElementById('photoForm');

    if (photoForm) {

        photoForm.addEventListener('submit', function (event) {

            if (!photoInput.files.length) {

                event.preventDefault();

                return;
            }

            savePhotoButton.disabled = true;

            savePhotoButton.innerHTML = `
                <svg class="h-4 w-4 animate-spin" fill="none"
                    stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"
                        stroke-opacity=".25"/>
                    <path d="M22 12a10 10 0 00-10-10"/>
                </svg>
                Menyimpan...
            `;

        });

    }

    // ==========================================
    // TOGGLE PASSWORD
    // ==========================================

    document.querySelectorAll('[data-toggle-pw]').forEach((btn) => {

        btn.addEventListener('click', () => {

            const input = document.getElementById(btn.dataset.togglePw);

            if (!input) return;

            input.type = input.type === 'password' ? 'text' : 'password';

            btn.classList.toggle(
                'text-[#6259CA]',
                input.type === 'text'
            );

        });

    });

});
</script>

@endsection
