@extends('layouts.app')
@section('title', 'Bertugas: ' . $selectedConcert->title . ' - Ontix')
@section('page-title', 'Bertugas Gate Scanner')
@section('page-subtitle', $selectedConcert->title . ' • ' . $selectedConcert->venue)

@section('content')
    <div class="max-w-lg mx-auto space-y-4">
        <!-- Header Info Konser & Tombol Kembali -->
        <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm flex items-center justify-between gap-3">
            <div>
                <a href="{{ route('admin.scanner') }}" class="text-xs font-semibold text-blue-600 hover:underline">
                    &larr; Ganti Konser / Kembali
                </a>
                <h1 class="text-base font-extrabold text-slate-900 mt-0.5">{{ $selectedConcert->title }}</h1>
                <p class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($selectedConcert->event_date)->translatedFormat('d M Y • H:i') }} WIB</p>
            </div>
            <div class="text-right">
                <span class="block text-[11px] text-slate-400">Hadir</span>
                <span class="inline-block bg-blue-50 text-blue-700 text-xs font-extrabold px-3 py-1.5 rounded-lg">
                    <span id="checked-in-counter">{{ $checkedInCount }}</span> / {{ $totalTickets }}
                </span>
            </div>
        </div>

        <!-- Kamera Scanner dengan Overlay Jeda -->
        <div class="relative bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
            <div id="reader" class="w-full rounded-lg overflow-hidden bg-slate-900"></div>

            <!-- Overlay saat Scanner dijeda setelah berhasil scan -->
            <div id="pause-overlay" class="hidden absolute inset-4 bg-slate-900/85 backdrop-blur-xs rounded-lg flex flex-col items-center justify-center text-white p-4 text-center">
                <p class="text-sm font-bold">Pemindaian Dijeda Sementara</p>
                <p id="cooldown-text" class="text-xs text-slate-300 mt-1">Siap memindai lagi dalam 3 detik...</p>
                <button type="button" onclick="resumeScanner()"
                        class="mt-3 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-4 py-2 rounded-lg transition">
                    Scan Tiket Berikutnya Sekarang
                </button>
            </div>
        </div>

        <!-- Kotak Hasil Scan (Hijau / Kuning / Merah) -->
        <div id="scan-result" class="hidden rounded-xl p-5 text-center shadow-sm transition">
            <h2 id="scan-status-title" class="text-lg font-extrabold">STATUS</h2>
            <p id="scan-status-desc" class="text-sm mt-1">Keterangan detail tiket.</p>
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
    </div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    const activeConcertId = {{ $selectedConcert->id }};
    let isScanLocked = false;
    let cooldownTimer = null;

    function pauseScanner(seconds = 3) {
        isScanLocked = true;
        const overlay = document.getElementById('pause-overlay');
        const textEl = document.getElementById('cooldown-text');
        overlay.classList.remove('hidden');

        let remaining = seconds;
        textEl.textContent = `Otomatis siap kembali dalam ${remaining} detik...`;

        clearInterval(cooldownTimer);
        cooldownTimer = setInterval(() => {
            remaining--;
            if (remaining <= 0) {
                resumeScanner();
            } else {
                textEl.textContent = `Otomatis siap kembali dalam ${remaining} detik...`;
            }
        }, 1000);
    }

    function resumeScanner() {
        clearInterval(cooldownTimer);
        isScanLocked = false;
        document.getElementById('pause-overlay').classList.add('hidden');
        document.getElementById('qr-input').value = '';
    }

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
        if (isScanLocked && codeOverride !== null) return;

        const code = (codeOverride || document.getElementById('qr-input').value).trim();
        if (!code) return;

        // Langsung kunci kamera sebelum request dikirim agar tidak terjadi double-request
        pauseScanner(3);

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

            if (data.checked_in_count !== undefined) {
                document.getElementById('checked-in-counter').textContent = data.checked_in_count;
            }
        } catch (err) {
            showResult('INVALID', 'ERROR KONEKSI', 'Gagal menghubungi server validasi.');
        }
    }

    const html5QrCode = new Html5Qrcode("reader");
    html5QrCode.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: { width: 220, height: 220 } },
        (decodedText) => {
            if (isScanLocked) return;
            document.getElementById('qr-input').value = decodedText;
            verifyTicket(decodedText);
        }
    ).catch(() => {
        document.getElementById('reader').innerHTML = '<p class="text-xs text-slate-400 p-6 text-center">Kamera tidak terdeteksi. Gunakan kolom input manual di bawah.</p>';
    });
</script>
@endpush
