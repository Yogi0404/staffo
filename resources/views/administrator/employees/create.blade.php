
@extends('layouts.administrator.app')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('administrator.employees.index') }}"
                   class="hover:text-indigo-600">
                    Employee Management
                </a>
                <span>/</span>
                <span class="text-slate-800">Add Employee</span>
            </div>

            <h1 class="text-2xl font-bold text-slate-800">
                Tambah Karyawan
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Lengkapi informasi karyawan baru perusahaan.
            </p>
        </div>

        <a href="{{ route('administrator.employees.index') }}"
           class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
            Kembali
        </a>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
            <div class="flex items-start gap-3">
                <div class="text-red-500">!</div>

                <div>
                    <h3 class="font-semibold text-red-700">
                        Terdapat kesalahan pada input.
                    </h3>

                    <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('administrator.employees.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">

        @csrf

        {{-- Informasi Pribadi --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="font-bold text-slate-800">
                    Informasi Pribadi
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Informasi dasar identitas karyawan.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

                {{-- Kode Karyawan Otomatis --}}
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Kode Karyawan
                    </label>

                    <div class="flex items-center gap-3 rounded-xl border border-indigo-100 bg-indigo-50 px-4 py-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600">
                            <svg class="h-5 w-5" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h7l5 5v11a2 2 0 01-2 2z"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-indigo-800">
                                Dibuat otomatis oleh sistem
                            </p>
                            <p class="mt-1 text-xs text-indigo-600">
                                Contoh format: EMP-2026-0001
                            </p>
                        </div>
                    </div>

                    <p class="mt-2 text-xs text-slate-400">
                        Kode karyawan akan diberikan setelah data berhasil disimpan.
                    </p>
                </div>

                {{-- Nama --}}
                <div>
                    <label for="full_name"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           id="full_name"
                           name="full_name"
                           value="{{ old('full_name') }}"
                           required
                           placeholder="Masukkan nama lengkap"
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>

                {{-- Email --}}
                <div>
                    <label for="email"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Email <span class="text-red-500">*</span>
                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           placeholder="nama@email.com"
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>

                {{-- Telepon --}}
                <div>
                    <label for="phone"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Nomor Telepon
                    </label>

                    <input type="text"
                           id="phone"
                           name="phone"
                           value="{{ old('phone') }}"
                           placeholder="08xxxxxxxxxx"
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>

                {{-- Gender --}}
                <div>
                    <label for="gender"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Jenis Kelamin
                    </label>

                    <select id="gender"
                            name="gender"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        <option value="">Pilih jenis kelamin</option>

                        <option value="male" @selected(old('gender') === 'male')>
                            Laki-laki
                        </option>

                        <option value="female" @selected(old('gender') === 'female')>
                            Perempuan
                        </option>
                    </select>
                </div>

                {{-- Birth Date --}}
                <div>
                    <label for="birth_date"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Tanggal Lahir
                    </label>

                    <input type="date"
                           id="birth_date"
                           name="birth_date"
                           value="{{ old('birth_date') }}"
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>

                {{-- Address --}}
                <div class="md:col-span-2">
                    <label for="address"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Alamat
                    </label>

                    <textarea id="address"
                              name="address"
                              rows="3"
                              placeholder="Masukkan alamat lengkap"
                              class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('address') }}</textarea>
                </div>

            </div>
        </div>

        {{-- Akun Login --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="font-bold text-slate-800">
                    Akun Login
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Hubungkan profil karyawan dengan akun yang sudah dibuat melalui User Management.
                </p>
            </div>

            <div class="p-6">

                <label for="user_id"
                       class="mb-2 block text-sm font-semibold text-slate-700">
                    Pilih Akun Employee
                </label>

                <select id="user_id"
                        name="user_id"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                    <option value="">
                        Tidak menghubungkan akun dahulu
                    </option>

                    @foreach ($availableUsers as $user)
                        <option value="{{ $user->id }}"
                            @selected(old('user_id') == $user->id)>
                            {{ $user->name }} — {{ $user->email }}
                            {{ $user->is_active ? '(Aktif)' : '(Nonaktif)' }}
                        </option>
                    @endforeach

                </select>

                <p class="mt-2 text-xs text-slate-500">
                    Hanya akun dengan role Employee yang belum terhubung ke profil karyawan lain yang ditampilkan.
                </p>

                @error('user_id')
                    <p class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror

                @if ($availableUsers->isEmpty())
                    <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4">
                        <p class="text-sm font-semibold text-amber-800">
                            Belum ada akun Employee tersedia.
                        </p>

                        <p class="mt-1 text-xs text-amber-700">
                            Buat akun dengan role Employee terlebih dahulu melalui User Management.
                        </p>

                        <a href="{{ route('administrator.users.index') }}"
                           class="mt-3 inline-flex items-center text-sm font-semibold text-amber-800 underline hover:text-amber-900">
                            Buka User Management
                        </a>
                    </div>
                @endif

            </div>
        </div>

        {{-- Informasi Pekerjaan --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="font-bold text-slate-800">
                    Informasi Pekerjaan
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Pengaturan posisi dan status kepegawaian.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

                {{-- Department --}}
                <div>
                    <label for="department_id"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Departemen <span class="text-red-500">*</span>
                    </label>

                    <select id="department_id"
                            name="department_id"
                            required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        <option value="">Pilih departemen</option>

                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}"
                                @selected(old('department_id') == $department->id)>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Position --}}
                <div>
                    <label for="position_id"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Posisi <span class="text-red-500">*</span>
                    </label>

                    <select id="position_id"
                            name="position_id"
                            required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        <option value="">Pilih posisi</option>

                        @foreach ($positions as $position)
                            <option value="{{ $position->id }}"
                                    data-department="{{ $position->department_id }}"
                                    @selected(old('position_id') == $position->id)>
                                {{ $position->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Supervisor --}}
                <div>
                    <label for="supervisor_id"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Atasan / Supervisor
                    </label>

                    <select id="supervisor_id"
                            name="supervisor_id"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        <option value="">Tidak ada atasan</option>

                        @foreach ($supervisors as $supervisor)
                            <option value="{{ $supervisor->id }}"
                                @selected(old('supervisor_id') == $supervisor->id)>
                                {{ $supervisor->full_name }}
                                ({{ $supervisor->employee_code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Hire Date --}}
                <div>
                    <label for="hire_date"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Tanggal Bergabung <span class="text-red-500">*</span>
                    </label>

                    <input type="date"
                           id="hire_date"
                           name="hire_date"
                           value="{{ old('hire_date', date('Y-m-d')) }}"
                           required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>

                {{-- Employment Type --}}
                <div>
                    <label for="employment_type"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Tipe Kepegawaian <span class="text-red-500">*</span>
                    </label>

                    <select id="employment_type"
                            name="employment_type"
                            required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        <option value="permanent"
                            @selected(old('employment_type', 'permanent') === 'permanent')>
                            Tetap
                        </option>

                        <option value="contract"
                            @selected(old('employment_type') === 'contract')>
                            Kontrak
                        </option>

                        <option value="internship"
                            @selected(old('employment_type') === 'internship')>
                            Magang
                        </option>
                    </select>
                </div>

                {{-- Employment Status --}}
                <div>
                    <label for="employment_status"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Status Karyawan <span class="text-red-500">*</span>
                    </label>

                    <select id="employment_status"
                            name="employment_status"
                            required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        <option value="active"
                            @selected(old('employment_status', 'active') === 'active')>
                            Aktif
                        </option>

                        <option value="inactive"
                            @selected(old('employment_status') === 'inactive')>
                            Tidak Aktif
                        </option>

                        <option value="resigned"
                            @selected(old('employment_status') === 'resigned')>
                            Resign
                        </option>

                        <option value="terminated"
                            @selected(old('employment_status') === 'terminated')>
                            Diberhentikan
                        </option>
                    </select>
                </div>

            </div>
        </div>

        {{-- Foto Karyawan --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="font-bold text-slate-800">
                    Foto Karyawan
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Unggah foto profil karyawan jika tersedia.
                </p>
            </div>

            <div class="flex flex-col gap-5 p-6 sm:flex-row sm:items-center">

                <div class="flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">

                    <img id="photoPreview"
                         src=""
                         alt="Preview foto"
                         class="hidden h-full w-full object-cover">

                    <svg id="photoPlaceholder"
                         class="h-10 w-10 text-slate-300"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="1.5"
                              d="M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="1.5"
                              d="M4 20a8 8 0 0116 0"/>
                    </svg>

                </div>

                <div class="flex-1">
                    <label for="photo"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Pilih Foto
                    </label>

                    <input type="file"
                           id="photo"
                           name="photo"
                           accept=".jpg,.jpeg,.png,.webp,image/*"
                           class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-indigo-600 hover:file:bg-indigo-100">

                    <p class="mt-2 text-xs text-slate-400">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </p>
                </div>

            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">

            <a href="{{ route('administrator.employees.index') }}"
               class="rounded-xl border border-slate-200 bg-white px-6 py-3 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                Batal
            </a>

            <button type="submit"
                    class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                Simpan Karyawan
            </button>

        </div>

    </form>

</div>

{{-- Script --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Department & Position Filter
    const departmentSelect = document.getElementById('department_id');
    const positionSelect = document.getElementById('position_id');

    const originalPositionOptions = Array.from(positionSelect.options).map(option => ({
        value: option.value,
        text: option.textContent,
        department: option.dataset.department || '',
    }));

    function filterPositions() {
        const selectedDepartment = departmentSelect.value;
        const previousPosition = positionSelect.value;

        positionSelect.innerHTML = '';

        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = selectedDepartment
            ? 'Pilih posisi'
            : 'Pilih departemen terlebih dahulu';

        positionSelect.appendChild(placeholder);

        originalPositionOptions.forEach(option => {
            if (
                option.value !== '' &&
                option.department === selectedDepartment
            ) {
                const newOption = document.createElement('option');

                newOption.value = option.value;
                newOption.textContent = option.text;

                if (option.value === previousPosition) {
                    newOption.selected = true;
                }

                positionSelect.appendChild(newOption);
            }
        });
    }

    departmentSelect.addEventListener('change', filterPositions);

    filterPositions();

    // Photo Preview
    const photoInput = document.getElementById('photo');
    const photoPreview = document.getElementById('photoPreview');
    const photoPlaceholder = document.getElementById('photoPlaceholder');

    photoInput.addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (!file) {
            photoPreview.src = '';
            photoPreview.classList.add('hidden');
            photoPlaceholder.classList.remove('hidden');
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Format foto harus JPG, PNG, atau WEBP.');
            photoInput.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            photoInput.value = '';
            return;
        }

        photoPreview.src = URL.createObjectURL(file);
        photoPreview.classList.remove('hidden');
        photoPlaceholder.classList.add('hidden');
    });

});
</script>

@endsection
