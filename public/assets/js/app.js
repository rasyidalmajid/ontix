document.addEventListener('DOMContentLoaded', () => {
    // 1. LOGIKA KATALOG & FILTER PENCARIAN (index.html)
    const searchInput = document.getElementById('search-input');
    const cityFilter = document.getElementById('city-filter');

    if (searchInput && cityFilter) {
        const filterEvents = () => {
            const keyword = searchInput.value.toLowerCase();
            const city = cityFilter.value;
            document.querySelectorAll('.event-card').forEach(card => {
                const title = card.querySelector('.event-title').textContent.toLowerCase();
                const cardCity = card.dataset.city;
                const matchText = title.includes(keyword);
                const matchCity = city === '' || cardCity === city;
                card.style.display = (matchText && matchCity) ? 'block' : 'none';
            });
        };
        searchInput.addEventListener('input', filterEvents);
        cityFilter.addEventListener('change', filterEvents);
    }

    // 2. LOGIKA CHECKOUT & PENGUNCIAN KUOTA 15 MENIT (event-detail.html)
    const checkoutForm = document.getElementById('checkout-form');
    const qtyInputs = document.querySelectorAll('.ticket-qty');
    const totalPriceEl = document.getElementById('total-price');
    let currentTotal = 0;
    let selectedSummary = [];

    if (qtyInputs.length > 0) {
        const calculateTotal = () => {
            currentTotal = 0;
            selectedSummary = [];
            qtyInputs.forEach(input => {
                const qty = parseInt(input.value) || 0;
                const price = parseInt(input.closest('.ticket-item').dataset.price);
                if (qty > 0) {
                    currentTotal += qty * price;
                    selectedSummary.push(`${input.dataset.name} (${qty}x)`);
                }
            });
            totalPriceEl.textContent = `Rp ${currentTotal.toLocaleString('id-ID')}`;
        };
        qtyInputs.forEach(input => input.addEventListener('change', calculateTotal));
    }

    if (checkoutForm) {
        checkoutForm.addEventListener('submit', (e) => {
            e.preventDefault();
            if (currentTotal === 0) {
                alert('Pilih minimal 1 kategori tiket terlebih dahulu.');
                return;
            }

            // Kunci kuota 15 menit (900 detik) & tampilkan modal pembayaran
            document.getElementById('lock-banner').classList.remove('hidden');
            document.getElementById('modal-total').textContent = `Rp ${currentTotal.toLocaleString('id-ID')}`;
            document.getElementById('payment-modal').classList.remove('hidden');

            let timeLeft = 15 * 60;
            const timerEl = document.getElementById('countdown-timer');
            const countdown = setInterval(() => {
                timeLeft--;
                const mins = String(Math.floor(timeLeft / 60)).padStart(2, '0');
                const secs = String(timeLeft % 60).padStart(2, '0');
                timerEl.textContent = `${mins}:${secs}`;

                if (timeLeft <= 0) {
                    clearInterval(countdown);
                    alert('Waktu pembayaran habis (EXPIRED). Kuota dikembalikan ke stok.');
                    window.location.reload();
                }
            }, 1000);
        });

        // Simulasi Webhook Payment Gateway PAID -> Simpan ke LocalStorage -> Redirect ke E-Ticket
        document.getElementById('btn-simulate-pay')?.addEventListener('click', () => {
            const ticketData = {
                name: document.getElementById('cust-name').value,
                category: selectedSummary.join(', '),
                code: 'TIX-UUID-' + Math.floor(100000 + Math.random() * 900000) + '-HMAC'
            };
            localStorage.setItem('latestTicket', JSON.stringify(ticketData));
            window.location.href = 'my-tickets.html';
        });
    }

    // 3. TAMPILKAN DATA E-TICKET TERBARU (my-tickets.html)
    const displayNameEl = document.getElementById('display-name');
    if (displayNameEl) {
        const saved = JSON.parse(localStorage.getItem('latestTicket'));
        if (saved) {
            displayNameEl.textContent = saved.name;
            document.getElementById('display-category').textContent = saved.category;
            document.querySelector('.ticket-hash strong').textContent = saved.code;
            document.querySelector('.qr-code').src = 
                `https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=${saved.code}`;
        }
    }

    // 4. LOGIKA SCANNER PETUGAS LAPANGAN (scanner.html)
    const btnStartCam = document.getElementById('btn-start-camera');
    const btnValidate = document.getElementById('btn-validate-qr');
    const checkedInCodes = new Set(); // Simulasi database status CHECKED_IN

    if (btnStartCam) {
        btnStartCam.addEventListener('click', async () => {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
                document.getElementById('camera-preview').srcObject = stream;
            } catch (err) {
                alert('Akses kamera ditolak atau perangkat tidak memiliki kamera.');
            }
        });
    }

    if (btnValidate) {
        btnValidate.addEventListener('click', () => {
            const code = document.getElementById('qr-input').value.trim();
            const resultBox = document.getElementById('scan-result');
            const titleEl = document.getElementById('scan-status-title');
            const descEl = document.getElementById('scan-status-desc');

            resultBox.className = 'scan-alert'; // Reset kelas warna

            if (!code || !code.startsWith('TIX-UUID-')) {
                // MERAH: Tidak Valid
                resultBox.classList.add('status-invalid');
                titleEl.textContent = 'TIKET TIDAK VALID (MERAH)';
                descEl.textContent = 'Kode QR tidak ditemukan di database sistem.';
            } else if (checkedInCodes.has(code)) {
                // KUNING: Sudah Dipakai
                resultBox.classList.add('status-used');
                titleEl.textContent = 'SUDAH DIPAKAI (KUNING)';
                descEl.textContent = `Tiket ${code} sudah melakukan check-in sebelumnya.`;
            } else {
                // HIJAU: Valid & Catat Masuk
                checkedInCodes.add(code);
                resultBox.classList.add('status-valid');
                titleEl.textContent = 'AKSES DITERIMA (HIJAU)';
                descEl.textContent = `Tiket ${code} valid. Pengunjung dipersilakan masuk.`;
            }
        });
    }

    // 5. LOGIKA DASHBOARD ORGANIZER & EKSPOR CSV (dashboard.html)
    const btnExport = document.getElementById('btn-export-csv');
    if (btnExport) {
        btnExport.addEventListener('click', () => {
            const rows = document.querySelectorAll('#buyers-table tr');
            let csvContent = 'data:text/csv;charset=utf-8,';
            rows.forEach(row => {
                const cols = Array.from(row.querySelectorAll('th, td')).map(col => col.innerText);
                csvContent += cols.join(',') + '\r\n';
            });
            const encodedUri = encodeURI(csvContent);
            const link = document.createElement('a');
            link.setAttribute('href', encodedUri);
            link.setAttribute('download', 'laporan_peserta_konser.csv');
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });
    }
});