<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ontix - Platform Tiket Konser')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; }
        }
        @theme {
            --font-sans: "Poppins", ui-sans-serif, system-ui, sans-serif;
        }

    </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen flex flex-col">

    <!-- Navbar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40 no-print">
        <nav class="max-w-5xl mx-auto px-4 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="text-xl font-extrabold text-blue-600 tracking-tight">
                On<span class="text-slate-900">Tix</span>
            </a>

            <ul class="flex flex-wrap items-center gap-4 sm:gap-5 text-sm font-medium">
                @guest
                    <li>
                        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-blue-600 font-semibold' : 'text-slate-600 hover:text-blue-600' }}">
                            Katalog Konser
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('orders.track') }}" class="{{ request()->routeIs('orders.track') ? 'text-blue-600 font-semibold' : 'text-slate-600 hover:text-blue-600' }}">
                            Cek Pesanan
                        </a>
                    </li>
                    <li class="flex items-center gap-2 pl-2 border-l border-slate-200">
                        <a href="{{ route('scanner.login') }}"
                           class="border border-slate-300 hover:bg-slate-100 text-slate-700 px-3 py-1.5 rounded-lg text-xs font-bold transition">
                            Login Scanner
                        </a>
                        <a href="{{ route('organizer.login') }}"
                           class="bg-blue-600 hover:bg-blue-700 text-white px-3.5 py-1.5 rounded-lg text-xs font-bold transition">
                            Login Organizer
                        </a>
                    </li>
                @endguest

                @auth
                    @if(auth()->user()->role === 'admin')
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'text-blue-600 font-semibold' : 'text-slate-600 hover:text-blue-600' }}">
                                Dashboard Organizer
                            </a>
                        </li>
                    @elseif(auth()->user()->role === 'scanner')
                        <li>
                            <a href="{{ route('scanner.index') }}" class="{{ request()->routeIs('scanner.*') ? 'text-blue-600 font-semibold' : 'text-slate-600 hover:text-blue-600' }}">
                                Tugas Gate Scanner
                            </a>
                        </li>
                    @endif

                    <li class="flex items-center gap-3 pl-3 border-l border-slate-200">
                        <span class="text-xs text-slate-600 hidden sm:inline font-medium">
                            {{ auth()->user()->name }}
                            <span class="ml-1 text-[10px] font-bold uppercase px-1.5 py-0.5 rounded bg-slate-100 text-slate-700">
                                {{ auth()->user()->role === 'admin' ? 'Organizer' : 'Scanner' }}
                            </span>
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-700 text-xs font-bold">Keluar</button>
                        </form>
                    </li>
                @endauth
            </ul>
        </nav>
    </header>

    <!-- Flash Message -->
    @if(session('success'))
        <div class="max-w-5xl mx-auto px-4 mt-4 w-full no-print">
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm font-medium">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-5xl mx-auto px-4 mt-4 w-full no-print">
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm font-medium">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="max-w-5xl mx-auto px-4 py-6 w-full flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-200 bg-white mt-12 no-print">
        <div class="max-w-5xl mx-auto px-4 py-6 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} KonserTix Platform. Tugas Kuliah Sistem Informasi Pemesanan Tiket Konser.
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
