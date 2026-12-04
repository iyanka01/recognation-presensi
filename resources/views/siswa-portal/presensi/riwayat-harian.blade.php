<div id="rekap-harian" x-show="tab === 'harian'" x-cloak class="space-y-2.5">
    @forelse($riwayatHarian as $p)
    <div class="bg-white rounded-2xl p-3.5 border border-slate-100 shadow-sm siswa-presensi-baris">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex flex-col items-center justify-center font-bold shrink-0
                {{ $p->status == 'Hadir' ? 'bg-emerald-100 text-emerald-700' :
                   ($p->status == 'Terlambat' ? 'bg-amber-100 text-amber-700' :
                   ($p->status == 'Alpa' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700')) }}">
                <span class="text-xs leading-none font-black">{{ Carbon\Carbon::parse($p->tanggal)->format('d') }}</span>
                <span class="text-[9px] uppercase tracking-tighter leading-none mt-0.5">{{ Carbon\Carbon::parse($p->tanggal)->locale('id')->isoFormat('MMM') }}</span>
            </div>
            <div>
                <h4 class="font-bold text-xs sm:text-sm text-slate-800">
                    {{ Carbon\Carbon::parse($p->tanggal)->locale('id')->isoFormat('dddd, D MMMM Y') }}
                </h4>
                <p class="text-[11px] text-slate-600 mt-0.5">
                    Masuk: <span class="font-semibold text-slate-600">{{ $p->jam_masuk ? substr($p->jam_masuk, 0, 5) . ' WIB' : '-' }}</span>
                    • Pulang: <span class="font-semibold text-slate-600">{{ $p->jam_pulang ? substr($p->jam_pulang, 0, 5) . ' WIB' : '-' }}</span>
                </p>
            </div>
        </div>

        <div class="shrink-0">
            <span class="inline-block px-2.5 py-1 text-xs font-bold rounded-xl
                {{ $p->status == 'Hadir' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' :
                   ($p->status == 'Terlambat' ? 'bg-amber-50 text-amber-700 border border-amber-200' :
                   ($p->status == 'Alpa' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200')) }}">
                {{ $p->status }}
            </span>
        </div>
    </div>
    @empty
    <div class="text-center py-10 bg-white rounded-3xl border border-dashed border-slate-200">
        <p class="text-xs text-slate-400">Tidak ada catatan presensi harian pada rentang tanggal ini.</p>
    </div>
    @endforelse
</div>
