
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - STAFFO HR</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('storage/img/icon-512.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('storage/img/icon-512.png') }}">

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Tailwind Configuration --}}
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
        };
    </script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    {{-- Global Styles --}}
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
    </style>
</head>

<body class="bg-slate-50 text-slate-800">

    <div class="flex min-h-screen">

        {{-- HR Sidebar --}}
        @include('layouts.hr.sidebar')

        {{-- Main Workspace --}}
        <div class="flex min-w-0 flex-1 flex-col lg:ml-64">

            {{-- HR Navbar --}}
            @include('layouts.hr.navbar')

            {{-- Page Content --}}
            <main class="flex-1 p-5 lg:p-8">
                @yield('content')
            </main>

            {{-- Footer --}}
            <footer class="border-t border-slate-200 bg-white px-8 py-4">
                <p class="text-xs text-slate-500">
                    Developed by Yogi Firman Firdaus &amp; Dhasya Adrian Maulana &amp; Muhammad Furqan

                    <span class="font-bold text-slate-700">
                        ©{{ date('Y') }} STAFFO
                    </span>
                </p>
            </footer>

        </div>
    </div>

</body>
</html>
