@extends('layouts.app')
@section('title', 'Tugas Gate Scanner - Ontix')
@section('page-title', 'Gate QR Scanner')
@section('page-subtitle', 'Pilih jadwal konser di bawah ini untuk mulai bertugas memindai tiket di pintu masuk.')

@section('content')
    @include('admin._nav')

    @if($concerts->isEmpty())
        <div class="bg-white border border-slate-200 rounded-xl p-8 text-center shadow-sm">
            <h2 class="text-base font-bold text-slate-900">Belum Ada Tugas Gate Scanner</h2>
            <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                Kamu belum memiliki konser sendiri dan belum ditunjuk oleh penyelenggara lain sebagai petugas scanner.
            </p>
            <a href="{{ route('admin.events') }}" class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2.5 rounded-lg">
                + Buat Konser Pertamamu
            </a>
        </div>
    @else
        <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($concerts as $c)
                @php
                    $isOwner =$c->user_id === auth()->id();
                    $percent =$c->total_tickets > 0 ? round(($c->checked_in_count / $c->total_tickets) * 100) : 0;
                @endphp
                <article class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    <div class="relative aspect-[16/9] bg-slate-800">
                        <img src="{{ $c->banner_url ?? 'https://placehold.co/600x340/1e293b/ffffff?text=' . urlencode($c->title) }}"
                             alt="{{ $c->title }}" class="w-full h-full object-cover">
                        <span class="absolute top-3 left-3 text-[11px] font-bold px-2.5 py-1 rounded-md {{ $isOwner ? 'bg-blue-600 text-white' : 'bg-slate-900/85 text-white' }}">
                            {{ $isOwner ? 'Owner Konser' : 'Petugas Ditugaskan' }}
                        </span>
                    </div>

                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <p class="text-xs font-semibold text-blue-600">
                                {{ \Carbon\Carbon::parse($c->event_date)->translatedFormat('d M Y • H:i') }} WIB • {{ $c->city }}
                            </p>
                            <h2 class="text-base font-bold text-slate-900 mt-1 leading-snug">{{ $c->title }}</h2>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $c->venue }}</p>

                            <!-- Progress Check-In -->
                            <div class="mt-4">
                                <div class="flex justify-between text-[11px] font-semibold text-slate-600 mb-1">
                                    <span>Penonton Masuk</span>
                                    <span>{{ $c->checked_in_count }} / {{ $c->total_tickets }} ({{$percent }}%)</span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                    <div class="bg-green-600 h-2 rounded-full transition-all" style="width: {{ $percent }}%"></div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-100">
                            <a href="{{ route('admin.scanner.duty', $c->id) }}"
                               class="w-full inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2.5 px-4 rounded-lg transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                </svg>
                                Bertugas Scan Tiket
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>
    @endif
@endsection
