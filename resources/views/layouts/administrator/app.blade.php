
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

     <title>staffo</title>

    {{-- STAFFO Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('storage/img/icon-512.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('storage/img/icon-512.png') }}">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            900: '#1e1b4b'
                        }
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 10px;
        }

        /* =========================================
           STAFFO MINIMAL NOTIFICATION
        ========================================= */

        .staffo-notification-overlay {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, 0.38);
            backdrop-filter: blur(3px);
            -webkit-backdrop-filter: blur(3px);

            opacity: 0;
            visibility: hidden;
            transition:
                opacity 0.3s ease,
                visibility 0.3s ease;
        }

        .staffo-notification-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .staffo-notification-modal {
            position: relative;
            width: 100%;
            max-width: 390px;
            padding: 30px 28px 26px;
            background: #ffffff;
            border: 1px solid #f1f2f6;
            border-radius: 20px;
            box-shadow: 0 24px 70px rgba(15, 23, 42, 0.16);

            opacity: 0;
            transform: translateY(12px) scale(0.96);
            transition:
                opacity 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .staffo-notification-overlay.show .staffo-notification-modal {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .staffo-notification-close {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            background: transparent;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .staffo-notification-close:hover {
            color: #475569;
            background: #f1f5f9;
        }

        .staffo-notification-icon {
            width: 54px;
            height: 54px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 19px;
            border-radius: 16px;
        }

        .staffo-notification-icon.success {
            color: #6259ca;
            background: #f0efff;
        }

        .staffo-notification-icon.error {
            color: #e45d69;
            background: #fff0f1;
        }

        .staffo-notification-icon.warning {
            color: #d99a35;
            background: #fff8e9;
        }

        .staffo-notification-icon.info {
            color: #4386d9;
            background: #eff6ff;
        }

        .staffo-notification-title {
            margin: 0 0 8px;
            color: #1e293b;
            font-size: 18px;
            font-weight: 700;
            line-height: 1.4;
            text-align: center;
            letter-spacing: -0.4px;
        }

        .staffo-notification-message {
            margin: 0;
            color: #64748b;
            font-size: 13px;
            font-weight: 400;
            line-height: 1.7;
            text-align: center;
            overflow-wrap: anywhere;
        }

        .staffo-notification-button {
            width: 100%;
            margin-top: 24px;
            padding: 11px 18px;
            color: #ffffff;
            background: #6259ca;
            border: none;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .staffo-notification-button:hover {
            background: #5148b5;
            transform: translateY(-1px);
        }

        .staffo-notification-progress {
            position: absolute;
            bottom: 0;
            left: 20px;
            right: 20px;
            height: 3px;
            overflow: hidden;
            background: #f1f0ff;
            border-radius: 10px;
        }

        .staffo-notification-progress-bar {
            width: 100%;
            height: 100%;
            background: #6259ca;
            transform-origin: left;
            transform: scaleX(1);
        }

        .staffo-notification-overlay.show .staffo-notification-progress-bar {
            animation: staffo-progress 4s linear forwards;
        }

        @keyframes staffo-progress {
            from {
                transform: scaleX(1);
            }

            to {
                transform: scaleX(0);
            }
        }

        @media (max-width: 480px) {
            .staffo-notification-modal {
                max-width: 340px;
                padding: 27px 22px 23px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .staffo-notification-overlay,
            .staffo-notification-modal {
                transition: none;
            }

            .staffo-notification-overlay.show .staffo-notification-progress-bar {
                animation: none;
            }
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800">

    @php
        $notification = null;

        $notificationTypes = [
            'success' => [
                'title' => 'Berhasil!',
                'icon' => 'success',
            ],
            'error' => [
                'title' => 'Terjadi Kesalahan',
                'icon' => 'error',
            ],
            'warning' => [
                'title' => 'Perhatian',
                'icon' => 'warning',
            ],
            'info' => [
                'title' => 'Informasi',
                'icon' => 'info',
            ],
        ];

        foreach ($notificationTypes as $type => $config) {
            if (session()->has($type)) {
                $notification = [
                    'type' => $type,
                    'title' => $config['title'],
                    'icon' => $config['icon'],
                    'message' => session($type),
                ];

                break;
            }
        }
    @endphp

    <div class="flex min-h-screen">

        @include('layouts.administrator.sidebar')

        <div class="flex min-w-0 flex-1 flex-col lg:ml-64">

            @include('layouts.administrator.navbar')

            <main class="flex-1 p-5 lg:p-8">
                @yield('content')
            </main>

            <footer class="border-t border-slate-200 bg-white px-8 py-4">
                <p class="text-xs text-slate-500">
    Developed by Yogi Firman Firdaus & Dhasya Adrian Maulana & Muhmammad Furqan
    <span class="font-bold text-slate-700">©2026 STAFFO</span>
</p>
            </footer>

        </div>

    </div>

    {{-- STAFFO NOTIFICATION POPUP --}}
    @if ($notification)
        <div
            id="staffoNotification"
            class="staffo-notification-overlay"
            role="presentation"
        >
            <div
                class="staffo-notification-modal"
                role="alertdialog"
                aria-modal="true"
                aria-labelledby="staffoNotificationTitle"
                aria-describedby="staffoNotificationMessage"
                tabindex="-1"
            >

                <button
                    type="button"
                    class="staffo-notification-close"
                    id="staffoNotificationClose"
                    aria-label="Tutup notifikasi"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="18"
                        height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>

                <div class="staffo-notification-icon {{ $notification['icon'] }}">

                    @if ($notification['type'] === 'success')
                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="27" height="27"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2.5"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="m5 12 4 4L19 6"></path>
                        </svg>

                    @elseif ($notification['type'] === 'error')
                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="27" height="27"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="m15 9-6 6"></path>
                            <path d="m9 9 6 6"></path>
                        </svg>

                    @elseif ($notification['type'] === 'warning')
                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="27" height="27"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="m10.3 3.9-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.7-3.1l-8-14a2 2 0 0 0-3.4 0Z"></path>
                            <path d="M12 9v4"></path>
                            <path d="M12 17h.01"></path>
                        </svg>

                    @else
                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="27" height="27"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M12 16v-4"></path>
                            <path d="M12 8h.01"></path>
                        </svg>
                    @endif

                </div>

                <h3
                    class="staffo-notification-title"
                    id="staffoNotificationTitle"
                >
                    {{ $notification['title'] }}
                </h3>

                <p
                    class="staffo-notification-message"
                    id="staffoNotificationMessage"
                >
                    {{ $notification['message'] }}
                </p>

                <button
                    type="button"
                    class="staffo-notification-button"
                    id="staffoNotificationConfirm"
                >
                    Mengerti
                </button>

                <div class="staffo-notification-progress">
                    <div class="staffo-notification-progress-bar"></div>
                </div>

            </div>
        </div>
    @endif

    {{-- STAFFO NOTIFICATION SCRIPT --}}
    @if ($notification)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const overlay = document.getElementById('staffoNotification');
                const modal = overlay?.querySelector('.staffo-notification-modal');
                const closeButton = document.getElementById('staffoNotificationClose');
                const confirmButton = document.getElementById('staffoNotificationConfirm');

                if (!overlay || !modal) return;

                let autoClose;

                function closeNotification() {
                    overlay.classList.remove('show');

                    clearTimeout(autoClose);

                    setTimeout(() => {
                        overlay.remove();
                    }, 350);
                }

                function showNotification() {
                    requestAnimationFrame(() => {
                        overlay.classList.add('show');
                        modal.focus();
                    });

                    autoClose = setTimeout(closeNotification, 4000);
                }

                closeButton?.addEventListener('click', closeNotification);
                confirmButton?.addEventListener('click', closeNotification);

                overlay.addEventListener('click', function (event) {
                    if (event.target === overlay) {
                        closeNotification();
                    }
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape' && overlay.classList.contains('show')) {
                        closeNotification();
                    }
                });

                showNotification();
            });
        </script>
    @endif

</body>
</html>
