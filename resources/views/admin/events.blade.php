@extends('layouts.app')
@section('title', 'Kelola Konser - Ontix')
@section('page-title', 'Kelola Konser & Petugas')
@section('page-subtitle', 'Buat konser baru untuk menjual tiket dan tunjuk petugas scanner via email.')

@section('content')
    @include('admin._nav')

    <!-- Form Tambah Konser Baru -->
    <section class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm mb-6">
        <h2 class="text-base font-bold text-slate-900 mb-4">Buat Konser Baru</h2>
        <form action="{{ route('admin.events.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Konser</label>
                    <input type="text" name="title" required placeholder="Masukkan judul konser"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Artis Utama (Headliner)</label>
                    <input type="text" name="headliner" required placeholder="Masukkan artis utama"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi Venue</label>
                    <input type="text" name="venue" required placeholder="Masukkan lokasi venue"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kota</label>
                    <input type="text" name="city" required placeholder="Masukkan nama kota"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal & Jam Konser</label>
                    <input type="datetime-local" name="event_date" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">URL Gambar Banner (Opsional)</label>
                    <input type="url" name="banner_url" placeholder="https://..."
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Konser</label>
                <textarea name="description" rows="2" required placeholder="Deskripsi singkat acara..."
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>

            <!-- Input 2 Kategori Tiket Awal -->
            <div class="border-t border-slate-100 pt-4">
                <p class="text-xs font-bold text-slate-700 mb-2">Kategori Tiket Awal</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-2">
                    <input type="text" name="tiers[0][name]" value="VIP Standing" required placeholder="Nama Kategori" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <input type="number" name="tiers[0][price]" value="350000" required placeholder="Harga (Rp)" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <input type="number" name="tiers[0][quota]" value="100" required placeholder="Kuota" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <input type="text" name="tiers[1][name]" value="Festival Reguler" required placeholder="Nama Kategori" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <input type="number" name="tiers[1][price]" value="150000" required placeholder="Harga (Rp)" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <input type="number" name="tiers[1][quota]" value="300" required placeholder="Kuota" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg text-sm transition">
                Publikasikan Konser
            </button>
        </form>
    </section>

    <!-- Daftar Konser Milik User -->
    <section class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-200 text-xs text-slate-500 uppercase">
                    <th class="py-3 px-3">Konser & Headliner</th>
                    <th class="py-3 px-3">Jadwal & Kota</th>
                    <th class="py-3 px-3">Sisa Stok</th>
                    <th class="py-3 px-3">Petugas Scanner</th>
                    <th class="py-3 px-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($concerts as $c)
                    <tr>
                        <td class="py-3 px-3">
                            <p class="font-bold text-slate-900">{{ $c->title }}</p>
                            <p class="text-xs text-slate-500">{{ $c->headliner }}</p>
                        </td>
                        <td class="py-3 px-3 text-xs text-slate-600">
                            {{ \Carbon\Carbon::parse($c->event_date)->format('d M Y H:i') }} • {{ $c->city }}
                        </td>
                        <td class="py-3 px-3 text-xs font-semibold">
                            {{ $c->ticketTiers->sum('available_stock') }} / {{ $c->ticketTiers->sum('quota') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-xs text-slate-400">Kamu belum membuat konser. Silakan isi form di atas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
