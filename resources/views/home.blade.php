@extends('layouts.app')
@section('title', 'Ontix - Temukan Konser Favoritmu')

@section('content')
    <!-- Hero & Search -->
    <section class="bg-white border border-slate-200 rounded-xl p-6 mb-6 shadow-sm">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Temukan Konser Favoritmu</h1>
        <p class="text-sm text-slate-500 mt-1">Pesan tiket konser resmi dengan cepat dan dapatkan E-Ticket QR instan.</p>

        <form action="{{ route('home') }}" method="GET" class="mt-4 flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama konser atau artis headliner..."
                   class="flex-1 rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            <select name="city" class="sm:w-48 rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-blue-600 focus:outline-none">
                <option value="">Semua Kota</option>
                @foreach(['Salatiga', 'Semarang', 'Jakarta', 'Bandung', 'Surabaya'] as $kota)
                    <option value="{{ $kota }}" {{ request('city') == $kota ? 'selected' : '' }}>{{ $kota }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg text-sm transition">
                Cari Konser
            </button>
        </form>
    </section>

    <!-- Event Grid -->
    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($concerts as $concert)
            @php
                $minPrice = $concert->ticketTiers->min('price') ?? 0;
                $totalStock = $concert->ticketTiers->sum('available_stock');
            @endphp
            <article class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                <div class="relative aspect-[16/9] bg-slate-800">
                    <img src="{{ $concert->banner_url ?? 'https://placehold.co/600x340/1e293b/ffffff?text=' . urlencode($concert->title) }}"
                         alt="{{ $concert->title }}" class="w-full h-full object-cover">
                    @if($totalStock <= 0)
                        <span class="absolute top-3 right-3 bg-red-600 text-white text-xs font-bold px-2.5 py-1 rounded-md">SOLD OUT</span>
                    @else
                        <span class="absolute top-3 right-3 bg-green-600 text-white text-xs font-bold px-2.5 py-1 rounded-md">TERSEDIA</span>
                    @endif
                </div>

                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <p class="text-xs font-semibold text-blue-600">
                            {{ \Carbon\Carbon::parse($concert->event_date)->translatedFormat('d M Y • H:i') }} WIB • {{ $concert->city }}
                        </p>
                        <h2 class="text-lg font-bold text-slate-900 mt-1 leading-snug">{{ $concert->title }}</h2>
                        <p class="text-xs font-medium text-slate-600 mt-0.5">Headliner: {{ $concert->headliner }}</p>
                        <p class="text-xs text-slate-500 mt-1">{{ $concert->venue }}</p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="block text-[11px] text-slate-400">Mulai dari</span>
                            <span class="text-sm font-bold text-slate-900">Rp {{ number_format($minPrice, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('concerts.show', $concert->slug) }}"
                           class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
                            Beli Tiket
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white border border-slate-200 rounded-xl p-8 text-center text-slate-500 text-sm">
                Belum ada konser yang tersedia sesuai filter pencarian.
            </div>
        @endforelse
    </section>
@endsection
