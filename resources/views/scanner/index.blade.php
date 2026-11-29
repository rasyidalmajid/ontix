@extends('layouts.app')
@section('title', 'Gate QR Scanner - Ontix')
@section('page-title', 'Gate QR Scanner')
@section('page-subtitle', 'Pilih konser yang kamu jaga lalu pindai QR Code tiket pengunjung.')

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
        <div class="max-w-lg mx-auto space-y-4">
            <!-- Dropdown Pilih Konser yang Dijaga -->
            <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                <form action="{{ route('admin.scanner') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex-1">
                        <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Konser Aktif yang Dijaga:</label>
                        <select name="concert_id" onchange="this.form.submit()"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-900 bg-slate-50">
                            @foreach($concerts as $c)
                                <option value="{{ $c->id }}" {{ $selectedConcert?->id === $c->id ? 'selected' : '' }}>
                                    {{ $c->title }} ({{ $c->user_id === auth()->id() ? 'Milik Sendiri' : 'Ditugaskan' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:text-right">
                        <span class="block text-[11px] text-slate-400">Kehadiran Gate</span>
                        <span class="inline-block bg-blue-50 text-blue-700 text-xs font-extrabold px-3 py-1.5 rounded-lg mt-0.5">
                            {{ $checkedInCount }} / {{ $totalTickets }} Masuk
                        </span>
                    </div>
                </form>
            </div>

            <!-- Kamera Scanner -->
            <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                <div id="reader" class="w-full rounded-lg overflow-hidden bg-slate-900"></div>
            </div>

            <!-- Input Kode Manual -->
            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                <h2 class="text-sm font-bold text-slate-900">Input Kode Tiket Manual</h2>
                <div class="mt-2.5 flex gap-2">
                    <input type="text" id="qr-input" placeholder="Masukkan UUID tiket..."
                           class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono focus:border-blue-600 focus:outline-none">
                    <button type="button" onclick="verifyTicket()"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg text-sm transition">
                        Validasi
                    </button>
                </div>
            </div>

            <!-- Kotak Hasil Scan -->
            <div id="scan-result" class="hidden rounded-xl p-5 text-center shadow-sm transition">
                <h2 id="scan-status-title" class="text-lg font-extrabold">STATUS</h2>
                <p id="scan-status-desc" class="text-sm mt-1">Keterangan detail tiket.</p>
            </div>
        </div>
    @endif
@endsection

@if($concerts->isNotEmpty())
@push('scripts')
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    const activeConcertId = {{ $selectedConcert->id }};

    function showResult(status, title, message) {
        const box = document.getElementById('scan-result');
        box.className = 'rounded-xl p-5 text-center shadow-sm ';
        if (status === 'VALID') {
            box.className += 'bg-green-600 text-white';
        } else if (status === 'ALREADY_USED') {
            box.className += 'bg-yellow-400 text-slate-950';
        } else {
            box.className += 'bg-red-600 text-white';
        }

        document.getElementById('scan-status-title').textContent = title;
        document.getElementById('scan-status-desc').textContent = message;
        box.classList.remove('hidden');
    }

    async function verifyTicket(codeOverride = null) {
        const code = (codeOverride || document.getElementById('qr-input').value).trim();
        if (!code) return;

        try {
            const response = await fetch("{{ route('admin.scanner.verify') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    concert_id: activeConcertId,
                    ticket_code: code
                })
            });
            const data = await response.json();
            showResult(data.status, data.title, data.message);
        } catch (err) {
            showResult('INVALID', 'ERROR KONEKSI', 'Gagal menghubungi server validasi.');
        }
    }

    const html5QrCode = new Html5Qrcode("reader");
    html5QrCode.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: { width: 220, height: 220 } },
        (decodedText) => {
            document.getElementById('qr-input').value = decodedText;
            verifyTicket(decodedText);
        }
    ).catch(() => {
        document.getElementById('reader').innerHTML = '<p class="text-xs text-slate-400 p-6 text-center">Kamera tidak terdeteksi. Gunakan kolom input manual di bawah.</p>';
    });
</script>
@endpush
@endif
