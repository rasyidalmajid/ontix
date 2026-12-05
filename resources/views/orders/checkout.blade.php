@extends('layouts.app')
@section('title', 'Checkout Tiket - Ontix')

@section('content')
    <h1 class="text-2xl font-extrabold text-slate-900 mb-6">Checkout & Data Pemesan</h1>

    <form action="{{ route('orders.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        @csrf
        <input type="hidden" name="concert_id" value="{{ $concert->id }}">

        <!-- Kolom Kiri: Form Pemesan -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm space-y-4">
                <h2 class="text-lg font-bold text-slate-900">1. Data Pemesan</h2>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required
                           placeholder="Masukkan nama lengkap pemesan"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Email (Untuk E-Ticket & Cek Pesanan)</label>
                    <input type="email" name="customer_email" value="{{ old('customer_email', auth()->user()->email ?? '') }}" required
                           placeholder="Masukkan alamat email aktif"
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900">2. Nama Pemegang Tiket</h2>
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-blue-600 cursor-pointer">
                        <input type="checkbox" id="same-as-buyer" class="rounded border-slate-300">
                        Samakan dengan nama pemesan
                    </label>
                </div>

                @foreach($selectedItems as $index => $item)
                    <input type="hidden" name="items[{{ $index }}][ticket_tier_id]" value="{{ $item['tier']->id }}">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Tiket #{{ $index + 1 }} — {{ $item['tier']->name }}
                        </label>
                        <input type="text" name="items[{{ $index }}][attendee_name]" required
                               placeholder="Nama pemilik tiket yang akan masuk gate"
                               class="attendee-input w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Kolom Kanan: Ringkasan -->
        <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm space-y-4">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Detail Konser & Tagihan</h2>
            <div>
                <p class="font-bold text-slate-900 text-sm">{{ $concert->title }}</p>
                <p class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($concert->event_date)->translatedFormat('d M Y • H:i') }} WIB</p>
            </div>

            <div class="border-t border-slate-100 pt-3 space-y-2 text-sm">
                @foreach($summaryLines as $line)
                    <div class="flex justify-between text-slate-600">
                        <span>{{ $line['name'] }} ({{ $line['qty'] }}x)</span>
                        <span class="font-medium">Rp {{ number_format($line['subtotal'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="border-t border-slate-200 pt-3 flex justify-between items-center">
                <span class="font-bold text-slate-900">Total Bayar</span>
                <span class="text-xl font-extrabold text-blue-600">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg text-sm transition">
                Buat Pesanan & Bayar
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.getElementById('same-as-buyer').addEventListener('change', function () {
        const buyerName = document.getElementById('customer_name').value;
        document.querySelectorAll('.attendee-input').forEach(input => {
            input.value = this.checked ? buyerName : '';
        });
    });
</script>
@endpush
