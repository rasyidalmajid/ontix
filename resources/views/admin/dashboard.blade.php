@extends('layouts.app')
@section('title', 'Organizer Dashboard - Ontix')
@section('page-title', 'Dashboard Organizer')
@section('page-subtitle', 'Ringkasan penjualan tiket dan kehadiran penonton dari konser milikmu.')

@section('content')
    @include('admin._nav')

    <!-- 3 Kartu KPI -->
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <span class="text-xs font-semibold text-slate-500">Total Pendapatan (PAID)</span>
            <h2 class="text-2xl font-extrabold text-slate-900 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <span class="text-xs font-semibold text-slate-500">Tiket Terjual</span>
            <h2 class="text-2xl font-extrabold text-blue-600 mt-1">{{ $ticketsSold }} / {{ $totalQuota }}</h2>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <span class="text-xs font-semibold text-slate-500">Sudah Check-In Gate</span>
            <h2 class="text-2xl font-extrabold text-green-600 mt-1">{{ $checkedInCount }} Peserta</h2>
        </div>
    </section>

    <!-- Tabel Peserta & Check-In Terbaru -->
    <section class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-3">Daftar Pemegang Tiket & Status Check-In</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-xs text-slate-500 uppercase">
                        <th class="py-3 px-3">Kode Tiket</th>
                        <th class="py-3 px-3">Nama Pemegang</th>
                        <th class="py-3 px-3">Konser & Kategori</th>
                        <th class="py-3 px-3">Status Check-In</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentTickets as $t)
                        <tr>
                            <td class="py-3 px-3 font-mono text-xs text-slate-600">{{ $t->ticket_code }}</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">{{ $t->attendee_name }}</td>
                            <td class="py-3 px-3 text-xs text-slate-600">{{ $t->order->concert->title }} ({{ $t->ticketTier->name }})</td>
                            <td class="py-3 px-3">
                                @if($t->is_checked_in)
                                    <span class="bg-green-100 text-green-800 text-xs font-bold px-2.5 py-0.5 rounded-full">
                                        Masuk ({{ \Carbon\Carbon::parse($t->checked_in_at)->format('H:i') }})
                                    </span>
                                @else
                                    <span class="bg-slate-100 text-slate-600 text-xs font-semibold px-2.5 py-0.5 rounded-full">Belum Masuk</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-xs text-slate-400">Belum ada tiket terjual untuk konsermu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
