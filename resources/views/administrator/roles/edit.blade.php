
@extends('layouts.administrator.app')

@section('title', 'Edit Role')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Edit Role
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Perbarui informasi role dan deskripsi hak akses pengguna.
            </p>
        </div>

        <a href="{{ route('administrator.roles.index') }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-gray-600 hover:bg-gray-50 text-sm font-medium transition">

            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>

            Kembali
        </a>
    </div>


    {{-- Error Validation --}}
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
                Informasi Role
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Lengkapi informasi role yang ingin diperbarui.
            </p>
        </div>


        <form action="{{ route('administrator.roles.update', $role->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="p-6 space-y-6">

                {{-- Nama Role --}}
                <div>
                    <label for="name"
                        class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Role <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $role->name) }}"
                        required
                        maxlength="100"
                        placeholder="Masukkan nama role"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >

                    @error('name')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>


                {{-- Slug --}}
                <div>
                    <label for="slug"
                        class="block text-sm font-medium text-gray-700 mb-2">
                        Slug Role
                    </label>

                    <input
                        type="text"
                        id="slug"
                        value="{{ $role->slug }}"
                        readonly
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-500 cursor-not-allowed"
                    >

                    <p class="text-xs text-gray-400 mt-2">
                        Slug tidak dapat diubah karena digunakan untuk identifikasi role dan pengaturan akses sistem.
                    </p>
                </div>


                {{-- Deskripsi --}}
                <div>
                    <label for="description"
                        class="block text-sm font-medium text-gray-700 mb-2">
                        Deskripsi Role
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        rows="4"
                        maxlength="255"
                        placeholder="Jelaskan tanggung jawab dan fungsi role ini..."
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >{{ old('description', $role->description) }}</textarea>

                    @error('description')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>


                {{-- Informasi Tambahan --}}
                <div class="rounded-xl bg-blue-50 border border-blue-100 p-4">
                    <div class="flex gap-3">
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
                                Informasi
                            </p>
                            <p class="text-xs text-blue-700 mt-1 leading-relaxed">
                                Perubahan nama dan deskripsi tidak mengubah hak akses pengguna.
                                Pengaturan hak akses akan dikembangkan pada tahap pengelolaan
                                permission sistem.
                            </p>
                        </div>
                    </div>
                </div>

            </div>


            {{-- Footer --}}
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 px-6 py-5 border-t border-gray-100 bg-gray-50">

                <a href="{{ route('administrator.roles.index') }}"
                    class="px-5 py-2.5 rounded-xl border border-gray-200 bg-white text-gray-600 hover:bg-gray-100 text-sm font-medium text-center transition">
                    Batal
                </a>

                <button
                    type="submit"
                    class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium transition">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
