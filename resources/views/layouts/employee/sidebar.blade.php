
<style>
    :root {
        --app-bg: #F2F4F9;
    }

    html,
    body {
        background-color: var(--app-bg) !important;
    }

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

    @view-transition {
        navigation: auto;
    }

    .app-sidebar {
        view-transition-name: sidebar;
    }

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
        from {
            opacity: 1;
        }

        to {
            opacity: 0;
        }
    }

    @keyframes nav-pill-in {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    ::view-transition-old(root),
    ::view-transition-new(root) {
        animation-duration: 250ms;
        animation-timing-function: ease-in-out;
    }

    /* MOBILE */

    @media (max-width: 1023px) {
        body.sidebar-mobile-open {
            overflow: hidden;
        }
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
                'route' => 'employee.dashboard',
                'match' => ['employee.dashboard'],
                'icon' => '
                    <path d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />
                ',
            ],
            [
                'label' => 'My Attendance',
                'route' => 'employee.attendances.index',
                'match' => ['employee.attendances.*'],
                'icon' => '
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 7v5l3 2" />
                ',
            ],
            [
                'label' => 'Leave Management',
                'route' => 'employee.leaves.index',
                'match' => ['employee.leaves.*'],
                'icon' => '
                    <path d="M8 3h8l4 4v13a1 1 0 01-1 1H5a1 1 0 01-1-1V4a1 1 0 011-1h3z" />
                    <path d="M8 12l2.5 2.5L16 9" />
                ',
            ],
            [
                'label' => 'Overtime Management',
                'route' => 'employee.overtimes.index',
                'match' => ['employee.overtimes.*'],
                'icon' => '
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 7v5l3 2" />
                    <path d="M19 5l2-2" />
                ',
            ],
            [
                'label' => 'My Payroll',
                'route' => 'employee.payslips.index',
                'match' => ['employee.payslips.*'],
                'icon' => '
                    <path d="M12 2v20m5-16H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6" />
                ',
            ],
        ],
    ],
    [
        'title' => 'Account',
        'items' => [
            [
                'label' => 'My Profile',
                'route' => 'employee.profile.index',
                'match' => ['employee.profile.*'],
                'icon' => '
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                    <circle cx="12" cy="7" r="4" />
                ',
            ],
        ],
    ],
];

$svg = fn ($icon) => '<svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">'.$icon.'</svg>';
@endphp


{{-- ==========================================
     MOBILE HEADER
========================================== --}}

<header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-[#E7E9F1] bg-white px-5 lg:hidden">

    <button
        type="button"
        id="mobileMenuButton"
        class="flex h-10 w-10 items-center justify-center rounded-xl text-[#11152B] transition hover:bg-[#F2F4F9] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#6259CA]"
        aria-label="Buka menu"
        aria-expanded="false"
        aria-controls="employeeMobileSidebar"
    >

        <svg
            id="hamburgerIcon"
            class="h-6 w-6"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
            viewBox="0 0 24 24"
        >
            <path d="M4 6h16M4 12h16M4 18h16"/>
        </svg>

    </button>

    {{-- Hanya teks, tidak menggunakan gambar logo lagi --}}

    <a
        href="{{ route('employee.dashboard') }}"
        class="text-lg font-extrabold tracking-tight text-[#11152B]"
    >
        STAFFO
    </a>

    <div class="h-10 w-10"></div>

</header>


{{-- ==========================================
     MOBILE OVERLAY
========================================== --}}

<div
    id="mobileSidebarOverlay"
    class="fixed inset-0 z-40 hidden bg-[#11152B]/50 opacity-0 transition-opacity duration-300 lg:hidden"
    aria-hidden="true"
></div>


{{-- ==========================================
     SIDEBAR
========================================== --}}

<aside
    id="employeeMobileSidebar"
    class="app-sidebar fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-[#11152B] text-white shadow-2xl transition-transform duration-300 ease-in-out lg:translate-x-0 lg:shadow-none"
>

    {{-- Logo STAFFO --}}

    <div class="flex h-20 shrink-0 items-center justify-center border-b border-white/10 px-6">

        <a
            href="{{ route('employee.dashboard') }}"
            class="flex w-full items-center justify-center rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#A69FFF]/60"
            aria-label="STAFFO - Employee Dashboard"
        >

            <img
                src="{{ asset('storage/img/logo2.png') }}"
                alt="STAFFO"
                class="block h-14 w-auto max-w-full object-contain"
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

                    {{-- SOON --}}

                    @if (!empty($item['soon']))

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


    {{-- ==========================================
         EMPLOYEE PROFILE
    ========================================== --}}

    <div class="shrink-0 border-t border-white/10 p-4">

        <div class="flex items-center gap-3 rounded-xl border border-white/5 bg-[#1B203B] p-3">

            @php
                $employee = auth()->user()->employee;
            @endphp

            {{-- Profile Photo --}}

            @if ($employee && $employee->photo)

                <img
                    src="{{ asset('storage/' . $employee->photo) }}"
                    alt="{{ auth()->user()->name }}"
                    class="h-11 w-11 shrink-0 rounded-full object-cover object-center ring-2 ring-[#6259CA]/40"
                    loading="eager"
                >

            @else

                {{-- Fallback jika belum memiliki foto --}}

                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#6259CA] text-sm font-bold text-white">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

            @endif

            <div class="min-w-0 flex-1">

                <p class="truncate text-xs font-semibold text-white">
                    {{ auth()->user()->name }}
                </p>

                <p class="flex items-center gap-1.5 text-[10px] text-[#A5A9BD]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#22C03C]"></span>
                    Employee
                </p>

            </div>

        </div>

    </div>


    {{-- ==========================================
         SIDEBAR SCROLL MEMORY
    ========================================== --}}

    <script>
        (() => {
            const el = document.querySelector('.sidebar-scroll');

            if (!el) return;

            const key = 'staffo-employee-sidebar-scroll';

            try {
                const saved = sessionStorage.getItem(key);

                if (saved !== null) {
                    el.scrollTop = parseInt(saved, 10);
                }

                el.addEventListener('scroll', () => {
                    sessionStorage.setItem(key, el.scrollTop);
                }, {
                    passive: true
                });

            } catch (e) {}
        })();
    </script>

</aside>


{{-- ==========================================
     MOBILE HAMBURGER SCRIPT
========================================== --}}

<script>
    (() => {
        const sidebar = document.getElementById('employeeMobileSidebar');
        const overlay = document.getElementById('mobileSidebarOverlay');
        const menuButton = document.getElementById('mobileMenuButton');
        const hamburgerIcon = document.getElementById('hamburgerIcon');

        if (!sidebar || !overlay || !menuButton || !hamburgerIcon) return;

        let closeTimer;

        function openSidebar() {
            clearTimeout(closeTimer);

            sidebar.classList.remove('-translate-x-full');
            sidebar.classList.add('translate-x-0');

            overlay.classList.remove('hidden');

            requestAnimationFrame(() => {
                overlay.classList.remove('opacity-0');
                overlay.classList.add('opacity-100');
            });

            menuButton.setAttribute('aria-expanded', 'true');
            menuButton.setAttribute('aria-label', 'Tutup menu');

            document.body.classList.add('sidebar-mobile-open');

            hamburgerIcon.innerHTML = `
                <path d="M6 18L18 6M6 6l12 12"/>
            `;
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            sidebar.classList.remove('translate-x-0');

            overlay.classList.remove('opacity-100');
            overlay.classList.add('opacity-0');

            menuButton.setAttribute('aria-expanded', 'false');
            menuButton.setAttribute('aria-label', 'Buka menu');

            document.body.classList.remove('sidebar-mobile-open');

            hamburgerIcon.innerHTML = `
                <path d="M4 6h16M4 12h16M4 18h16"/>
            `;

            clearTimeout(closeTimer);

            closeTimer = setTimeout(() => {
                if (menuButton.getAttribute('aria-expanded') === 'false') {
                    overlay.classList.add('hidden');
                }
            }, 300);
        }

        // Toggle hamburger
        menuButton.addEventListener('click', () => {
            const isOpen =
                menuButton.getAttribute('aria-expanded') === 'true';

            isOpen ? closeSidebar() : openSidebar();
        });

        // Klik overlay untuk menutup
        overlay.addEventListener('click', closeSidebar);

        // Tutup ketika menu dipilih
        sidebar.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', closeSidebar);
        });

        // Tutup dengan tombol Escape
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                closeSidebar();
            }
        });

        // Reset ketika kembali ke desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                closeSidebar();
            }
        });

    })();
</script>
