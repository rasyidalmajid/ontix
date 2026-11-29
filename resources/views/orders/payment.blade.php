@extends('layouts.app')
@section('title', 'Pembayaran Dummy - Ontix')

@section('content')
    <div class="max-w-lg mx-auto bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
        <div class="text-center border-b border-slate-100 pb-4">
            <span class="inline-block bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1 rounded-full">
                {{ $order->payment_status }}
            </span>
            <h1 class="text-xl font-extrabold text-slate-900 mt-2">Pembayaran Pesanan</h1>
            <p class="text-xs text-slate-500 mt-1">No. Invoice: <strong class="text-slate-800">{{ $order->invoice_number }}</strong></p>
        </div>

        <div class="py-4 border-b border-slate-100 flex justify-between items-center">
            <span class="text-sm text-slate-600">Total Tagihan</span>
            <span class="text-2xl font-extrabold text-blue-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
        </div>

        <form action="{{ route('orders.pay', $order->invoice_number) }}" method="POST" class="mt-5 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih Metode Pembayaran Dummy</label>
                <div class="space-y-2.5">
                    <label class="flex items-center justify-between border border-slate-200 rounded-lg p-3.5 cursor-pointer hover:border-blue-500">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="payment_method" value="QRIS Dummy" checked class="text-blue-600">
                            <div>
                                <p class="text-sm font-bold text-slate-900">QRIS (Simulasi Instan)</p>
                                <p class="text-xs text-slate-500">Otomatis terverifikasi saat tombol konfirmasi diklik</p>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded">QRIS</span>
                    </label>

                    <label class="flex items-center justify-between border border-slate-200 rounded-lg p-3.5 cursor-pointer hover:border-blue-500">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="payment_method" value="Transfer BCA Dummy" class="text-blue-600">
                            <div>
                                <p class="text-sm font-bold text-slate-900">Virtual Account BCA (Dummy)</p>
                                <p class="text-xs text-slate-500">No. VA Simulasi: 880108123456789</p>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-slate-700 bg-slate-100 px-2 py-1 rounded">BCA</span>
                    </label>
                </div>
            </div>

            <div class="bg-slate-50 border border-dashed border-slate-300 rounded-xl p-4 text-center">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data={{ $order->invoice_number }}"
                     alt="Dummy QRIS" class="mx-auto rounded">
                <p class="text-[11px] text-slate-500 mt-2">Mode Simulasi Tugas Kuliah: Klik tombol di bawah untuk melunasi pembayaran.</p>
            </div>

            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg text-sm shadow-sm transition">
                Simulasi Bayar Lunas Sekarang
            </button>
        </form>
    </div>
@endsection
