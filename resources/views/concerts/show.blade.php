@extends('layouts.app')
@section('title', $concert->title . ' - Ontix')

@section('content')
    <!-- Header Banner Konser -->
    <section class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm mb-6">
        <div class="aspect-[21/9] max-h-80 w-full bg-slate-900">
            <img src="{{ $concert->banner_url ?? 'https://placehold.co/960x360/1e293b/ffffff?text=' . urlencode($concert->title) }}"
                 alt="{{ $concert->title }}" class="w-full h-full object-cover">
        </div>
        <div class="p-6">
            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold text-blue-600 mb-2">
                <span class="bg-blue-50 px-2.5 py-1 rounded-md">{{ $concert->city }}</span>
                <span>{{ \Carbon\Carbon::parse($concert->event_date)->translatedFormat('l, d F Y • H:i') }} WIB</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $concert->title }}</h1>
            <p class="text-sm font-semibold text-slate-700 mt-1">Penampil Utama: {{ $concert->headliner }}</p>
            <p class="text-sm text-slate-500 mt-1">Lokasi: {{ $concert->venue }}, {{ $concert->city }}</p>
            <p class="text-sm text-slate-600 mt-4 leading-relaxed border-t border-slate-100 pt-4">{{ $concert->description }}</p>
        </div>
    </section>

    <!-- Form Pemilihan Kategori Tiket -->
    <form action="{{ route('orders.checkout') }}" method="GET" class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <input type="hidden" name="concert_id" value="{{ $concert->id }}">

        <!-- Kolom Kiri: Pilihan Tier Berbentuk Kartu Tiket Fisik -->
        <div class="lg:col-span-2 space-y-4">
            <h2 class="text-lg font-bold text-slate-900">Pilih Kategori Tiket</h2>

            @foreach($concert->ticketTiers as $tier)
                @php $isSoldOut = $tier->available_stock <= 0; @endphp
                <div class="relative flex flex-col sm:flex-row bg-white border {{ $isSoldOut ? 'border-slate-200 opacity-65' : 'border-slate-200 hover:border-blue-500' }} rounded-2xl shadow-sm overflow-hidden transition">
                    <!-- Aksen Garis Warna Sisi Kiri Tiket -->
                    <div class="w-full sm:w-2.5 {{ $isSoldOut ? 'bg-slate-400' : 'bg-blue-600' }} shrink-0"></div>

                    <!-- Bagian Utama Tiket (Kiri) -->
                    <div class="flex-1 p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] font-extrabold uppercase tracking-widest {{ $isSoldOut ? 'text-slate-400' : 'text-blue-600' }}">
                                    OFFICIAL E-TICKET PASS
                                </span>
                                @if($isSoldOut)
                                    <span class="bg-red-100 text-red-700 text-[10px] font-extrabold px-2 py-0.5 rounded">HABIS</span>
                                @else
                                    <span class="bg-green-50 text-green-700 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                                        Sisa {{ $tier->available_stock }} tiket
                                    </span>
                                @endif
                            </div>

                            <h3 class="text-lg font-extrabold text-slate-900 mt-1">{{ $tier->name }}</h3>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $concert->title }} • {{ $concert->city }}</p>
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-baseline justify-between">
                            <div>
                                <span class="block text-[10px] uppercase tracking-wider text-slate-400">Harga Satuan</span>
                                <span class="text-xl font-black {{ $isSoldOut ? 'text-slate-500' : 'text-slate-900' }}">
                                    Rp {{ number_format($tier->price, 0, ',', '.') }}
                                </span>
                            </div>
                            <span class="text-[11px] font-mono text-slate-400">MAX 4 / ORDER</span>
                        </div>
                    </div>

                    <!-- Garis Sobekan Tiket + Lekukan Setengah Lingkaran (Desktop) -->
                    <div class="relative hidden sm:flex flex-col items-center justify-between py-2">
                        <div class="w-5 h-5 rounded-full bg-slate-50 border border-slate-200 -mt-4"></div>
                        <div class="flex-1 border-l-2 border-dashed border-slate-200 my-1"></div>
                        <div class="w-5 h-5 rounded-full bg-slate-50 border border-slate-200 -mb-4"></div>
                    </div>

                    <!-- Garis Sobekan Horizontal (Mobile) -->
                    <div class="sm:hidden border-t-2 border-dashed border-slate-200 mx-4"></div>

                    <!-- Bagian Stub / Potongan Kanan Tiket (Pemilih Jumlah) -->
                    <div class="sm:w-44 bg-slate-50/70 p-4 flex flex-row sm:flex-col items-center justify-between sm:justify-center gap-2 shrink-0">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Jumlah Tiket</span>

                        @if($isSoldOut)
                            <span class="px-4 py-2 rounded-lg bg-slate-200 text-slate-500 text-xs font-extrabold uppercase tracking-wider">
                                Sold Out
                            </span>
                        @else
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="updateQty({{ $tier->id }}, -1, {{ $tier->available_stock }})"
                                        class="w-8 h-8 rounded-lg border border-slate-300 bg-white hover:bg-blue-50 hover:border-blue-500 font-bold text-slate-700 transition">
                                    -
                                </button>
                                <input type="number" id="qty-{{ $tier->id }}" name="tiers[{{ $tier->id }}]" value="0" min="0" max="{{ min(4, $tier->available_stock) }}"
                                       data-price="{{ $tier->price }}" readonly
                                       class="ticket-qty w-11 text-center border border-slate-200 rounded-lg py-1 text-sm font-extrabold text-slate-900 bg-white">
                                <button type="button" onclick="updateQty({{ $tier->id }}, 1, {{ $tier->available_stock }})"
                                        class="w-8 h-8 rounded-lg border border-slate-300 bg-white hover:bg-blue-50 hover:border-blue-500 font-bold text-slate-700 transition">
                                    +
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Kolom Kanan: Ringkasan Total -->
        <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm sticky top-20">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Ringkasan Pesanan</h2>
            <div class="py-4 flex items-center justify-between">
                <span class="text-sm text-slate-600">Total Pembayaran</span>
                <strong id="total-price" class="text-xl font-extrabold text-blue-600">Rp 0</strong>
            </div>
            <button type="submit" id="btn-lanjut" disabled
                    class="w-full bg-blue-600 disabled:bg-slate-300 disabled:cursor-not-allowed hover:bg-blue-700 text-white font-semibold py-3 rounded-lg text-sm transition">
                Lanjut Checkout
            </button>
            <p class="text-[11px] text-slate-400 text-center mt-2">Maksimal 4 tiket per kategori dalam satu pesanan.</p>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    function updateQty(tierId, delta, stock) {
        const input = document.getElementById('qty-' + tierId);
        const maxAllowed = Math.min(4, stock);
        let val = parseInt(input.value || 0) + delta;
        if (val < 0) val = 0;
        if (val > maxAllowed) val = maxAllowed;
        input.value = val;
        recalculateTotal();
    }

    function recalculateTotal() {
        let total = 0;
        let totalTickets = 0;
        document.querySelectorAll('.ticket-qty').forEach(el => {
            const qty = parseInt(el.value || 0);
            const price = parseFloat(el.dataset.price || 0);
            total += qty * price;
            totalTickets += qty;
        });
        document.getElementById('total-price').textContent = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('btn-lanjut').disabled = totalTickets === 0;
    }
</script>
@endpush
