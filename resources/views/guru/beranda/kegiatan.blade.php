    {{-- ======== AGENDA KEGIATAN KHUSUS SISWA (SCAN ABSEN OLEH GURU) ======== --}}
    @if(isset($kegiatanSiswaHariIni) && $kegiatanSiswaHariIni->isNotEmpty())
    <div class="bg-gradient-to-br from-emerald-700 via-teal-800 to-emerald-950 rounded-[28px] p-5 border border-emerald-500/40 shadow-xl shadow-emerald-950/20 text-white relative overflow-hidden">
        {{-- Background glow accents --}}
        <div class="absolute -top-10 -right-10 w-36 h-36 bg-emerald-400/20 rounded-full blur-2xl pointer-events-none"></div>

        <div class="flex items-center justify-between mb-3.5 relative z-10">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-white/20 border border-white/30 flex items-center justify-center text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                </span>
                <div>
                    <h3 class="text-xs sm:text-sm font-black tracking-wide text-white">Kegiatan Khusus Siswa</h3>
                    <p class="text-[10px] text-emerald-100/90">Scan presensi kartu peserta kegiatan</p>
                </div>
            </div>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-white/20 text-white border border-white/30">
                {{ $kegiatanSiswaHariIni->count() }} Kegiatan
            </span>
        </div>

        <div class="space-y-2.5 relative z-10">
            @foreach($kegiatanSiswaHariIni as $kg)
            <div class="bg-white/10 hover:bg-white/15 backdrop-blur-md rounded-2xl p-3.5 border border-white/15 transition-all flex items-center justify-between gap-3">
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <span class="px-1.5 py-0.5 rounded text-[9px] font-mono font-bold bg-amber-400/20 text-amber-300 border border-amber-400/30">
                            #{{ $kg->kode_kegiatan }}
                        </span>
                        <h4 class="text-xs font-bold text-white truncate">{{ $kg->nama_kegiatan }}</h4>
                    </div>
                    <div class="flex items-center gap-2 mt-1 text-[11px] text-emerald-100">
                        <span class="font-semibold">
                            {{ substr($kg->jam_mulai,0,5) }} - {{ substr($kg->jam_selesai,0,5) }} WIB
                        </span>
                        <span>&bull;</span>
                        <span class="truncate text-[10px] text-emerald-200 font-medium">{{ $kg->sasaran_label }}</span>
                    </div>
                </div>

                {{-- Tombol Scan Kegiatan --}}
                <a href="{{ route('kegiatan-khusus.scan', $kg->id) }}"
                   class="shrink-0 px-3.5 py-2 rounded-xl bg-white hover:bg-emerald-50 text-emerald-800 font-extrabold text-xs shadow-md shadow-emerald-950/20 flex items-center gap-1.5 active:scale-95 transition-all">
                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                    <span>Absen</span>
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @endif
