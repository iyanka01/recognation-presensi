    <!-- Riwayat Pengajuan -->
    <section aria-labelledby="guru-izin-riwayat">
        <div class="flex items-center justify-between mb-2.5 px-1">
            <h2 id="guru-izin-riwayat" class="text-xs sm:text-sm font-extrabold text-slate-800">Riwayat Pengajuan {{ $filterStatus ? "($filterStatus)" : '' }}</h2>
            <span class="text-[11px] sm:text-xs font-semibold text-slate-400">{{ $riwayat->count() }} Data</span>
        </div>

        @include('guru.izin.filter')

        <div class="space-y-2.5 sm:space-y-3">
            @forelse($riwayat as $r)
            @php
                $badgeTheme = match($r->status) {
                    'Sakit' => 'bg-amber-100 text-amber-800 border-amber-200',
                    'Dinas Luar' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                    'Cuti' => 'bg-purple-100 text-purple-800 border-purple-200',
                    'Dispensasi' => 'bg-teal-100 text-teal-800 border-teal-200',
                    default => 'bg-sky-100 text-sky-800 border-sky-200',
                };
            @endphp
            <div class="bg-white/95 rounded-2xl p-3.5 sm:p-4 shadow-sm border border-sky-100 flex items-start justify-between gap-3 transition-all hover:shadow-md">
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2 flex-wrap mb-1">
                        <span class="px-2.5 py-0.5 rounded-lg text-[10px] sm:text-xs font-black border {{ $badgeTheme }}">
                            {{ $r->status }}
                        </span>
                        @php
                            $appr = $r->status_approval ?? 'approved';
                        @endphp
                        @if($appr === 'pending')
                            <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                Menunggu Persetujuan
                            </span>
                        @elseif($appr === 'rejected')
                            <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                Ditolak
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Disetujui
                            </span>
                        @endif
                        <span class="text-xs font-bold text-slate-700">
                            {{ \Carbon\Carbon::parse($r->tanggal)->translatedFormat('l, d F Y') }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-600 mt-1.5 font-medium leading-relaxed">
                        {{ $r->keterangan ?: 'Tidak ada keterangan tambahan.' }}
                    </p>
                    @if($r->catatan_approval)
                    <p class="text-[11px] text-slate-400 mt-1 italic">
                        Info: {{ $r->catatan_approval }}
                    </p>
                    @endif
                </div>

                @if($r->bukti)
                <div class="shrink-0 self-center">
                    <a href="{{ Storage::url($r->bukti) }}" target="_blank"
                       class="inline-flex items-center gap-1 px-2.5 sm:px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-indigo-50 text-indigo-600 text-xs font-bold transition-colors border border-slate-200">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span class="hidden sm:inline">Lihat</span> Bukti
                    </a>
                </div>
                @endif
            </div>
            @empty
            <div class="bg-white/80 rounded-2xl border border-dashed border-sky-200 p-8 sm:p-10 text-center">
                <div class="w-12 h-12 mx-auto mb-2.5 rounded-full bg-indigo-50 text-indigo-400 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-slate-700">Belum Ada Riwayat</h3>
                <p class="text-[11px] sm:text-xs text-slate-400 mt-0.5">Anda belum memiliki riwayat pengajuan perizinan atau cuti.</p>
                <button type="button" onclick="openIzinModal()" class="mt-3 px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold hover:bg-indigo-700 transition-all shadow-sm">
                    Buat Pengajuan Sekarang
                </button>
            </div>
            @endforelse
        </div>
    </section>
