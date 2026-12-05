@extends('layouts.app')
@section('title', 'Cek Pesanan - Ontix')

@section('content')
    <div class="max-w-md mx-auto bg-white border border-slate-200 rounded-xl p-6 shadow-sm mt-4">
        <h1 class="text-xl font-extrabold text-slate-900">Cek Status Pesanan</h1>
        <p class="text-xs text-slate-500 mt-1">Masukkan nomor invoice dan email yang digunakan saat membeli tiket.</p>

        <form action="{{ route('orders.track.search') }}" method="POST" class="mt-5 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Invoice</label>
                <input type="text" name="invoice_number" required placeholder="Contoh: INV-20261126-DEMO01"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm uppercase focus:border-blue-600 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email Pemesan</label>
                <input type="email" name="customer_email" required placeholder="Masukkan email yang digunakan saat membeli tiket"
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                Cari E-Ticket Saya
            </button>
        </form>
    </div>
@endsection
