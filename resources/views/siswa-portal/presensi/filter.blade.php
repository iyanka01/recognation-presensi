<div class="bg-white rounded-3xl p-4 sm:p-5 border border-emerald-100 shadow-sm">
    <form method="GET" action="{{ route('siswa.presensi') }}" class="space-y-3">
        <input type="hidden" name="tab" :value="tab">
        <div class="siswa-presensi-tanggal">
            {{-- Tanggal Mulai --}}
            <div><label for="presensi-dari">Dari tanggal</label>
                <input id="presensi-dari" type="date" name="dari" aria-label="Dari tanggal" value="{{ $dari }}"
                       class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs sm:text-sm font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-400/30 focus:border-emerald-400">
            </div>

            {{-- Tanggal Selesai --}}
            <div><label for="presensi-sampai">Sampai tanggal</label>
                <input id="presensi-sampai" type="date" name="sampai" aria-label="Sampai tanggal" value="{{ $sampai }}"
                       class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs sm:text-sm font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-400/30 focus:border-emerald-400">
            </div>
        </div>

        @foreach(['dari', 'sampai'] as $kolom)
            @error($kolom)
                <p role="alert" class="text-sm text-rose-700">{{ $message }}</p>
            @enderror
        @endforeach

        <div class="flex items-center gap-2 pt-1">
            <button type="submit" class="flex-1 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm rounded-xl transition-all shadow-md shadow-emerald-200 flex items-center justify-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Tampilkan Data
            </button>
            <a x-show="tab === 'mapel'" href="{{ route('siswa.presensi.cetak', ['dari' => $dari, 'sampai' => $sampai]) }}" target="_blank"
               class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm rounded-xl transition-all shadow-md shadow-emerald-200 flex items-center justify-center gap-1.5 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak EKBM
            </a>
        </div>
    </form>
</div>
