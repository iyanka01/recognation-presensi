function showLockedPopup() {
    const p = document.getElementById('modal-locked-popup');
    if (p) p.classList.remove('hidden');
}

function closeLockedPopup() {
    const p = document.getElementById('modal-locked-popup');
    if (p) p.classList.add('hidden');
}

// ===== BUKA MODAL KAMERA =====
async function openModal(tipe) {


    // Cek apakah guru terkunci karena tidak absen pulang di hari sebelumnya
    if (tipe === 'masuk' && IS_LOCKED) {
        showLockedPopup();
        return;
    }

    currentTipe = tipe;

    const modal = document.getElementById('modal-face');
    const icon  = document.getElementById('face-modal-icon');
    const title = document.getElementById('face-modal-title');
    const sub   = document.getElementById('face-modal-subtitle');

    // Jika wajah belum terdaftar — tampilkan panel daftar wajah di dalam modal
    if (!HAS_FACE || !myDescriptor) {
        if (tipe === 'masuk') {
            icon.className = 'w-10 h-10 rounded-xl bg-rose-100 flex items-center justify-center text-rose-600';
            title.textContent = 'Wajah Belum Terdaftar';
        } else {
            icon.className = 'w-10 h-10 rounded-xl bg-rose-100 flex items-center justify-center text-rose-600';
            title.textContent = 'Wajah Belum Terdaftar';
        }
        sub.textContent = 'Silakan daftarkan wajah Anda terlebih dahulu';
        modal.classList.remove('hidden');

        // Sembunyikan loading & camera, tampilkan pesan di face-result
        document.getElementById('face-loading').classList.add('hidden');
        document.getElementById('face-camera-section').classList.add('hidden');

        const box  = document.getElementById('face-result');
        box.className = 'mt-3 rounded-2xl p-5 text-center border bg-rose-50 border-rose-200';
        box.innerHTML = `
            <div class="w-14 h-14 mx-auto mb-3 rounded-full bg-rose-100 flex items-center justify-center">
                <svg class="w-7 h-7 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="font-bold text-rose-700 text-sm mb-1">Wajah Belum Terdaftar</p>
            <p class="text-xs text-rose-500 mb-4 leading-relaxed">Untuk melakukan absensi menggunakan verifikasi wajah, Anda perlu mendaftarkan wajah terlebih dahulu.</p>
            <a href="${FACE_SCAN_URL}"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white text-sm font-bold rounded-xl shadow-md shadow-indigo-200 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Daftar Wajah Sekarang
            </a>`;
        box.classList.remove('hidden');
        return;
    }

    // Cek urutan absensi masuk sebelum pulang
    if (tipe === 'pulang' && !HAS_MASUK) {
        modal.classList.remove('hidden');
        document.getElementById('face-loading').classList.add('hidden');
        document.getElementById('face-camera-section').classList.add('hidden');
        icon.className = 'w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600';
        title.textContent = 'Absen Masuk Belum Tercatat';
        sub.textContent = 'Selesaikan absensi masuk dulu';

        const box = document.getElementById('face-result');
        box.className = 'mt-3 rounded-2xl p-5 text-center border bg-amber-50 border-amber-200';
        box.innerHTML = `
            <div class="w-14 h-14 mx-auto mb-3 rounded-full bg-amber-100 flex items-center justify-center">
                <svg class="w-7 h-7 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="font-bold text-amber-700 text-sm mb-1">Absen Masuk Belum Tercatat</p>
            <p class="text-xs text-amber-600 leading-relaxed">Silakan tap <strong>Jam Masuk</strong> dan lakukan absensi masuk terlebih dahulu sebelum absen pulang.</p>`;
        box.classList.remove('hidden');
        return;
    }

    if (tipe === 'masuk') {
        icon.className  = 'w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600';
        title.textContent = 'Verifikasi Wajah - Absen Masuk';
    } else {
        icon.className  = 'w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600';
        title.textContent = 'Verifikasi Wajah - Absen Pulang';
    }
    sub.textContent = 'Halo ' + CURRENT_GURU + ' — hadapkan wajah Anda';

    document.getElementById('face-result').classList.add('hidden');
    isProcessing  = false;
    lastSuccessAt = 0;
    rejectCooldown = 0;

    modal.classList.remove('hidden');
    showLoading(true);

    try {
        // Muat model AI jika belum
        if (!modelsLoaded) {
            await loadModels();
            modelsLoaded = true;
        }

        // Mulai kamera & Peta GPS
        document.getElementById('face-load-status').textContent = 'Memulai kamera & GPS...';
        document.getElementById('face-load-bar').style.width = '95%';
        await Promise.all([startFaceCamera(), initGuruGPSMap()]);
        showLoading(false);
        setTimeout(() => { if (guruMap) guruMap.invalidateSize(); }, 350);
        startDetectLoop();

    } catch (err) {
        console.error('[openModal] Error:', err);
        document.getElementById('face-load-status').textContent = '❌ Gagal: ' + err.message;
        document.getElementById('face-load-bar').style.width = '100%';
        document.getElementById('face-load-bar').style.background = '#ef4444';
    }
}

// ===== FUNGSI AUDIO TERIMAKASIH =====
function playAudioTerimakasih() {
    try {
        const audio = document.getElementById('audio-terimakasih');
        if (audio) {
            audio.currentTime = 0;
            const playPromise = audio.play();
            if (playPromise !== undefined) {
                playPromise.catch(err => {
                    console.warn('Autoplay audio blocked or error:', err);
                });
            }
        }
    } catch(err) {
        console.warn('Error playing audio:', err);
    }
}

// ===== POPUP PEMBERITAHUAN SUKSES & REDIRECT KE AWAL =====
function showSuccessPopup(data) {
    const popup = document.getElementById('modal-success-popup');
    const title = document.getElementById('popup-success-title');
    const desc  = document.getElementById('popup-success-desc');
    const time  = document.getElementById('popup-success-time');
    const status= document.getElementById('popup-success-status');

    if (!popup) return;

    if (title) title.textContent = currentTipe === 'masuk' ? 'Absensi Masuk Berhasil!' : 'Absensi Pulang Berhasil!';
    if (desc)  desc.textContent  = data.message || 'Terima kasih, data kehadiran Anda telah berhasil disimpan.';
    if (time)  time.textContent  = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
    if (status)status.textContent= data.status || 'Hadir';

    popup.classList.remove('hidden');
}

// ===== TAMPILKAN HASIL =====
function showFaceResult(data) {
    const box  = document.getElementById('face-result');
    const icon = document.getElementById('face-result-icon');
    const name = document.getElementById('face-result-name');
    const msg  = document.getElementById('face-result-msg');
    const time = document.getElementById('face-result-time');

    box.className = 'mt-3 rounded-2xl p-4 text-center border';

    if (data.success) {
        box.classList.add('bg-emerald-50', 'border-emerald-200');
        icon.className  = 'w-12 h-12 mx-auto mb-2 rounded-full bg-emerald-100 flex items-center justify-center';
        icon.innerHTML  = '<svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>';
        name.className  = 'font-bold text-emerald-700 text-sm';
        name.textContent = currentTipe === 'masuk' ? '✅ Absensi Masuk Berhasil!' : '🚪 Absensi Pulang Berhasil!';
        msg.className   = 'text-xs text-emerald-600 mt-1 font-medium';
        msg.textContent = data.message;
        time.className  = 'text-xs font-bold text-emerald-500 mt-1';
        time.textContent = new Date().toLocaleTimeString('id-ID');
    } else {
        box.classList.add('bg-rose-50', 'border-rose-200');
        icon.className  = 'w-12 h-12 mx-auto mb-2 rounded-full bg-rose-100 flex items-center justify-center';
        icon.innerHTML  = '<svg class="w-6 h-6 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
        name.className   = 'font-bold text-rose-700 text-sm';
        name.textContent = '❌ Absensi Ditolak';
        msg.className    = 'text-xs text-rose-600 mt-1 font-medium';
        msg.textContent  = data.message;
        time.textContent = '';
    }
    box.classList.remove('hidden');
}

// ===== TUTUP KAMERA =====
function closeCamera() {
    if (faceDetectTimer) { clearTimeout(faceDetectTimer); faceDetectTimer = null; }
    if (faceStream)       { faceStream.getTracks().forEach(t => t.stop()); faceStream = null; }
    document.getElementById('modal-face').classList.add('hidden');
    document.getElementById('face-video').srcObject = null;
    isProcessing = false;
}

function showToast(type, message) {
    const toast = document.getElementById('toast-notif');
    if (!toast) return;
    toast.textContent = message;
    toast.className = 'fixed bottom-24 left-1/2 -translate-x-1/2 z-[60] px-5 py-3 rounded-2xl shadow-xl text-white text-sm font-semibold ' + (type === 'success' ? 'bg-emerald-600' : 'bg-rose-600');
    toast.classList.remove('hidden');
    setTimeout(() => {
        toast.classList.add('hidden');
    }, 3000);
}
