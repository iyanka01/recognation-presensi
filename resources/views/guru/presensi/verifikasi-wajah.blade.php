{{-- ===== MODAL KAMERA FACE RECOGNITION ABSENSI ===== --}}
<div id="modal-face" class="hidden fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeCamera()"></div>
    <div class="relative bg-white rounded-t-3xl sm:rounded-3xl w-full max-w-lg z-10 shadow-2xl max-h-[92vh] flex flex-col overflow-hidden animate-fade-in">
        {{-- Handle --}}
        <div class="pt-3 pb-1 flex justify-center shrink-0">
            <div class="w-10 h-1.5 bg-slate-200 rounded-full"></div>
        </div>

        {{-- Header --}}
        <div class="px-5 pb-2.5 flex items-center justify-between shrink-0 border-b border-slate-100">
            <div class="flex items-center gap-2.5">
                <div id="face-modal-icon" class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 10l4.553-2.069A1 1 0 0121 8.87v6.26a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h3 id="face-modal-title" class="font-bold text-slate-800 text-sm truncate">Absensi via Wajah</h3>
                    <p id="face-modal-subtitle" class="text-slate-500 text-[11px] truncate">Hadapkan wajah ke kamera</p>
                </div>
            </div>
            <button onclick="closeCamera()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 transition-colors shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Scrollable Body Container (Sangat ramah layar HP) --}}
        <div class="flex-1 overflow-y-auto overscroll-contain px-4 py-3 space-y-3">

            {{-- Loading AI --}}
            <div id="face-loading" class="text-center py-4">
                <div class="bg-slate-50 rounded-2xl p-5 border border-slate-100">
                    <div class="w-12 h-12 mx-auto mb-2.5 rounded-full bg-sky-50 flex items-center justify-center">
                        <svg class="w-6 h-6 text-sky-500 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-slate-700">Memuat AI Pengenalan Wajah</p>
                    <p class="text-xs text-slate-400 mt-0.5" id="face-load-status">Mohon tunggu...</p>
                    <div class="mt-3 h-1.5 bg-slate-200 rounded-full overflow-hidden">
                        <div id="face-load-bar" class="h-full bg-sky-500 rounded-full transition-all duration-500" style="width:0%"></div>
                    </div>
                </div>
            </div>

            {{-- Camera section --}}
            <div id="face-camera-section" class="hidden space-y-2.5">
                {{-- Container Video Kamera Responsive --}}
                <div class="relative rounded-2xl overflow-hidden bg-slate-900 mx-auto w-full max-w-[340px]" style="aspect-ratio: 4/3; max-height: 220px;">
                    <video id="face-video" autoplay muted playsinline class="w-full h-full object-cover" style="transform:scaleX(-1)"></video>
                    <canvas id="face-canvas" class="absolute inset-0 w-full h-full pointer-events-none" style="transform:scaleX(-1)"></canvas>
                    {{-- Oval guide --}}
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <div id="face-oval" class="border-4 border-white/50 rounded-full transition-all duration-300" style="width:130px; height:160px;"></div>
                    </div>
                    {{-- Status chip --}}
                    <div class="absolute bottom-2 left-0 right-0 flex justify-center px-2">
                        <span id="face-cam-status" class="px-3 py-1 bg-slate-900/80 backdrop-blur-sm rounded-full text-[11px] font-semibold text-white truncate max-w-full">
                            Arahkan wajah ke oval
                        </span>
                    </div>
                </div>

                {{-- Result box --}}
                <div id="face-result" class="hidden rounded-2xl p-3.5 text-center border">
                    <div id="face-result-icon" class="w-10 h-10 mx-auto mb-1.5 rounded-full flex items-center justify-center"></div>
                    <p id="face-result-name" class="font-bold text-sm leading-snug"></p>
                    <p id="face-result-msg" class="text-xs mt-0.5 leading-snug"></p>
                    <p id="face-result-time" class="text-[11px] font-bold mt-1"></p>
                </div>

                {{-- ======== PETA GPS & TITIK LOKASI PRESENSI ======== --}}
                <div class="pt-2 border-t border-slate-100">
                    <div class="flex items-center justify-between mb-1.5">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse" id="gps-guru-pulse"></span>
                            <h4 class="text-xs font-bold text-slate-700">Verifikasi Jarak & Radius GPS</h4>
                        </div>
                        <button type="button" onclick="refreshGuruGPS()" class="text-[11px] font-semibold text-sky-600 hover:text-sky-700 flex items-center gap-1 transition-colors">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            Refresh
                        </button>
                    </div>

                    {{-- Status Geofencing Card --}}
                    <div id="gps-guru-card" class="mb-2 p-2 rounded-xl border bg-slate-50 border-slate-200 transition-all">
                        <div class="flex items-center gap-2">
                            <div id="gps-guru-icon" class="w-6 h-6 rounded-lg bg-slate-200 text-slate-500 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p id="gps-guru-title" class="text-xs font-bold text-slate-700 truncate">Mendeteksi koordinat GPS...</p>
                                <p id="gps-guru-desc" class="text-[10px] text-slate-500 truncate">Mohon aktifkan izin lokasi browser</p>
                            </div>
                        </div>
                    </div>

                    {{-- Leaflet Map Container (Tinggi adaptif, tidak memakan seluruh layar) --}}
                    <div class="rounded-xl overflow-hidden border border-slate-200 shadow-inner bg-slate-100 relative" style="height: 120px;">
                        <div id="map-guru-absen" style="height: 100%; width: 100%; z-index: 1;"></div>
                    </div>
                    <div class="flex items-center justify-between text-[10px] text-slate-400 mt-1 px-0.5">
                        <span class="flex items-center gap-1">🔵 Posisi Anda</span>
                        <span class="flex items-center gap-1">🏫 Sekolah</span>
                        <span class="flex items-center gap-1">🟢 Radius Absensi</span>
                    </div>
                </div>

                <p class="text-center text-[10.5px] text-slate-400 pt-1">
                    💡 Wajah akan dikenali otomatis — tidak perlu tekan tombol apapun
                </p>
            </div>

        </div>

        {{-- Footer Fixed Action Button --}}
        <div class="p-3 bg-slate-50 border-t border-slate-100 shrink-0">
            <button onclick="closeCamera()"
                    class="w-full py-2.5 bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold rounded-xl text-xs sm:text-sm transition-all shadow-sm active:scale-95">
                Tutup
            </button>
        </div>
    </div>
</div>

{{-- Toast --}}
<div id="toast-notif" class="hidden fixed bottom-24 left-1/2 -translate-x-1/2 z-[60] px-5 py-3 rounded-2xl shadow-xl text-white text-sm font-semibold"></div>

{{-- Audio Suara Terimakasih --}}
<audio id="audio-terimakasih" preload="auto">
    <source src="{{ asset('assets/audio/terimakasih.mp3') }}" type="audio/mpeg">
    <source src="{{ asset('terimakasih.mp3') }}" type="audio/mpeg">
</audio>
