
@extends('layouts.administrator.app')

@section('title', 'Buat Notifikasi')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Buat Notifikasi
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Buat pengumuman atau informasi untuk pengguna NEXHRIS.
            </p>
        </div>

        <a href="{{ route('administrator.notifications.index') }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-gray-600 hover:bg-gray-50 text-sm font-medium transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali
        </a>
    </div>


    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
            <p class="font-semibold text-red-700 text-sm mb-2">
                Terdapat kesalahan pada formulir:
            </p>

            <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- Form --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">
                Informasi Notifikasi
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Isi informasi notifikasi dan tentukan target penerimanya.
            </p>
        </div>


        <form
            action="{{ route('administrator.notifications.store') }}"
            method="POST">

            @csrf

            <div class="p-6 space-y-6">

                {{-- Judul --}}
                <div>
                    <label for="title"
                        class="block text-sm font-medium text-gray-700 mb-2">
                        Judul Notifikasi
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        name="title"
                        id="title"
                        value="{{ old('title') }}"
                        maxlength="150"
                        required
                        placeholder="Contoh: Pengumuman Libur Nasional"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">

                    @error('title')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>


                {{-- Isi Notifikasi --}}
                <div>
                    <label for="message"
                        class="block text-sm font-medium text-gray-700 mb-2">
                        Isi Notifikasi
                        <span class="text-red-500">*</span>
                    </label>

                    <textarea
                        name="message"
                        id="message"
                        rows="5"
                        maxlength="10000"
                        required
                        placeholder="Tuliskan informasi atau pengumuman yang ingin disampaikan..."
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('message') }}</textarea>

                    @error('message')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>


                {{-- Jenis Notifikasi --}}
                <div>
                    <label for="type"
                        class="block text-sm font-medium text-gray-700 mb-2">
                        Jenis Notifikasi
                        <span class="text-red-500">*</span>
                    </label>

                    <select
                        name="type"
                        id="type"
                        required
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">

                        <option value="">Pilih jenis notifikasi</option>

                        <option value="info" @selected(old('type', 'info') === 'info')>
                            Informasi
                        </option>

                        <option value="success" @selected(old('type') === 'success')>
                            Berhasil
                        </option>

                        <option value="warning" @selected(old('type') === 'warning')>
                            Peringatan
                        </option>

                        <option value="danger" @selected(old('type') === 'danger')>
                            Penting
                        </option>

                    </select>

                    @error('type')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>


                {{-- Target Penerima --}}
                <div class="border-t border-gray-100 pt-6 space-y-5">

                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Target Penerima
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Tentukan pengguna yang akan menerima notifikasi.
                        </p>
                    </div>


                    <div>
                        <label for="target_type"
                            class="block text-sm font-medium text-gray-700 mb-2">
                            Kirim Kepada
                            <span class="text-red-500">*</span>
                        </label>

                        <select
                            name="target_type"
                            id="target_type"
                            required
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">

                            <option value="all" @selected(old('target_type', 'all') === 'all')>
                                Seluruh Pengguna
                            </option>

                            <option value="role" @selected(old('target_type') === 'role')>
                                Role Tertentu
                            </option>

                            <option value="user" @selected(old('target_type') === 'user')>
                                Pengguna Tertentu
                            </option>

                        </select>

                        @error('target_type')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>


                    {{-- Pilih Role --}}
                    <div id="role_container" class="hidden">

                        <label for="target_role_id"
                            class="block text-sm font-medium text-gray-700 mb-2">
                            Pilih Role
                            <span class="text-red-500">*</span>
                        </label>

                        <select
                            name="target_role_id"
                            id="target_role_id"
                            disabled
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">

                            <option value="">Pilih role penerima</option>

                            @foreach($roles as $role)
                                <option
                                    value="{{ $role->id }}"
                                    @selected((string) old('target_role_id') === (string) $role->id)>
                                    {{ $role->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('target_role_id')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror

                    </div>


                    {{-- Pilih Pengguna --}}
                    <div id="user_container" class="hidden">

                        <label for="target_user_id"
                            class="block text-sm font-medium text-gray-700 mb-2">
                            Pilih Pengguna
                            <span class="text-red-500">*</span>
                        </label>

                        <select
                            name="target_user_id"
                            id="target_user_id"
                            disabled
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">

                            <option value="">Pilih pengguna penerima</option>

                            @foreach($users as $user)
                                <option
                                    value="{{ $user->id }}"
                                    @selected((string) old('target_user_id') === (string) $user->id)>
                                    {{ $user->name }} — {{ $user->role?->name ?? 'Tanpa Role' }}
                                </option>
                            @endforeach

                        </select>

                        @error('target_user_id')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror

                    </div>


                    {{-- Informasi Target --}}
                    <div class="rounded-xl bg-blue-50 border border-blue-100 p-4">
                        <div class="flex items-start gap-3">

                            <svg class="w-5 h-5 text-blue-600 flex-shrink-0"
                                fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>

                            <div>
                                <p class="text-sm font-semibold text-blue-800">
                                    Informasi Penerima
                                </p>

                                <p id="target_description"
                                    class="text-xs text-blue-700 mt-1 leading-relaxed">
                                    Notifikasi akan ditujukan kepada seluruh pengguna yang aktif dalam sistem.
                                </p>
                            </div>

                        </div>
                    </div>

                </div>


                {{-- Masa Berlaku --}}
                <div class="border-t border-gray-100 pt-6">

                    <label for="expires_at"
                        class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Kedaluwarsa
                    </label>

                    <input
                        type="datetime-local"
                        name="expires_at"
                        id="expires_at"
                        value="{{ old('expires_at') }}"
                        min="{{ now()->format('Y-m-d\TH:i') }}"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">

                    <p class="text-xs text-gray-400 mt-2">
                        Kosongkan jika notifikasi tidak memiliki batas waktu.
                    </p>

                    @error('expires_at')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror

                </div>

            </div>


            {{-- Footer --}}
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 px-6 py-5 border-t border-gray-100 bg-gray-50">

                <a href="{{ route('administrator.notifications.index') }}"
                    class="px-5 py-2.5 rounded-xl border border-gray-200 bg-white text-gray-600 hover:bg-gray-100 text-sm font-medium text-center transition">
                    Batal
                </a>

                <button
                    type="submit"
                    class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition">
                    Simpan Notifikasi
                </button>

            </div>

        </form>

    </div>

</div>


{{-- Target Selection Script --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const targetType = document.getElementById('target_type');

    const roleContainer = document.getElementById('role_container');
    const userContainer = document.getElementById('user_container');

    const roleSelect = document.getElementById('target_role_id');
    const userSelect = document.getElementById('target_user_id');

    const description = document.getElementById('target_description');

    function updateTargetFields() {

        const selected = targetType.value;

        roleContainer.classList.toggle('hidden', selected !== 'role');
        userContainer.classList.toggle('hidden', selected !== 'user');

        roleSelect.disabled = selected !== 'role';
        userSelect.disabled = selected !== 'user';

        roleSelect.required = selected === 'role';
        userSelect.required = selected === 'user';

        if (selected === 'all') {
            description.textContent =
                'Notifikasi akan ditujukan kepada seluruh pengguna yang aktif dalam sistem.';
        } else if (selected === 'role') {
            description.textContent =
                'Notifikasi hanya ditujukan kepada pengguna yang memiliki role yang dipilih.';
        } else {
            description.textContent =
                'Notifikasi hanya ditujukan kepada satu pengguna yang dipilih.';
        }
    }

    targetType.addEventListener('change', updateTargetFields);

    updateTargetFields();

});
</script>

@endsection
