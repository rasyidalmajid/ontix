{{-- @extends('layouts.app')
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
@endsection --}}


@extends('layouts.app')
@section('title', 'Kelola Petugas Scanner - Ontix')
@section('page-title', 'Kelola Petugas Scanner')
@section('page-subtitle', 'Buat akun login khusus petugas gate dan tugaskan ke konser milikmu.')

@section('content')
    @include('admin._nav')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <!-- Kolom Kiri: Form Buat Akun Scanner Baru -->
        <section class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-900 mb-1">Buat Akun Scanner Baru</h2>
            <p class="text-xs text-slate-500 mb-4">Akun ini hanya bisa dipakai untuk login di halaman Gate Scanner.</p>

            @if ($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-3 py-2 rounded-lg text-xs">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.scanners.store') }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Petugas</label>
                    <input type="text" name="name" required placeholder="Contoh: Petugas Gate A"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email Login Scanner</label>
                    <input type="email" name="email" required placeholder="gate1@konser.test"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Password Login</label>
                    <input type="text" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Langsung Tugaskan ke Konser</label>
                    <select name="concert_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="">-- Pilih Konser (Opsional) --</option>
                        @foreach($myConcerts as $c)
                            <option value="{{ $c->id }}">{{ $c->title }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                    + Buat Akun Scanner
                </button>
            </form>
        </section>

        <!-- Kolom Kanan: Daftar Penugasan Per Konser & Daftar Akun Scanner -->
        <div class="lg:col-span-2 space-y-6">
            <section class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                <h2 class="text-base font-bold text-slate-900 mb-3">Penugasan Scanner per Konser</h2>
                <div class="space-y-4">
                    @forelse($myConcerts as $c)
                        <div class="border border-slate-200 rounded-lg p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                <div>
                                    <h3 class="font-bold text-slate-900 text-sm">{{ $c->title }}</h3>
                                    <p class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($c->event_date)->format('d M Y H:i') }} WIB</p>
                                </div>
                                <form action="{{ route('admin.events.scanners.add', $c->id) }}" method="POST" class="flex gap-1.5">
                                    @csrf
                                    <select name="email" required class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs bg-white">
                                        <option value="">Pilih akun scanner...</option>
                                        @foreach($scannerUsers as $su)
                                            <option value="{{ $su->email }}">{{ $su->name }} ({{ $su->email }})</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">
                                        Tugaskan
                                    </button>
                                </form>
                            </div>

                            <div class="flex flex-wrap gap-1.5 pt-2 border-t border-slate-100">
                                @forelse($c->scanners as $sc)
                                    <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-xs font-semibold px-2.5 py-1 rounded-md">
                                        {{ $sc->name }} ({{ $sc->email }})
                                        <form action="{{ route('admin.events.scanners.remove', [$c->id, $sc->id]) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 font-bold">&times;</button>
                                        </form>
                                    </span>
                                @empty
                                    <span class="text-xs text-slate-400">Belum ada petugas scanner yang ditugaskan.</span>
                                @endforelse
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Belum ada konser. Buat konser terlebih dahulu di menu Kelola Konser.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
