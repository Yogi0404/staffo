@extends('layouts.administrator.app')

@section('title', 'Office Location')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Office Location
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Kelola titik koordinat dan radius lokasi absensi kantor.
        </p>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="mb-1 font-semibold">Terjadi kesalahan:</p>
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

        {{-- Location Form --}}
        <div class="lg:col-span-2">
            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5">
                    <h2 class="font-semibold text-slate-800">
                        Office Configuration
                    </h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Atur lokasi utama perusahaan untuk validasi GPS karyawan.
                    </p>
                </div>

                <form action="{{ route('administrator.office-locations.update') }}"
                      method="POST"
                      class="space-y-5 p-6">

                    @csrf
                    @method('PUT')

                    {{-- Office Name --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Nama Lokasi Kantor
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $officeLocation->name ?? 'Kantor Pusat') }}"
                            required
                            placeholder="Contoh: Kantor Pusat"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        >
                    </div>

                    {{-- Latitude & Longitude --}}
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">
                                Latitude
                            </label>

                            <input
                                type="number"
                                step="any"
                                name="latitude"
                                id="latitude"
                                value="{{ old('latitude', $officeLocation->latitude ?? '') }}"
                                required
                                placeholder="-6.2000000"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">
                                Longitude
                            </label>

                            <input
                                type="number"
                                step="any"
                                name="longitude"
                                id="longitude"
                                value="{{ old('longitude', $officeLocation->longitude ?? '') }}"
                                required
                                placeholder="106.8166667"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                            >
                        </div>

                    </div>

                    {{-- GPS Button --}}
                    <div>
                        <button
                            type="button"
                            onclick="getOfficeLocation()"
                            id="gpsButton"
                            class="inline-flex items-center gap-2 rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-2.5 text-sm font-semibold text-indigo-600 transition hover:bg-indigo-100">

                            <svg class="h-4 w-4" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 2v2m0 16v2m10-10h-2M4 12H2m17.07-7.07-1.42 1.42M6.35 17.65l-1.42 1.42m12.14 0-1.42-1.42M6.35 6.35 4.93 4.93M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                            </svg>

                            Ambil Lokasi Saat Ini
                        </button>

                        <p id="gpsMessage" class="mt-2 text-xs text-slate-500">
                            Gunakan tombol ini saat berada di lokasi kantor.
                        </p>
                    </div>

                    {{-- Radius --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Radius Absensi (Meter)
                        </label>

                        <input
                            type="number"
                            name="radius_meters"
                            min="10"
                            max="1000"
                            value="{{ old('radius_meters', $officeLocation->radius_meters ?? 100) }}"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        >

                        <p class="mt-1 text-xs text-slate-400">
                            Karyawan hanya dapat melakukan absensi dalam radius yang ditentukan.
                        </p>
                    </div>

                    {{-- Active Status --}}
                    <div class="rounded-xl border border-slate-200 p-4">
                        <label class="flex cursor-pointer items-center gap-3">

                            <input
                                type="checkbox"
                                name="is_active"
                                value="1"
                                {{ old('is_active', $officeLocation->is_active ?? true) ? 'checked' : '' }}
                                class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                            >

                            <div>
                                <p class="text-sm font-semibold text-slate-700">
                                    Aktifkan Lokasi Kantor
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Lokasi ini digunakan untuk validasi GPS absensi.
                                </p>
                            </div>

                        </label>
                    </div>

                    {{-- Submit --}}
                    <div class="flex justify-end border-t border-slate-100 pt-5">

                        <button
                            type="submit"
                            class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">

                            Simpan Lokasi Kantor
                        </button>

                    </div>

                </form>
            </div>
        </div>


        {{-- Information Card --}}
        <div class="space-y-5">

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <svg class="h-6 w-6" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="1.8"
                              d="M12 21s8-4.5 8-11a8 8 0 10-16 0c0 6.5 8 11 8 11z"/>
                        <circle cx="12" cy="10" r="2.5"
                                stroke-width="1.8"/>
                    </svg>
                </div>

                <h3 class="font-semibold text-slate-800">
                    GPS Geofencing
                </h3>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Sistem akan membandingkan koordinat GPS karyawan dengan titik lokasi kantor.
                    Absensi hanya diperbolehkan jika jarak masih berada dalam radius yang ditentukan.
                </p>

            </div>


            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <h3 class="font-semibold text-slate-800">
                    Current Configuration
                </h3>

                <div class="mt-4 space-y-4">

                    <div>
                        <p class="text-xs text-slate-400">
                            Office Name
                        </p>
                        <p class="mt-1 text-sm font-semibold text-slate-700">
                            {{ $officeLocation->name ?? 'Belum diatur' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">
                            Coordinates
                        </p>
                        <p class="mt-1 break-all text-sm font-semibold text-slate-700">
                            @if($officeLocation)
                                {{ $officeLocation->latitude }},
                                {{ $officeLocation->longitude }}
                            @else
                                Belum diatur
                            @endif
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">
                            Attendance Radius
                        </p>
                        <p class="mt-1 text-sm font-semibold text-slate-700">
                            {{ $officeLocation->radius_meters ?? 100 }} Meter
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">
                            Status
                        </p>

                        @if($officeLocation && $officeLocation->is_active)
                            <span class="mt-1 inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-600">
                                Active
                            </span>
                        @else
                            <span class="mt-1 inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">
                                Inactive / Belum Diatur
                            </span>
                        @endif
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- GPS Script --}}
<script>
    function getOfficeLocation() {
        const button = document.getElementById('gpsButton');
        const message = document.getElementById('gpsMessage');

        if (!navigator.geolocation) {
            message.textContent = 'Browser tidak mendukung fitur GPS.';
            message.className = 'mt-2 text-xs text-red-600';
            return;
        }

        button.disabled = true;
        button.textContent = 'Mengambil lokasi...';

        message.textContent = 'Mohon tunggu, sedang mengambil koordinat GPS.';
        message.className = 'mt-2 text-xs text-indigo-600';

        navigator.geolocation.getCurrentPosition(
            function(position) {
                document.getElementById('latitude').value =
                    position.coords.latitude.toFixed(7);

                document.getElementById('longitude').value =
                    position.coords.longitude.toFixed(7);

                message.textContent =
                    'Lokasi berhasil diambil. Akurasi GPS: ±' +
                    Math.round(position.coords.accuracy) + ' meter.';

                message.className = 'mt-2 text-xs text-green-600';

                button.disabled = false;
                button.textContent = 'Ambil Lokasi Saat Ini';
            },
            function(error) {
                let errorMessage = 'Gagal mengambil lokasi GPS.';

                if (error.code === 1) {
                    errorMessage = 'Izin lokasi ditolak. Aktifkan izin GPS browser.';
                } else if (error.code === 2) {
                    errorMessage = 'Lokasi tidak tersedia. Periksa GPS perangkat.';
                } else if (error.code === 3) {
                    errorMessage = 'Waktu pengambilan lokasi habis. Coba lagi.';
                }

                message.textContent = errorMessage;
                message.className = 'mt-2 text-xs text-red-600';

                button.disabled = false;
                button.textContent = 'Ambil Lokasi Saat Ini';
            },
            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }
        );
    }
</script>

@endsection
