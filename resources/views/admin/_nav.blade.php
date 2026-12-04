<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">@yield('page-title', 'Organizer Hub')</h1>
        <p class="text-xs text-slate-500">@yield('page-subtitle', 'Kelola konser milikmu atau bertugas sebagai petugas scanner.')</p>
    </div>

    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }} text-xs font-semibold px-3.5 py-2 rounded-lg transition">
            Ringkasan
        </a>
        <a href="{{ route('admin.events') }}"
           class="{{ request()->routeIs('admin.events') ? 'bg-blue-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }} text-xs font-semibold px-3.5 py-2 rounded-lg transition">
            Kelola Konser
        </a>
        <a href="{{ route('admin.orders') }}"
           class="{{ request()->routeIs('admin.orders') ? 'bg-blue-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }} text-xs font-semibold px-3.5 py-2 rounded-lg transition">
            Data Transaksi
        </a>
        <a href="{{ route('admin.scanners') }}"
           class="{{ request()->routeIs('admin.scanners') ? 'bg-blue-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }} text-xs font-semibold px-3.5 py-2 rounded-lg transition">
            Kelola Petugas Scanner
        </a>
    </div>
</div>
