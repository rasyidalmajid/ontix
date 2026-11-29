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

            <ul class="flex flex-wrap items-center gap-4 sm:gap-6 text-sm font-medium">
                <li>
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-blue-600 font-semibold' : 'text-slate-600 hover:text-blue-600' }}">
                        Katalog
                    </a>
                </li>
                <li>
                    <a href="{{ route('orders.track') }}" class="{{ request()->routeIs('orders.track') ? 'text-blue-600 font-semibold' : 'text-slate-600 hover:text-blue-600' }}">
                        Cek Pesanan
                    </a>
                </li>

                @auth
                    <li>
                        <a href="{{ route('tickets.index') }}" class="{{ request()->routeIs('tickets.*') ? 'text-blue-600 font-semibold' : 'text-slate-600 hover:text-blue-600' }}">
                            Tiket Saya
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'text-blue-600 font-semibold' : 'text-slate-600 hover:text-blue-600' }}">
                            Organizer
                        </a>
                    </li>

                    <li class="flex items-center gap-3 pl-3 border-l border-slate-200">
                        <span class="text-xs text-slate-600 hidden sm:inline font-medium">{{ auth()->user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-700 text-xs font-bold">Keluar</button>
                        </form>
                    </li>
                @else
                    <li>
                        <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3.5 py-1.5 rounded-lg text-xs font-bold transition">
                            Masuk
                        </a>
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
