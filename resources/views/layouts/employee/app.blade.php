
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>staffo</title>

    {{-- STAFFO Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('storage/img/staffo-nobg.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('storage/img/staffo-nobg.png') }}">

    <meta name="theme-color" content="#11152B">
    <meta name="application-name" content="STAFFO">

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        html {
            background: #F2F4F9;
        }
    </style>
</head>

<body class="bg-[#F2F4F9] text-slate-800">

    {{--
        MOBILE:
        Layout disusun vertikal (header di atas, konten di bawah).

        DESKTOP:
        Layout tetap horizontal dengan sidebar di kiri.
    --}}

    <div class="flex min-h-screen flex-col lg:flex-row">

        {{-- Sidebar dan Mobile Header --}}
        @include('layouts.employee.sidebar')

        {{-- MAIN CONTENT --}}
        <div class="flex min-w-0 flex-1 flex-col lg:ml-64">

            {{-- Navbar --}}
            @include('layouts.employee.navbar')

            {{-- Page Content --}}
            <main class="min-w-0 flex-1 p-4 sm:p-5 lg:p-8">

                @yield('content')

            </main>

            {{-- Footer --}}
            <footer class="border-t border-slate-200 bg-white px-5 py-4 lg:px-8">

                <p class="text-xs text-slate-500">
                    © {{ date('Y') }} STAFFO - PT Nusa Karya Digital.
                    Hak cipta dilindungi.
                </p>

            </footer>

        </div>

    </div>

</body>
</html>
