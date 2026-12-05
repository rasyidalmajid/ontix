
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'OnTix - Platform Tiket Konser')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.cdnfonts.com/css/helvetica-neue-55" rel="stylesheet">

    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; }
        }
        @import url('https://fonts.cdnfonts.com/css/helvetica-neue-55');

        @theme {
            --font-sans: 'Helvetica Neue', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900 antialiased min-h-screen flex flex-col">

    <!-- Navbar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40 no-print">
        <nav class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between gap-4">

            <a href="{{ route('home') }}"
               class="text-2xl font-extrabold text-blue-600 tracking-tight">
                On<span class="text-slate-900">Tix</span>
            </a>

            <ul class="flex flex-wrap items-center gap-5 text-sm font-medium">

                @guest
                    <li>
                        <a href="{{ route('home') }}"
                           class="{{ request()->routeIs('home') ? 'text-blue-600 font-semibold' : 'text-slate-600 hover:text-blue-600' }}">
                            Katalog Konser
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('orders.track') }}"
                           class="{{ request()->routeIs('orders.track') ? 'text-blue-600 font-semibold' : 'text-slate-600 hover:text-blue-600' }}">
                            Cek Pesanan
                        </a>
                    </li>
                @endguest

                @auth
                    @if(auth()->user()->role === 'admin')
                        <li>
                            <a href="{{ route('admin.dashboard') }}"
                               class="{{ request()->routeIs('admin.*') ? 'text-blue-600 font-semibold' : 'text-slate-600 hover:text-blue-600' }}">
                                Dashboard Organizer
                            </a>
                        </li>

                    @elseif(auth()->user()->role === 'scanner')
                        <li>
                            <a href="{{ route('scanner.index') }}"
                               class="{{ request()->routeIs('scanner.*') ? 'text-blue-600 font-semibold' : 'text-slate-600 hover:text-blue-600' }}">
                                Tugas Gate Scanner
                            </a>
                        </li>
                    @endif

                    <li class="flex items-center gap-3 pl-4 border-l border-slate-200">

                        <span class="text-xs text-slate-600 hidden sm:inline font-medium">
                            {{ auth()->user()->name }}

                            <span class="ml-1 text-[10px] font-bold uppercase px-1.5 py-0.5 rounded bg-blue-50 text-blue-700">
                                {{ auth()->user()->role === 'admin' ? 'Organizer' : 'Scanner' }}
                            </span>
                        </span>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="text-red-600 hover:text-red-700 text-xs font-bold">
                                Keluar
                            </button>
                        </form>
                    </li>
                @endauth

            </ul>
        </nav>
    </header>


    <!-- Flash Message -->
    @if(session('success'))
        <div class="max-w-6xl mx-auto px-4 mt-4 w-full no-print">
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm font-medium">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-6xl mx-auto px-4 mt-4 w-full no-print">
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm font-medium">
                {{ session('error') }}
            </div>
        </div>
    @endif


    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 py-8 w-full flex-1">
        @yield('content')
    </main>


    <!-- Professional Footer -->
    <footer class="bg-slate-950 text-slate-300 mt-16 no-print">

        <div class="max-w-6xl mx-auto px-4 py-12">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">

                <!-- Brand -->
                <div class="lg:col-span-2">

                    <a href="{{ route('home') }}"
                       class="text-3xl font-extrabold text-blue-400 tracking-tight">
                        On<span class="text-white">Tix</span>
                    </a>

                    <p class="text-sm text-slate-400 mt-4 leading-7 max-w-md">
                        Platform pemesanan tiket konser yang memudahkan
                        kamu menemukan konser favorit, memesan tiket,
                        dan menikmati pengalaman konser dengan lebih praktis.
                    </p>

                    <p class="text-xs text-slate-500 mt-5">
                        Your Concert, Your Experience.
                    </p>

                </div>


                <!-- Navigasi -->
                <div>

                    <h3 class="text-white font-bold text-sm mb-5">
                        Navigasi
                    </h3>

                    <ul class="space-y-3 text-sm">

                        <li>
                            <a href="{{ route('home') }}"
                               class="text-slate-400 hover:text-blue-400 transition">
                                Katalog Konser
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('orders.track') }}"
                               class="text-slate-400 hover:text-blue-400 transition">
                                Cek Pesanan
                            </a>
                        </li>

                    </ul>

                </div>


                <!-- Akses Pengelola -->
                <div>

                    <h3 class="text-white font-bold text-sm mb-5">
                        Akses Pengelola
                    </h3>

                    <ul class="space-y-3 text-sm">

                        <li>
                            <a href="{{ route('organizer.login') }}"
                               class="text-slate-400 hover:text-blue-400 transition">
                                Login Organizer
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('scanner.login') }}"
                               class="text-slate-400 hover:text-blue-400 transition">
                                Login Scanner
                            </a>
                        </li>

                    </ul>

                    <p class="text-xs text-slate-500 mt-4 leading-5">
                        Area khusus pengelola konser dan petugas pemeriksaan tiket.
                    </p>

                </div>

            </div>


            <!-- Divider -->
            <div class="border-t border-slate-800 mt-10 pt-6
                        flex flex-col sm:flex-row items-center
                        justify-between gap-4">

                <p class="text-xs text-slate-500 text-center sm:text-left">
                    &copy; {{ date('Y') }} OnTix.
                    All rights reserved.
                </p>

                <p class="text-xs text-slate-500 text-center">
                    Platform Pemesanan Tiket Konser
                </p>

            </div>

        </div>

    </footer>


    @stack('scripts')

</body>
</html>
