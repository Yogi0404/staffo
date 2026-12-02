<style>
    :root {
        --app-bg: #F2F4F9;
    }

    html,
    body {
        background-color: var(--app-bg) !important;
    }

    /* ---------- Sidebar scroll ---------- */
    .sidebar-scroll {
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .sidebar-scroll::-webkit-scrollbar {
        display: none;
    }

    .sidebar-scroll {
        -webkit-mask-image: linear-gradient(
            to bottom,
            transparent 0,
            #000 14px,
            #000 calc(100% - 22px),
            transparent 100%
        );
        mask-image: linear-gradient(
            to bottom,
            transparent 0,
            #000 14px,
            #000 calc(100% - 22px),
            transparent 100%
        );
    }

    .app-sidebar summary::-webkit-details-marker {
        display: none;
    }

    /* ---------- Logo ---------- */
    .app-sidebar .staffo-logo {
        display: block;
        width: auto;
        height: 56px;
        max-width: 100%;
        object-fit: contain;
    }

    /* ---------- Bentuk menu aktif ---------- */
    .nav-active::before,
    .nav-active::after {
        content: "";
        position: absolute;
        right: 0;
        width: 20px;
        height: 20px;
        pointer-events: none;
    }

    .nav-active::before {
        top: -20px;
        background: radial-gradient(
            circle at 0 0,
            transparent 19.5px,
            var(--app-bg) 20px
        );
    }

    .nav-active::after {
        bottom: -20px;
        background: radial-gradient(
            circle at 0 100%,
            transparent 19.5px,
            var(--app-bg) 20px
        );
    }

    /* ---------- Transisi antar halaman ---------- */
    @view-transition {
        navigation: auto;
    }

    /* sidebar tetap diam, tidak ikut crossfade */
    .app-sidebar {
        view-transition-name: sidebar;
    }

    /* pill menu aktif "meluncur" dari menu lama ke menu baru */
    .nav-active {
        view-transition-name: active-nav-pill;
    }

    ::view-transition-group(active-nav-pill) {
        animation-duration: 450ms;
        animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
    }

    ::view-transition-old(active-nav-pill) {
        animation: nav-pill-out 180ms ease-out both;
    }

    ::view-transition-new(active-nav-pill) {
        animation: nav-pill-in 280ms ease-out both;
    }

    @keyframes nav-pill-out {
        from { opacity: 1; }
        to   { opacity: 0; }
    }

    @keyframes nav-pill-in {
        from { opacity: 0; }
        to   { opacity: 1; }
    }

    ::view-transition-old(root),
    ::view-transition-new(root) {
        animation-duration: 250ms;
        animation-timing-function: ease-in-out;
    }

    @media (prefers-reduced-motion: reduce) {
        ::view-transition-group(*),
        ::view-transition-old(*),
        ::view-transition-new(*) {
            animation: none !important;
        }
    }
</style>

@php
    $sections = [
        [
            'title' => 'Main Menu',
            'items' => [
                [
                    'label' => 'Dashboard',
                    'route' => 'administrator.dashboard',
                    'match' => ['administrator.dashboard'],
                    'icon' => '
                        <path d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />
                    ',
                ],

                [
                    'label' => 'Employee Management',
                    'route' => 'administrator.employees.index',
                    'match' => ['administrator.employees.*'],
                    'icon' => '
                        <path d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                        <circle cx="10" cy="7" r="4" />
                        <path d="M20 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
                    ',
                ],

                [
                    'label' => 'Attendance & Shift',
                    'match' => [
                        'administrator.attendances.*',
                        'administrator.manual-attendances.*',
                        'administrator.attendance-reports.*',
                        'administrator.work-schedules.*',
                    ],
                    'icon' => '
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    ',
                    'children' => [
                        [
                            'label' => 'Attendance Management',
                            'route' => 'administrator.attendances.index',
                            'match' => ['administrator.attendances.*'],
                        ],
                        [
                            'label' => 'Manual Attendance',
                            'route' => 'administrator.manual-attendances.index',
                            'match' => ['administrator.manual-attendances.*'],
                        ],
                        [
                            'label' => 'Attendance Reports',
                            'route' => 'administrator.attendance-reports.index',
                            'match' => ['administrator.attendance-reports.*'],
                        ],
                        [
                            'label' => 'Work Schedule',
                            'route' => 'administrator.work-schedules.index',
                            'match' => ['administrator.work-schedules.*'],
                        ],
                    ],
                ],

                [
                    'label' => 'Leave & Overtime',
                    'route' => 'administrator.approvals.index',
                    'match' => ['administrator.approvals.*'],
                    'icon' => '
                        <path d="M8 3h8l4 4v13a1 1 0 01-1 1H5a1 1 0 01-1-1V4a1 1 0 011-1h3z" />
                        <path d="M8 12l2.5 2.5L16 9" />
                    ',
                ],

                [
                    'label' => 'Salary Components',
                    'route' => 'administrator.salary-components.index',
                    'match' => ['administrator.salary-components.*'],
                    'icon' => '
                        <path d="M12 2v20m5-16H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6" />
                    ',
                ],

                [
                    'label' => 'Employee Salary Settings',
                    'route' => 'administrator.salary-settings.index',
                    'match' => ['administrator.salary-settings.*'],
                    'icon' => '
                        <rect x="3" y="5" width="18" height="14" rx="2" />
                        <path d="M3 10h18M7 15h3" />
                    ',
                ],

                [
                    'label' => 'Payroll Management',
                    'route' => 'administrator.payrolls.index',
                    'match' => ['administrator.payrolls.*'],
                    'icon' => '
                        <path d="M6 3h9l4 4v14H6a2 2 0 01-2-2V5a2 2 0 012-2z" />
                        <path d="M14 3v5h5M8 12h8M8 16h8" />
                    ',
                ],
            ],
        ],

        [
            'title' => 'System',
            'items' => [
                [
                    'label' => 'System Management',
                    'match' => [
                        'administrator.users.*',
                        'administrator.roles.*',
                        'administrator.office-locations.*',
                        'administrator.notifications.*',
                        'administrator.settings.*',
                    ],
                    'icon' => '
                        <circle cx="12" cy="12" r="3" />
                        <path d="M19.4 15a1.7 1.7 0 00.34 1.88l.06.06-1.5 2.6-.08-.02a1.7 1.7 0 00-1.7.25l-.07.05h-3l-.03-.08a1.7 1.7 0 00-1.25-1.25l-.08-.03-1.5-2.6.05-.07a1.7 1.7 0 00.25-1.7l-.02-.08v-3l.08-.03a1.7 1.7 0 001.25-1.25l.03-.08 2.6-1.5.07.05a1.7 1.7 0 001.7.25l.08-.02h3l.03.08a1.7 1.7 0 001.25 1.25l.08.03 1.5 2.6-.05.07a1.7 1.7 0 00-.25 1.7z" />
                    ',
                    'children' => [
                        [
                            'label' => 'User Management',
                            'route' => 'administrator.users.index',
                            'match' => ['administrator.users.*'],
                        ],
                        [
                            'label' => 'Role Management',
                            'route' => 'administrator.roles.index',
                            'match' => ['administrator.roles.*'],
                        ],
                        [
                            'label' => 'Office Location',
                            'route' => 'administrator.office-locations.index',
                            'match' => ['administrator.office-locations.*'],
                        ],
                        [
                            'label' => 'Notification Management',
                            'route' => 'administrator.notifications.index',
                            'match' => ['administrator.notifications.*'],
                        ],
                        [
                            'label' => 'Account Settings',
                            'route' => 'administrator.settings.account',
                            'match' => ['administrator.settings.*'],
                        ],
                    ],
                ],
            ],
        ],
    ];

    $svg = fn ($icon) => '<svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">'.$icon.'</svg>';
@endphp

<aside class="app-sidebar fixed inset-y-0 left-0 z-40 hidden w-64 flex-col bg-[#11152B] text-white lg:flex">

    {{-- Logo STAFFO --}}
    <div class="flex h-20 shrink-0 items-center justify-center border-b border-white/10 px-6">

        <a
            href="{{ route('administrator.dashboard') }}"
            class="flex w-full items-center justify-center rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#A69FFF]/60"
            aria-label="STAFFO - Dashboard"
        >
            <img
                src="{{ asset('storage/img/logo2.png') }}"
                alt="STAFFO"
                loading="eager"
                fetchpriority="high"
                class="staffo-logo"
            >
        </a>

    </div>

    {{-- Navigation --}}
    <div class="sidebar-scroll flex-1 overflow-y-auto overflow-x-hidden py-5 pl-3">

        @foreach ($sections as $section)

            <p class="mb-2.5 px-3 text-[11px] font-bold uppercase tracking-[1.5px] text-[#777D9A] {{ $loop->first ? '' : 'mt-7' }}">
                {{ $section['title'] }}
            </p>

            <nav class="space-y-1.5">

                @foreach ($section['items'] as $item)

                    {{-- DROPDOWN --}}
                    @if (isset($item['children']))

                        @php
                            $groupActive = request()->routeIs(...$item['match']);
                        @endphp

                        <details class="group mr-3" {{ $groupActive ? 'open' : '' }}>

                            <summary class="flex h-11 cursor-pointer list-none items-center justify-between rounded-xl px-3 text-sm font-medium transition-all duration-300 ease-out focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#6259CA]/60
                                {{ $groupActive
                                    ? 'bg-[#1B203B] text-white'
                                    : 'text-[#B4B8CA] hover:bg-[#202642] hover:text-white' }}">

                                <span class="flex items-center gap-3">

                                    <span class="{{ $groupActive ? 'text-[#A69FFF]' : 'text-[#9298B2]' }}">
                                        {!! $svg($item['icon']) !!}
                                    </span>

                                    {{ $item['label'] }}

                                </span>

                                <svg
                                    class="h-4 w-4 transition-transform duration-300 ease-out group-open:rotate-90"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="m9 6 6 6-6 6"
                                    />
                                </svg>

                            </summary>

                            <div class="ml-[22px] mt-1.5 space-y-0.5 border-l border-white/10 pl-4">

                                @foreach ($item['children'] as $child)

                                    <a
                                        href="{{ route($child['route']) }}"
                                        class="block rounded-r-lg py-2 text-[13px] transition-all duration-300 ease-out focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#6259CA]/60
                                            {{ request()->routeIs(...$child['match'])
                                                ? 'font-semibold text-[#A69FFF]'
                                                : 'text-[#AEB3C7] hover:translate-x-1 hover:text-white' }}"
                                    >
                                        {{ $child['label'] }}
                                    </a>

                                @endforeach

                            </div>

                        </details>

                    {{-- SOON --}}
                    @elseif (!empty($item['soon']))

                        <div
                            class="mr-3 flex h-11 cursor-not-allowed items-center justify-between px-3 text-sm text-[#666D88]"
                            title="Modul belum tersedia"
                        >

                            <span class="flex items-center gap-3">
                                {!! $svg($item['icon']) !!}
                                {{ $item['label'] }}
                            </span>

                            <span class="rounded-md bg-white/5 px-2 py-1 text-[9px] uppercase tracking-wide">
                                Soon
                            </span>

                        </div>

                    {{-- LINK BIASA --}}
                    @else

                        @php
                            $active = request()->routeIs(...$item['match']);
                        @endphp

                        <a
                            href="{{ route($item['route']) }}"
                            class="group flex h-11 items-center gap-3 text-sm font-medium focus-visible:outline-none
                                {{ $active
                                    ? 'nav-active relative rounded-l-full bg-[var(--app-bg)] pl-1.5 pr-3 text-[#6259CA]'
                                    : 'mr-3 rounded-xl px-3 text-[#B4B8CA] transition-all duration-300 ease-out hover:bg-[#202642] hover:text-white focus-visible:ring-2 focus-visible:ring-[#6259CA]/60' }}"
                        >

                            @if ($active)

                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#6259CA] text-white shadow-md shadow-[#6259CA]/20">
                                    {!! $svg($item['icon']) !!}
                                </span>

                            @else

                                <span class="text-[#9298B2] transition-colors duration-300 group-hover:text-white">
                                    {!! $svg($item['icon']) !!}
                                </span>

                            @endif

                            <span>{{ $item['label'] }}</span>

                        </a>

                    @endif

                @endforeach

            </nav>

        @endforeach

    </div>

    {{-- Administrator Profile --}}
    <div class="shrink-0 border-t border-white/10 p-4">

        <div class="flex items-center gap-3 rounded-xl border border-white/5 bg-[#1B203B] p-3">

            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#6259CA] text-sm font-bold text-white">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="min-w-0 flex-1">

                <p class="truncate text-xs font-semibold text-white">
                    {{ auth()->user()->name }}
                </p>

                <p class="flex items-center gap-1.5 text-[10px] text-[#A5A9BD]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#22C03C]"></span>
                    Administrator
                </p>

            </div>

        </div>

    </div>

    {{-- Simpan posisi scroll sidebar --}}
    <script>
        (() => {
            const el = document.querySelector('.sidebar-scroll');

            if (!el) return;

            const key = 'staffo-sidebar-scroll';

            try {
                const saved = sessionStorage.getItem(key);

                if (saved !== null) {
                    el.scrollTop = parseInt(saved, 10) || 0;
                }

                el.addEventListener('scroll', () => {
                    sessionStorage.setItem(key, el.scrollTop);
                }, {
                    passive: true
                });

            } catch (e) {
                // Abaikan jika sessionStorage tidak tersedia
            }
        })();
    </script>

</aside>