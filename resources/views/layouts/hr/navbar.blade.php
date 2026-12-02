
@php
    $currentUser = auth()->user();

    $notificationQuery = \App\Models\SystemNotification::query()
        ->where(function ($query) use ($currentUser) {
            $query->where('target_type', 'all')
                ->orWhere(function ($roleQuery) use ($currentUser) {
                    $roleQuery->where('target_type', 'role')
                        ->where('target_role_id', $currentUser->role_id);
                })
                ->orWhere(function ($userQuery) use ($currentUser) {
                    $userQuery->where('target_type', 'user')
                        ->where('target_user_id', $currentUser->id);
                });
        })
        ->where(function ($query) {
            $query->whereNull('expires_at')
                ->orWhere('expires_at', '>', now());
        });

    $unreadNotificationCount = (clone $notificationQuery)
        ->whereDoesntHave('reads', function ($query) use ($currentUser) {
            $query->where('user_id', $currentUser->id);
        })
        ->count();

    $latestNotifications = (clone $notificationQuery)
        ->with(['reads' => function ($query) use ($currentUser) {
            $query->where('user_id', $currentUser->id);
        }])
        ->latest()
        ->take(5)
        ->get();

    $notificationStyles = [
        'info' => [
            'bg' => 'bg-[#6259CA]/10',
            'text' => 'text-[#6259CA]',
            'icon' => '<circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/>'
        ],
        'success' => [
            'bg' => 'bg-[#22C03C]/10',
            'text' => 'text-[#1E9E32]',
            'icon' => '<circle cx="12" cy="12" r="9"/><path d="M8.5 12.5l2.5 2.5 4.5-5"/>'
        ],
        'warning' => [
            'bg' => 'bg-[#F59E0B]/10',
            'text' => 'text-[#B7791F]',
            'icon' => '<path d="M12 9v4m0 4h.01M10.3 3.86l-8.1 14A2 2 0 004 21h16a2 2 0 001.8-3.14l-8.1-14a2 2 0 00-3.4 0z"/>'
        ],
        'danger' => [
            'bg' => 'bg-[#F16D75]/10',
            'text' => 'text-[#E04855]',
            'icon' => '<circle cx="12" cy="12" r="9"/><path d="M12 8v4m0 4h.01"/>'
        ],
    ];

    $defaultNotificationStyle = [
        'bg' => 'bg-[#7B80A0]/15',
        'text' => 'text-[#5B6082]',
        'icon' => '<circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/>'
    ];
@endphp

<style>
    .credit-marquee {
        position:relative;
        display:flex;
        flex:1;
        min-width:0;
        align-items:center;
        justify-content:center;
    }

    .credit-content {
        display:flex;
        align-items:center;
        justify-content:center;
        gap:10px;
        white-space:nowrap;
        animation:credit-fade 5s ease-in-out infinite;
    }

    .credit-label {
        font-size:10px;
        font-weight:700;
        letter-spacing:.16em;
        color:#9AA0BC;
        text-transform:uppercase;
    }

    .credit-name {
        font-size:12px;
        font-weight:700;
        letter-spacing:.02em;
        color:#11152B;
    }

    .credit-name span {
        color:#6259CA;
        padding:0 2px;
    }

    @keyframes credit-fade {
        0%,100% { opacity:.7 }
        50% { opacity:1 }
    }

    @media(prefers-reduced-motion:reduce) {
        .credit-content { animation:none }
    }
</style>

<header class="sticky top-0 z-30 flex h-20 items-center justify-between gap-6 bg-white px-5 shadow-[0_2px_12px_rgba(17,21,43,0.04)] lg:px-8">

    {{-- Page Title --}}
    <div class="min-w-0">
        <p class="flex items-center gap-1.5 text-xs text-[#9AA0BC]">
            <span>Workspace</span>

            <svg class="h-3 w-3"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2.2"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 viewBox="0 0 24 24">
                <path d="M9 5l7 7-7 7"/>
            </svg>

            <span class="font-medium text-[#6259CA]">
                Human Resources
            </span>
        </p>

        <h2 class="mt-1 truncate text-lg font-bold text-[#11152B]">
            @yield('page-title', 'Dashboard')
        </h2>
    </div>

    {{-- Developer Credit --}}
    <div class="credit-marquee mx-auto hidden w-full max-w-md md:flex"
         role="group"
         aria-label="Developed by Yogi, Dhasya and Furqan"
         title="STAFFO Development Team">

        <div class="credit-content">
            <span class="credit-label">Developed by</span>

            <span class="credit-name">
                Yogi <span>·</span> Dhasya <span>·</span> Furqan
            </span>
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex items-center gap-3 sm:gap-4">

        {{-- Notification --}}
        <div class="relative" id="notificationDropdown">

            <button type="button"
                    id="notificationButton"
                    aria-expanded="false"
                    aria-controls="notificationMenu"
                    aria-label="Notifikasi"
                    class="relative flex h-10 w-10 items-center justify-center rounded-xl bg-[#F2F4F9] text-[#7B80A0] transition hover:bg-[#6259CA] hover:text-white">

                <svg class="h-[22px] w-[22px]"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     viewBox="0 0 24 24">
                    <path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1"/>
                </svg>

                @if($unreadNotificationCount > 0)
                    <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full border-2 border-white bg-[#F16D75] px-1 text-[9px] font-bold text-white">
                        {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                    </span>
                @endif
            </button>

            {{-- Dropdown --}}
            <div id="notificationMenu"
                 class="absolute right-0 top-14 hidden w-80 overflow-hidden rounded-2xl bg-white shadow-[0_20px_50px_rgba(17,21,43,0.16)] ring-1 ring-[#EEF0F7] sm:w-96">

                <div class="flex items-center justify-between px-5 py-4">
                    <div>
                        <h3 class="text-sm font-bold text-[#11152B]">
                            Notifikasi
                        </h3>

                        <p class="mt-1 text-xs text-[#7B80A0]">
                            <span class="font-semibold text-[#6259CA]">
                                {{ $unreadNotificationCount }}
                            </span>
                            belum dibaca
                        </p>
                    </div>

                    <span class="rounded-full bg-[#6259CA]/10 px-2.5 py-1 text-xs font-semibold text-[#6259CA]">
                        {{ $latestNotifications->count() }} terbaru
                    </span>
                </div>

                <div class="max-h-96 overflow-y-auto border-t border-[#F2F4F9]">

                    @forelse($latestNotifications as $notification)

                        @php
                            $isRead = $notification->reads->isNotEmpty();
                            $ns = $notificationStyles[$notification->type] ?? $defaultNotificationStyle;
                        @endphp

                        <a href="{{ route('notifications.index') }}"
                           class="flex items-start gap-3 border-b border-[#F2F4F9] px-5 py-4 transition hover:bg-[#F2F4F9]/60 {{ $isRead ? '' : 'bg-[#6259CA]/[0.03]' }}">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $ns['bg'] }} {{ $ns['text'] }}">
                                <svg class="h-5 w-5"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     viewBox="0 0 24 24">
                                    {!! $ns['icon'] !!}
                                </svg>
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <p class="truncate text-xs font-semibold text-[#11152B]">
                                        {{ $notification->title }}
                                    </p>

                                    @if(!$isRead)
                                        <span class="h-2 w-2 shrink-0 rounded-full bg-[#6259CA]"></span>
                                    @endif
                                </div>

                                <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-[#7B80A0]">
                                    {{ $notification->message }}
                                </p>

                                <p class="mt-2 text-[10px] text-[#9AA0BC]">
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </a>

                    @empty

                        <div class="px-5 py-10 text-center">
                            <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#6259CA]/10 text-[#6259CA]">
                                <svg class="h-7 w-7"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.7"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     viewBox="0 0 24 24">
                                    <path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                            </div>

                            <p class="text-sm font-semibold text-[#11152B]">
                                Belum Ada Notifikasi
                            </p>

                            <p class="mt-1 text-xs text-[#7B80A0]">
                                Belum ada pemberitahuan untuk akun Anda.
                            </p>
                        </div>

                    @endforelse

                </div>

                <div class="p-3">
                    <a href="{{ route('notifications.index') }}"
                       class="block rounded-xl bg-[#6259CA]/10 px-4 py-2.5 text-center text-xs font-semibold text-[#6259CA] transition hover:bg-[#6259CA] hover:text-white">
                        Lihat Semua Notifikasi
                    </a>
                </div>
            </div>
        </div>

        {{-- Logout --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-[#F16D75]/10 px-3.5 py-2.5 text-xs font-semibold text-[#E04855] transition hover:bg-[#F16D75] hover:text-white">

                <svg class="h-4 w-4"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     viewBox="0 0 24 24">
                    <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/>
                </svg>

                <span class="hidden sm:inline">Logout</span>
            </button>
        </form>

    </div>
</header>

{{-- Notification Dropdown Script --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const dropdown = document.getElementById('notificationDropdown');
    const button = document.getElementById('notificationButton');
    const menu = document.getElementById('notificationMenu');

    if (!dropdown || !button || !menu) return;

    button.addEventListener('click', function (e) {
        e.stopPropagation();

        const hidden = menu.classList.contains('hidden');

        menu.classList.toggle('hidden');
        button.setAttribute('aria-expanded', String(hidden));
    });

    document.addEventListener('click', function (e) {
        if (!dropdown.contains(e.target)) {
            menu.classList.add('hidden');
            button.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            menu.classList.add('hidden');
            button.setAttribute('aria-expanded', 'false');
        }
    });
});
</script>
