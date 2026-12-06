@extends('layouts.app')
@section('title', 'Edit Konser: ' . $concert->title . ' - KonserTix')
@section('page-title', 'Edit Data Konser')
@section('page-subtitle', 'Perbarui detail acara, jadwal, status publikasi, serta harga & kuota kategori tiket.')

@section('content')
    @include('admin._nav')

    <div class="mb-4">
        <a href="{{ route('admin.events') }}" class="text-xs font-semibold text-blue-600 hover:underline">
            &larr; Kembali ke Daftar Konser
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-xs">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
        <form action="{{ route('admin.events.update', $concert->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Konser</label>
                    <input type="text" name="title" value="{{ old('title', $concert->title) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Artis Utama (Headliner)</label>
                    <input type="text" name="headliner" value="{{ old('headliner', $concert->headliner) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi Venue</label>
                    <input type="text" name="venue" value="{{ old('venue', $concert->venue) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kota</label>
                    <input type="text" name="city" value="{{ old('city', $concert->city) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal & Jam Konser</label>
                    <input type="datetime-local" name="event_date"
                           value="{{ old('event_date', \Carbon\Carbon::parse($concert->event_date)->format('Y-m-d\TH:i')) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Status Publikasi</label>
                    <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white focus:border-blue-600 focus:outline-none">
                        <option value="published" {{ old('status', $concert->status) === 'published' ? 'selected' : '' }}>Published (Tampil di Katalog)</option>
                        <option value="draft" {{ old('status', $concert->status) === 'draft' ? 'selected' : '' }}>Draft (Sembunyikan Sementara)</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">URL Gambar Banner (Opsional)</label>
                    <input type="url" name="banner_url" value="{{ old('banner_url', $concert->banner_url) }}" placeholder="https://..."
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Konser</label>
                <textarea name="description" rows="3" required
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none">{{ old('description', $concert->description) }}</textarea>
            </div>

            <!-- Edit & Tambah Kategori Tiket -->
            <div class="border-t border-slate-200 pt-4">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Kategori Tiket</h2>
                        <p class="text-[11px] text-slate-500">Kuota tidak dapat dikurangi di bawah jumlah tiket yang sudah terjual.</p>
                    </div>
                    <button type="button" onclick="addTierRow()"
                            class="bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                        + Tambah Kategori
                    </button>
                </div>

                <div id="tiers-wrapper" class="space-y-2.5">
                    @foreach($concert->ticketTiers as $idx => $tier)
                        @php $sold = max(0, $tier->quota - $tier->available_stock); @endphp
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center bg-slate-50 p-3 rounded-lg border border-slate-200">
                            <input type="hidden" name="tiers[{{ $idx }}][id]" value="{{ $tier->id }}">
                            <div class="sm:col-span-5">
                                <label class="block text-[10px] font-bold uppercase text-slate-400 mb-0.5">Nama Kategori</label>
                                <input type="text" name="tiers[{{ $idx }}][name]" value="{{ $tier->name }}" required
                                       class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                            </div>
                            <div class="sm:col-span-4">
                                <label class="block text-[10px] font-bold uppercase text-slate-400 mb-0.5">Harga (Rp)</label>
                                <input type="number" name="tiers[{{ $idx }}][price]" value="{{ (int) $tier->price }}" min="0" required
                                       class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                            </div>
                            <div class="sm:col-span-3">
                                <label class="block text-[10px] font-bold uppercase text-slate-400 mb-0.5">
                                    Total Kuota (Terjual: {{ $sold }})
                                </label>
                                <input type="number" name="tiers[{{ $idx }}][quota]" value="{{ $tier->quota }}" min="{{ max(1, $sold) }}" required
                                       class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.events') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-semibold">
                    Batal
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg text-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </section>
@endsection

@push('scripts')
<script>
    let tierIndex = {{ $concert->ticketTiers->count() }};

    function addTierRow() {
        const wrapper = document.getElementById('tiers-wrapper');
        const row = document.createElement('div');
        row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center bg-blue-50/50 p-3 rounded-lg border border-blue-200';
        row.innerHTML = `
            <div class="sm:col-span-5">
                <label class="block text-[10px] font-bold uppercase text-blue-600 mb-0.5">Nama Kategori Baru</label>
                <input type="text" name="tiers[${tierIndex}][name]" required placeholder="Contoh: VIP Seated"
                       class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
            </div>
            <div class="sm:col-span-4">
                <label class="block text-[10px] font-bold uppercase text-blue-600 mb-0.5">Harga (Rp)</label>
                <input type="number" name="tiers[${tierIndex}][price]" min="0" required placeholder="250000"
                       class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
            </div>
            <div class="sm:col-span-3">
                <label class="block text-[10px] font-bold uppercase text-blue-600 mb-0.5">Kuota Awal</label>
                <input type="number" name="tiers[${tierIndex}][quota]" min="1" required placeholder="100"
                       class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
            </div>
        `;
        wrapper.appendChild(row);
        tierIndex++;
    }
</script>
@endpush
