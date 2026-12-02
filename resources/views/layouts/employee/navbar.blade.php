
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
        ->with([
            'reads' => function ($query) use ($currentUser) {
                $query->where('user_id', $currentUser->id);
            }
        ])
        ->latest()
        ->take(5)
        ->get();

    $employee = $currentUser->employee;
@endphp

<header class="sticky top-0 z-30 flex h-[76px] items-center justify-between border-b border-slate-200/80 bg-white/95 px-5 backdrop-blur-xl lg:px-8">

    {{-- Page Information --}}
    <div class="min-w-0">
        <p class="text-[11px] font-medium tracking-wide text-slate-400">
            Portal Karyawan / Beranda
        </p>

        <h2 class="mt-1 truncate text-lg font-bold tracking-tight text-slate-800">
            @yield('page-title', 'Dashboard')
        </h2>
    </div>

    <div class="ml-4 flex shrink-0 items-center gap-3 sm:gap-4">

        {{-- Smart Search --}}
        <div class="relative hidden w-64 lg:block" id="topbarSearch">

            <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 transition-all duration-200 focus-within:border-[#6259CA] focus-within:bg-white focus-within:ring-4 focus-within:ring-[#6259CA]/10">

                <svg class="h-4 w-4 shrink-0 text-slate-400"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7" stroke-width="1.8"/>
                    <path d="m16 16 4 4" stroke-width="1.8" stroke-linecap="round"/>
                </svg>

                <input
                    type="search"
                    id="navbarSearchInput"
                    autocomplete="off"
                    placeholder="Cari informasi..."
                    class="w-full border-none bg-transparent text-xs text-slate-700 outline-none placeholder:text-slate-400 focus:ring-0"
                >

                <kbd class="rounded-md border border-slate-200 bg-white px-1.5 py-0.5 text-[9px] font-medium text-slate-400">
                    /
                </kbd>
            </div>

            {{-- Search Results --}}
            <div
                id="navbarSearchResults"
                class="absolute right-0 top-14 z-50 hidden w-80 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl"
            >

                <div class="border-b border-slate-100 px-4 py-3">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        Hasil Pencarian
                    </p>
                </div>

                <div
                    id="navbarSearchList"
                    class="max-h-72 overflow-y-auto p-2"
                ></div>

                <div class="border-t border-slate-100 px-4 py-2.5">
                    <p class="text-[10px] text-slate-400">
                        Cari informasi pada halaman ini
                    </p>
                </div>

            </div>
        </div>


        {{-- Notification Dropdown --}}
        <div class="relative" id="notificationDropdown">

            <button
                type="button"
                id="notificationButton"
                aria-expanded="false"
                aria-controls="notificationMenu"
                aria-label="Buka notifikasi"
                class="relative flex h-10 w-10 items-center justify-center rounded-xl text-slate-500 transition duration-200 hover:bg-indigo-50 hover:text-[#6259CA]"
            >

                <svg class="h-5 w-5" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.7"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1"
                    />

                </svg>

                @if($unreadNotificationCount > 0)

                    <span class="absolute right-0.5 top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full border-2 border-white bg-red-500 px-1 text-[9px] font-bold text-white">
                        {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                    </span>

                @endif

            </button>


            {{-- Notification Menu --}}
            <div
                id="notificationMenu"
                class="absolute right-0 top-14 hidden w-80 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl sm:w-96"
            >

                {{-- Header --}}
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">

                    <div>
                        <h3 class="text-sm font-bold text-slate-800">
                            Notifikasi
                        </h3>

                        <p class="mt-1 text-xs text-slate-400">
                            {{ $unreadNotificationCount }} belum dibaca
                        </p>
                    </div>

                    <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-600">
                        {{ $latestNotifications->count() }} terbaru
                    </span>

                </div>


                {{-- Notification List --}}
                <div class="max-h-96 overflow-y-auto">

                    @forelse($latestNotifications as $notification)

                        @php
                            $isRead = $notification->reads->isNotEmpty();

                            $notificationColors = [
                                'info' => 'bg-blue-50 text-blue-600',
                                'success' => 'bg-green-50 text-green-600',
                                'warning' => 'bg-amber-50 text-amber-600',
                                'danger' => 'bg-red-50 text-red-600',
                            ];

                            $notificationColor = $notificationColors[$notification->type]
                                ?? 'bg-slate-100 text-slate-600';
                        @endphp

                        <a
                            href="{{ route('notifications.index') }}"
                            class="flex items-start gap-3 border-b border-slate-50 px-5 py-4 transition hover:bg-slate-50"
                        >

                            {{-- Icon --}}
                            <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl {{ $notificationColor }}">

                                @if($notification->type === 'success')

                                    <svg class="h-4 w-4" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M5 13l4 4L19 7"/>
                                    </svg>

                                @elseif($notification->type === 'warning')

                                    <svg class="h-4 w-4" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856"/>
                                    </svg>

                                @elseif($notification->type === 'danger')

                                    <svg class="h-4 w-4" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 9v4m0 4h.01"/>
                                    </svg>

                                @else

                                    <svg class="h-4 w-4" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01"/>
                                    </svg>

                                @endif

                            </div>


                            {{-- Content --}}
                            <div class="min-w-0 flex-1">

                                <div class="flex items-center gap-2">

                                    <p class="truncate text-xs font-semibold text-slate-800">
                                        {{ $notification->title }}
                                    </p>

                                    @if(!$isRead)
                                        <span class="h-2 w-2 flex-shrink-0 rounded-full bg-indigo-600"></span>
                                    @endif

                                </div>

                                <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-slate-500">
                                    {{ $notification->message }}
                                </p>

                                <p class="mt-2 text-[10px] text-slate-400">
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>

                            </div>

                        </a>

                    @empty

                        <div class="px-5 py-10 text-center">

                            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-slate-100">

                                <svg class="h-6 w-6 text-slate-400"
                                    fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>

                            </div>

                            <p class="text-sm font-semibold text-slate-700">
                                Belum Ada Notifikasi
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                Belum ada pemberitahuan untuk akun Anda.
                            </p>

                        </div>

                    @endforelse

                </div>


                {{-- Footer --}}
                <div class="border-t border-slate-100 p-3">

                    <a
                        href="{{ route('notifications.index') }}"
                        class="block rounded-lg bg-indigo-50 px-4 py-2.5 text-center text-xs font-semibold text-indigo-600 transition hover:bg-indigo-100"
                    >
                        Lihat Semua Notifikasi
                    </a>

                </div>

            </div>

        </div>


        {{-- Logout --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button
                type="submit"
                class="flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2.5 text-xs font-semibold text-slate-500 transition duration-200 hover:border-red-100 hover:bg-red-50 hover:text-red-600"
                title="Logout"
            >

                <svg class="h-4 w-4" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4m-4-4l5-5m0 0l-5-5m5 5H3"/>
                </svg>

                <span class="hidden sm:inline">Logout</span>

            </button>
        </form>

    </div>

</header>


{{-- Navbar Scripts --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // NOTIFICATION DROPDOWN
    // ==========================================

    const dropdown = document.getElementById('notificationDropdown');
    const button = document.getElementById('notificationButton');
    const menu = document.getElementById('notificationMenu');

    if (dropdown && button && menu) {

        button.addEventListener('click', function (event) {

            event.stopPropagation();

            const isHidden = menu.classList.contains('hidden');

            menu.classList.toggle('hidden');

            button.setAttribute('aria-expanded', String(isHidden));

        });

        document.addEventListener('click', function (event) {

            if (!dropdown.contains(event.target)) {

                menu.classList.add('hidden');

                button.setAttribute('aria-expanded', 'false');

            }

        });

        document.addEventListener('keydown', function (event) {

            if (event.key === 'Escape') {

                menu.classList.add('hidden');

                button.setAttribute('aria-expanded', 'false');

            }

        });

    }


    // ==========================================
    // SMART SEARCH
    // ==========================================

    const searchInput = document.getElementById('navbarSearchInput');
    const searchResults = document.getElementById('navbarSearchResults');
    const searchList = document.getElementById('navbarSearchList');
    const searchContainer = document.getElementById('topbarSearch');

    if (!searchInput || !searchResults || !searchList || !searchContainer) {
        return;
    }

    // Shortcut "/" untuk membuka pencarian
    document.addEventListener('keydown', function (event) {

        if (
            event.key === '/' &&
            !['INPUT', 'TEXTAREA'].includes(document.activeElement.tagName) &&
            !document.activeElement.isContentEditable
        ) {
            event.preventDefault();
            searchInput.focus();
        }

        if (event.key === 'Escape') {
            searchResults.classList.add('hidden');
            searchInput.blur();
        }

    });


    // Mengambil elemen yang dapat dicari pada halaman
    function getSearchableElements() {

        const main = document.querySelector('main') || document.body;

        return [
            ...main.querySelectorAll(
                'tr, [data-searchable], article, a[href]'
            )
        ].filter(element => {

            return (
                element.innerText.trim().length > 0 &&
                !element.closest('header') &&
                element.offsetParent !== null
            );

        });

    }


    // Menjalankan pencarian
    function performSearch(keyword) {

        searchList.innerHTML = '';

        if (!keyword.trim()) {
            searchResults.classList.add('hidden');
            return;
        }

        const elements = getSearchableElements();

        const results = elements
            .filter(element => {

                return element.innerText
                    .toLowerCase()
                    .includes(keyword.toLowerCase());

            })
            .slice(0, 8);


        // Tidak ada hasil
        if (results.length === 0) {

            const emptyState = document.createElement('div');

            emptyState.className = 'px-4 py-8 text-center';

            emptyState.innerHTML = `
                <div class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100">
                    <svg class="h-5 w-5 text-slate-400"
                        fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" stroke-width="1.8"/>
                        <path d="m16 16 4 4" stroke-width="1.8"
                            stroke-linecap="round"/>
                    </svg>
                </div>

                <p class="text-sm font-semibold text-slate-700">
                    Tidak ditemukan
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Coba gunakan kata kunci lain.
                </p>
            `;

            searchList.appendChild(emptyState);

        } else {

            results.forEach(element => {

                const item = document.createElement('button');

                item.type = 'button';

                item.className =
                    'flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left transition hover:bg-indigo-50';


                // Search Icon
                const icon = document.createElement('span');

                icon.className =
                    'flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-[#6259CA]';

                icon.innerHTML = `
                    <svg class="h-4 w-4" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" stroke-width="1.8"/>
                        <path d="m16 16 4 4" stroke-width="1.8"
                            stroke-linecap="round"/>
                    </svg>
                `;


                // Search Content
                const content = document.createElement('span');

                content.className = 'min-w-0 flex-1';

                const title = document.createElement('span');

                title.className =
                    'block truncate text-xs font-semibold text-slate-700';

                title.textContent = element.innerText
                    .trim()
                    .replace(/\s+/g, ' ')
                    .slice(0, 85);

                const description = document.createElement('span');

                description.className =
                    'mt-1 block text-[10px] text-slate-400';

                description.textContent =
                    element.tagName === 'TR'
                        ? 'Data tabel'
                        : element.tagName === 'A'
                            ? 'Tautan halaman'
                            : 'Informasi halaman';

                content.append(title, description);


                // Arrow
                const arrow = document.createElement('span');

                arrow.innerHTML = `
                    <svg class="h-4 w-4 text-slate-300"
                        fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M9 5l7 7-7 7"/>
                    </svg>
                `;


                item.append(icon, content, arrow);


                // Klik hasil pencarian
                item.addEventListener('click', function () {

                    if (
                        element.tagName === 'A' &&
                        element.href &&
                        !element.href.startsWith('javascript:')
                    ) {
                        window.location.href = element.href;
                        return;
                    }

                    element.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });

                    element.classList.add(
                        'ring-2',
                        'ring-[#6259CA]',
                        'ring-offset-2'
                    );

                    setTimeout(() => {

                        element.classList.remove(
                            'ring-2',
                            'ring-[#6259CA]',
                            'ring-offset-2'
                        );

                    }, 2500);

                    searchResults.classList.add('hidden');

                    searchInput.value = '';

                });

                searchList.appendChild(item);

            });

        }

        searchResults.classList.remove('hidden');

    }


    // Input pencarian
    searchInput.addEventListener('input', function () {

        performSearch(this.value);

    });


    // Tampilkan hasil saat input difokuskan kembali
    searchInput.addEventListener('focus', function () {

        if (this.value.trim()) {
            performSearch(this.value);
        }

    });


    // Tutup hasil jika klik di luar search
    document.addEventListener('click', function (event) {

        if (!searchContainer.contains(event.target)) {

            searchResults.classList.add('hidden');

        }

    });

});
</script>
