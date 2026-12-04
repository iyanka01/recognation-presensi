let guruMap         = null;
let guruMarker      = null;
let schoolMarker    = null;
let schoolCircle    = null;
let currentLat      = null;
let currentLng      = null;
let currentDist     = null;
let isOutsideRadius = false;

// ===== GPS & MAPS LOGIC GURU =====
function calculateDistanceGuru(lat1, lon1, lat2, lon2) {
    const R = 6371000;
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;
    const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
              Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
              Math.sin(dLon / 2) * Math.sin(dLon / 2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    return R * c;
}

async function initGuruGPSMap() {
    const defaultCenter = SCHOOL_HAS_GEO ? [SCHOOL_LAT, SCHOOL_LNG] : [-6.2088, 106.8456];

    if (!guruMap) {
        guruMap = L.map('map-guru-absen', { zoomControl: false, attributionControl: false }).setView(defaultCenter, 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(guruMap);

        if (SCHOOL_HAS_GEO) {
            schoolMarker = L.marker([SCHOOL_LAT, SCHOOL_LNG]).addTo(guruMap)
                .bindPopup('<b>Lokasi Sekolah</b>');

            schoolCircle = L.circle([SCHOOL_LAT, SCHOOL_LNG], {
                color: '#0284c7',
                fillColor: '#38bdf8',
                fillOpacity: 0.25,
                radius: SCHOOL_RADIUS
            }).addTo(guruMap);
        }
    } else {
        guruMap.setView(defaultCenter, 16);
    }

    refreshGuruGPS();
}

function refreshGuruGPS() {
    if (!navigator.geolocation) {
        updateGuruGPSUI('error', 'GPS Tidak Didukung', 'Browser Anda tidak mendukung Geolocation.');
        return;
    }

    updateGuruGPSUI('loading', 'Mencari sinyal GPS...', 'Mengambil koordinat lokasi Anda...');

    navigator.geolocation.getCurrentPosition(
        (pos) => handleGuruGPSPosition(pos),
        (err) => {
            let msg = 'Izin lokasi (GPS) ditolak atau tidak tersedia.';
            if (err.code === 1) msg = 'Izin lokasi ditolak. Harap izinkan GPS pada browser.';
            else if (err.code === 2) msg = 'Posisi GPS tidak ditemukan. Pastikan GPS aktif.';
            else if (err.code === 3) msg = 'Waktu pencarian GPS habis.';
            updateGuruGPSUI('error', 'GPS Tidak Terdeteksi', msg);
        },
        { enableHighAccuracy: true, timeout: 12000, maximumAge: 5000 }
    );
}

function handleGuruGPSPosition(pos) {
    currentLat = pos.coords.latitude;
    currentLng = pos.coords.longitude;

    if (!guruMap) return;

    if (!guruMarker) {
        const blueIcon = L.divIcon({
            className: 'custom-guru-marker',
            html: '<div style="background-color:#0284c7; width:16px; height:16px; border-radius:50%; border:3px solid #ffffff; box-shadow:0 0 8px rgba(2,132,199,0.7);"></div>',
            iconSize: [16, 16],
            iconAnchor: [8, 8]
        });
        guruMarker = L.marker([currentLat, currentLng], { icon: blueIcon }).addTo(guruMap)
            .bindPopup('<b>Posisi Anda Saat Ini</b>');
    } else {
        guruMarker.setLatLng([currentLat, currentLng]);
    }

    if (SCHOOL_HAS_GEO) {
        const dist = calculateDistanceGuru(currentLat, currentLng, SCHOOL_LAT, SCHOOL_LNG);
        currentDist = Math.round(dist);

        if (dist <= SCHOOL_RADIUS) {
            isOutsideRadius = false;
            schoolCircle.setStyle({ color: '#10b981', fillColor: '#34d399', fillOpacity: 0.25 });
            updateGuruGPSUI('success', `✅ Di Dalam Radius Sekolah (${currentDist} m)`, `Batas radius sekolah: ${SCHOOL_RADIUS} meter. Absensi diizinkan.`);
        } else {
            isOutsideRadius = true;
            schoolCircle.setStyle({ color: '#f43f5e', fillColor: '#fb7185', fillOpacity: 0.35 });
            updateGuruGPSUI('danger', `❌ Di Luar Radius Sekolah (${currentDist} m)`, `Maksimal toleransi: ${SCHOOL_RADIUS} meter. Absensi DITOLAK!`);
        }

        const group = L.featureGroup([schoolMarker, guruMarker]);
        guruMap.fitBounds(group.getBounds().pad(0.3));
    } else {
        isOutsideRadius = false;
        guruMap.setView([currentLat, currentLng], 16);
        updateGuruGPSUI('info', 'Lokasi GPS Terdeteksi', 'Sekolah belum menetapkan batas radius koordinat.');
    }
}

function updateGuruGPSUI(type, title, desc) {
    const card  = document.getElementById('gps-guru-card');
    const icon  = document.getElementById('gps-guru-icon');
    const titleEl = document.getElementById('gps-guru-title');
    const descEl  = document.getElementById('gps-guru-desc');
    const pulse   = document.getElementById('gps-guru-pulse');
    if (!card || !icon || !titleEl || !descEl || !pulse) return;

    titleEl.textContent = title;
    descEl.textContent = desc;

    card.className = 'mb-2 p-2.5 rounded-xl border transition-all ';
    pulse.className = 'w-2 h-2 rounded-full ';

    if (type === 'success') {
        card.classList.add('bg-emerald-50', 'border-emerald-200');
        icon.className = 'w-6 h-6 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0';
        icon.innerHTML = '<svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>';
        pulse.classList.add('bg-emerald-500');
    } else if (type === 'danger') {
        card.classList.add('bg-rose-50', 'border-rose-200');
        icon.className = 'w-6 h-6 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center shrink-0';
        icon.innerHTML = '<svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>';
        pulse.classList.add('bg-rose-500');
    } else if (type === 'error') {
        card.classList.add('bg-amber-50', 'border-amber-200');
        icon.className = 'w-6 h-6 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center shrink-0';
        icon.innerHTML = '<svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>';
        pulse.classList.add('bg-amber-500');
    } else {
        card.classList.add('bg-sky-50', 'border-sky-200');
        icon.className = 'w-6 h-6 rounded-lg bg-sky-100 text-sky-600 flex items-center justify-center shrink-0';
        icon.innerHTML = '<svg class="w-3.5 h-3.5 animate-spin text-sky-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>';
        pulse.classList.add('bg-sky-500', 'animate-pulse');
    }
}
