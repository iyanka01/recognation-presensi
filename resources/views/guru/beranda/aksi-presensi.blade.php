<div id="presensi-beranda" class="guru-beranda-aksi" aria-label="Absen masuk dan pulang">
    @if(($liburHariIni ?? null) && !$presensiHariIni?->jam_masuk)
        <p class="w-full rounded-xl bg-emerald-50 px-3 py-2 text-center text-sm font-semibold text-emerald-900">
            Libur · {{ $liburHariIni->keterangan }}
        </p>
    @else

    {{-- Tombol / Status Absen Masuk --}}
    @if($presensiHariIni && $presensiHariIni->jam_masuk)
        <div class="flex-1 py-2.5 px-3 rounded-xl bg-white border border-emerald-300 shadow-sm flex items-center justify-center gap-2">
            <div class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div class="text-left leading-tight truncate">
                <p class="text-[9px] text-slate-400 uppercase font-black">Masuk</p>
                <p class="text-xs font-black text-emerald-700">{{ substr($presensiHariIni->jam_masuk,0,5) }} <span class="text-[10px] font-semibold text-emerald-600">({{ $presensiHariIni->status }})</span></p>
            </div>
        </div>
    @elseif(isset($lockedPresensi) && $lockedPresensi)
        <button type="button" onclick="openModal('masuk')" class="flex-1 py-2.5 px-3 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 shadow-sm flex items-center justify-center gap-2 transition-all active:scale-95 text-left">
            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            <span class="text-xs font-extrabold truncate">Terkunci 🔒</span>
        </button>
    @else
        <button type="button" onclick="openModal('masuk')" class="flex-1 py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white shadow-md shadow-emerald-600/30 flex items-center justify-center gap-2 transition-all active:scale-95">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
            <span class="text-xs font-black tracking-wide">Absen Masuk</span>
        </button>
    @endif

    {{-- Tombol / Status Absen Pulang --}}
    @if($presensiHariIni && $presensiHariIni->jam_pulang)
        <div class="flex-1 py-2.5 px-3 rounded-xl bg-white border border-teal-300 shadow-sm flex items-center justify-center gap-2">
            <div class="w-6 h-6 rounded-full bg-teal-100 text-teal-600 flex items-center justify-center shrink-0">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div class="text-left leading-tight truncate">
                <p class="text-[9px] text-slate-400 uppercase font-black">Pulang</p>
                <p class="text-xs font-black text-teal-700">{{ substr($presensiHariIni->jam_pulang,0,5) }} <span class="text-[10px] font-semibold text-teal-600">Selesai</span></p>
            </div>
        </div>
    @else
        <button type="button" onclick="openModal('pulang')" class="flex-1 py-2.5 px-3 rounded-xl bg-white hover:bg-teal-50 text-slate-700 hover:text-teal-700 border border-slate-200 shadow-sm flex items-center justify-center gap-2 transition-all active:scale-95">
            <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            <span class="text-xs font-black tracking-wide">Absen Pulang</span>
        </button>
    @endif

    @endif
</div>
