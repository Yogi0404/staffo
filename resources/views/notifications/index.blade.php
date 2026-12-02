@extends(
    in_array(auth()->user()->role?->slug, ['administrator', 'director'])
        ? 'layouts.administrator.app'
        : (in_array(auth()->user()->role?->slug, ['hr', 'manager'])
            ? 'layouts.hr.app'
            : 'layouts.employee.app')
)

@section('title', 'Notifikasi')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Notifikasi
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Lihat informasi, pengumuman, dan pemberitahuan dari perusahaan.
        </p>
    </div>


    {{-- Success Notification --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif


    {{-- Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <p class="text-sm text-gray-500">
                Total Notifikasi
            </p>

            <h2 class="text-3xl font-bold text-gray-800 mt-2">
                {{ $notifications->total() }}
            </h2>

            <p class="text-xs text-gray-400 mt-1">
                Notifikasi yang ditujukan kepada akun Anda
            </p>
        </div>


        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <p class="text-sm text-gray-500">
                Belum Dibaca
            </p>

            <h2 class="text-3xl font-bold text-indigo-600 mt-2">
                {{ $unreadCount }}
            </h2>

            <p class="text-xs text-gray-400 mt-1">
                Notifikasi yang belum Anda baca
            </p>
        </div>

    </div>


    {{-- Notification List --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">
                Daftar Pemberitahuan
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Berikut adalah notifikasi yang diterima oleh akun Anda.
            </p>
        </div>


        <div class="divide-y divide-gray-100">

            @forelse($notifications as $notification)

                @php
                    $isRead = $notification->reads->isNotEmpty();

                    $typeLabels = [
                        'info' => 'Informasi',
                        'success' => 'Berhasil',
                        'warning' => 'Peringatan',
                        'danger' => 'Penting',
                    ];

                    $typeClasses = [
                        'info' => 'bg-blue-50 text-blue-700',
                        'success' => 'bg-green-50 text-green-700',
                        'warning' => 'bg-amber-50 text-amber-700',
                        'danger' => 'bg-red-50 text-red-700',
                    ];

                    $typeIcons = [
                        'info' => 'info',
                        'success' => 'check-circle',
                        'warning' => 'alert-triangle',
                        'danger' => 'alert-circle',
                    ];
                @endphp


                <div class="p-5 hover:bg-gray-50 transition">

                    <div class="flex flex-col sm:flex-row sm:items-start gap-4">

                        {{-- Icon --}}
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0 {{ $typeClasses[$notification->type] ?? 'bg-gray-100 text-gray-600' }}">

                            @if($notification->type === 'success')
                                <svg class="w-5 h-5" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M5 13l4 4L19 7"/>
                                </svg>

                            @elseif($notification->type === 'warning')
                                <svg class="w-5 h-5" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>

                            @elseif($notification->type === 'danger')
                                <svg class="w-5 h-5" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 9v4m0 4h.01m-7.938 4h15.876a2 2 0 001.732-3L13.732 4a2 2 0 00-3.464 0L3.062 18A2 2 0 004.794 21z"/>
                                </svg>

                            @else
                                <svg class="w-5 h-5" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            @endif

                        </div>


                        {{-- Content --}}
                        <div class="flex-1 min-w-0">

                            <div class="flex flex-wrap items-center gap-2">

                                <h3 class="font-semibold text-gray-800">
                                    {{ $notification->title }}
                                </h3>

                                @if(!$isRead)
                                    <span class="w-2 h-2 rounded-full bg-indigo-600"
                                        title="Belum dibaca"></span>
                                @endif

                                <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $typeClasses[$notification->type] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ $typeLabels[$notification->type] ?? $notification->type }}
                                </span>

                            </div>


                            <p class="text-sm text-gray-600 mt-2 whitespace-pre-line leading-relaxed">{{ $notification->message }}</p>


                            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 mt-3 text-xs text-gray-400">

                                <span>
                                    {{ $notification->created_at->format('d M Y, H:i') }}
                                </span>

                                @if($notification->creator)
                                    <span>
                                        Oleh: {{ $notification->creator->name }}
                                    </span>
                                @endif

                                @if($notification->expires_at)
                                    <span>
                                        Berlaku sampai:
                                        {{ $notification->expires_at->format('d M Y, H:i') }}
                                    </span>
                                @endif

                            </div>

                        </div>


                        {{-- Action --}}
                        <div class="flex-shrink-0">

                            @if(!$isRead)

                                <form
                                    action="{{ route('notifications.read', $notification->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="px-4 py-2 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 text-xs font-semibold transition">

                                        Tandai Dibaca

                                    </button>

                                </form>

                            @else

                                <span class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-green-50 text-green-700 text-xs font-medium">

                                    <svg class="w-4 h-4" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M5 13l4 4L19 7"/>
                                    </svg>

                                    Sudah Dibaca

                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            @empty

                <div class="px-6 py-16 text-center">

                    <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4">

                        <svg class="w-8 h-8 text-gray-400"
                            fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>

                    </div>

                    <h3 class="font-semibold text-gray-700">
                        Belum Ada Notifikasi
                    </h3>

                    <p class="text-sm text-gray-400 mt-2">
                        Saat ini belum ada pemberitahuan untuk akun Anda.
                    </p>

                </div>

            @endforelse

        </div>


        {{-- Pagination --}}
        @if($notifications->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $notifications->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
