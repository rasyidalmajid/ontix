@extends('layouts.app')
@section('title', 'Data Transaksi - Ontix')
@section('page-title', 'Data Transaksi')
@section('page-subtitle', 'Riwayat pembelian tiket untuk konser yang kamu selenggarakan.')

@section('content')
    @include('admin._nav')

    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-200 text-xs text-slate-500 uppercase">
                    <th class="py-3 px-3">Invoice</th>
                    <th class="py-3 px-3">Pemesan</th>
                    <th class="py-3 px-3">Konser</th>
                    <th class="py-3 px-3">Metode</th>
                    <th class="py-3 px-3">Total</th>
                    <th class="py-3 px-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($orders as $order)
                    <tr>
                        <td class="py-3 px-3 font-mono text-xs font-bold text-slate-800">{{ $order->invoice_number }}</td>
                        <td class="py-3 px-3">
                            <p class="font-semibold text-slate-900 text-xs">{{ $order->customer_name }}</p>
                            <p class="text-[11px] text-slate-500">{{ $order->customer_email }}</p>
                        </td>
                        <td class="py-3 px-3 text-xs text-slate-600">{{ $order->concert->title }}</td>
                        <td class="py-3 px-3 text-xs text-slate-600">{{ $order->payment_method ?? '-' }}</td>
                        <td class="py-3 px-3 text-xs font-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td class="py-3 px-3">
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full {{ $order->payment_status === 'PAID' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $order->payment_status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-6 text-center text-xs text-slate-400">Belum ada transaksi masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
