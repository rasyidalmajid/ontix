{{-- resources/views/orders/eticket.blade.php --}}
@extends('layouts.app')
@section('title', 'E-Ticket ' . $order->invoice_number . ' - Ontix')

@section('content')
    <div class="max-w-xl mx-auto">
        <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6 flex items-center justify-between no-print">
            <div>
                <h1 class="text-base font-bold text-green-900">Pembayaran Berhasil! E-Ticket Aktif</h1>
                <p class="text-xs text-green-700">Invoice: {{ $order->invoice_number }} • Tunjukkan QR Code di pintu masuk.</p>
            </div>
            <button type="button" onclick="window.print()"
                    class="bg-white border border-green-300 hover:bg-green-100 text-green-800 text-xs font-bold px-3.5 py-2 rounded-lg transition">
                Cetak / PDF
            </button>
        </div>

        <div class="space-y-6">
            @foreach($order->tickets as $ticket)
                <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                    <div class="bg-blue-600 text-white p-5 flex items-start justify-between gap-4">
                        <div>
                            <span class="inline-block text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded {{ $ticket->is_checked_in ? 'bg-slate-800 text-slate-200' : 'bg-green-500 text-white' }}">
                                {{ $ticket->is_checked_in ? 'SUDAH DIPAKAI' : 'BELUM DIPAKAI / AKTIF' }}
                            </span>
                            <h2 class="text-lg font-extrabold mt-2">{{ $order->concert->title }}</h2>
                            <p class="text-xs text-blue-100 mt-0.5">
                                {{ \Carbon\Carbon::parse($order->concert->event_date)->translatedFormat('d M Y • H:i') }} WIB • {{ $order->concert->venue }}
                            </p>
                        </div>
                    </div>

                    <div class="p-6 text-center">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ $ticket->ticket_code }}"
                             alt="QR Ticket" class="mx-auto border border-slate-200 p-2 rounded-xl">
                        <p class="mt-3 text-xs text-slate-500">Kode Tiket:</p>
                        <code class="text-xs font-bold text-slate-900 bg-slate-100 px-2.5 py-1 rounded mt-1 inline-block">{{ $ticket->ticket_code }}</code>

                        <div class="border-t-2 border-dashed border-slate-200 my-5"></div>

                        <div class="grid grid-cols-2 gap-4 text-left text-xs">
                            <div>
                                <span class="text-slate-400 block">Nama Pemegang Tiket</span>
                                <strong class="text-slate-900 text-sm">{{ $ticket->attendee_name }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Kategori Tiket</span>
                                <strong class="text-blue-600 text-sm">{{ $ticket->ticketTier->name }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
