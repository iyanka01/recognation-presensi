let currentTipe     = null;
let isProcessing    = false;
let lastSuccessAt   = 0;

// ===== PROSES ABSENSI =====
function mintaAlasanPulangAwal(message) {
    const dialog = document.getElementById('early-checkout');
    const alasan = document.getElementById('early-checkout-reason');
    document.getElementById('early-checkout-time').textContent = message;
    alasan.value = '';
    dialog.returnValue = '';
    return new Promise(resolve => {
        dialog.addEventListener('close', () => resolve(dialog.returnValue === 'simpan' ? alasan.value.trim() : ''), { once: true });
        dialog.showModal();
    });
}

async function doAbsen(alasanPulangAwal = null) {
    if (isProcessing) return;
    isProcessing = true;

    // Ambil koordinat GPS (gunakan currentLat/currentLng yang sudah aktif di peta atau fallback)
    let lat = currentLat;
    let lng = currentLng;
    if (!lat || !lng) {
        if (navigator.geolocation) {
            try {
                const pos = await new Promise((resolve, reject) => {
                    navigator.geolocation.getCurrentPosition(resolve, reject, { timeout: 4000, enableHighAccuracy: true });
                });
                lat = pos.coords.latitude;
                lng = pos.coords.longitude;
            } catch (e) {
                console.warn('GPS dashboard error:', e);
            }
        }
    }

    try {
        const res  = await fetch(ABSEN_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            body: JSON.stringify({
                tipe: currentTipe,
                latitude: lat,
                longitude: lng,
                alasan_pulang_awal: alasanPulangAwal
            })
        });

        let data;
        try {
            data = await res.json();
        } catch(jsonErr) {
            data = { success: false, message: 'Server merespons status ' + res.status + ' (' + res.statusText + ')' };
        }

        if (data.perlu_alasan_pulang_awal) {
            const alasan = await mintaAlasanPulangAwal(data.message);
            if (alasan) {
                isProcessing = false;
                await doAbsen(alasan);
            } else {
                closeCamera();
            }
            return;
        }

        if (data.success) {
            // Putar audio terimakasih
            playAudioTerimakasih();

            // Tampilkan popup notifikasi sukses besar
            showSuccessPopup(data);

            // Tutup kamera scan langsung
            closeCamera();

            // Beri jeda 2.2 detik agar suara selesai & popup terbaca lalu refresh ke halaman awal
            setTimeout(() => {
                location.reload();
            }, 2200);
        } else {
            showFaceResult(data);
            setTimeout(() => { isProcessing = false; }, 3500);
        }
    } catch(e) {
        console.error('Absen fetch error:', e);
        showFaceResult({ success: false, message: e.message || 'Koneksi gagal, silakan coba lagi.' });
        setTimeout(() => { isProcessing = false; }, 3500);
    }
}
