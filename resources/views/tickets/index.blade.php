{{-- resources/views/tickets/index.blade.php (Dari my-tickets.html) --}}
@extends('layouts.app')
@section('title', 'Tiket Saya - Ontix')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-slate-900">Riwayat Tiket Saya</h1>
        <p class="text-sm text-slate-500">Daftar seluruh pesanan dan E-Ticket yang terhubung dengan akun Anda.</p>
    </div>

    <div class="space-y-4">
        @forelse($orders as $order)
            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-slate-500">{{ $order->invoice_number }}</span>
                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full {{ $order->payment_status === 'PAID' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $order->payment_status }}
                        </span>
                    </div>
                    <h2 class="text-base font-bold text-slate-900 mt-1">{{ $order->concert->title }}</h2>
                    <p class="text-xs text-slate-500">
                        {{ \Carbon\Carbon::parse($order->concert->event_date)->translatedFormat('d M Y • H:i') }} WIB • Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </p>
                </div>

                <div>
                    @if($order->payment_status === 'PAID')
                        <a href="{{ route('orders.eticket', $order->invoice_number) }}"
                           class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2.5 rounded-lg transition">
                            Lihat E-Ticket
                        </a>
                    @else
                        <a href="{{ route('orders.payment', $order->invoice_number) }}"
                           class="inline-block bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold px-4 py-2.5 rounded-lg transition">
                            Selesaikan Pembayaran
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white border border-slate-200 rounded-xl p-8 text-center text-sm text-slate-500">
                Belum ada riwayat pesanan. <a href="{{ route('home') }}" class="text-blue-600 font-semibold underline">Cari konser sekarang</a>.
            </div>
        @endforelse
    </div>
@endsection
