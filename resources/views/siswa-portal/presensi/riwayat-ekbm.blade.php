<div id="rekap-ekbm" x-show="tab === 'mapel'" class="space-y-4">
    @if($riwayatMapel->count() > 0)
        @php
            // Kelompokkan data per tanggal
            $groupedMapel = $riwayatMapel->groupBy('tanggal');
        @endphp

        @foreach($groupedMapel as $tgl => $items)
        <div class="space-y-2">
            {{-- Header Tanggal (contoh: 27 Juli 2026) --}}
            <div class="text-xs font-medium text-slate-500 pl-1 pt-1">
                {{ \Carbon\Carbon::parse($tgl)->locale('id')->isoFormat('D MMMM Y') }}
            </div>

            {{-- List Item Kehadiran Mapel --}}
            @foreach($items as $m)
            @php
                $kelasNama = $m->jadwal->kelas->nama_rombel ?? ($siswa->kelas->nama_rombel ?? 'IX-A');
                $guruNama = $m->jadwal->guru->nama_lengkap ?? ($m->jadwal->guru->nama ?? 'Guru Pengampu');
                $mapelNama = $m->jadwal->mataPelajaran->nama_mapel ?? 'Mata Pelajaran';
            @endphp
            <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm hover:border-emerald-200 transition-all siswa-presensi-baris">
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h4 class="font-bold text-sm text-slate-800">{{ $mapelNama }}</h4>
                        <span class="inline-block px-1.5 py-0.5 bg-emerald-600 text-white font-extrabold text-[10px] rounded leading-none uppercase">
                            {{ $kelasNama }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-600 mt-1 break-words">
                        <span class="font-medium text-slate-700">{{ $guruNama }}</span>
                    </p>
                </div>

                {{-- Badge Status (Blue rounded pill persis seperti di gambar) --}}
                <div class="shrink-0">
                    <span class="inline-block px-3.5 py-1 text-xs font-bold rounded-lg text-white bg-emerald-600 shadow-sm">
                        {{ $m->status }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
        @endforeach

        {{-- Ringkasan Total Hadir, Izin, Sakit, Alpa --}}
        @php
            $totHadir = $riwayatMapel->where('status', 'Hadir')->count();
            $totIzin  = $riwayatMapel->where('status', 'Izin')->count();
            $totSakit = $riwayatMapel->where('status', 'Sakit')->count();
            $totAlpa  = $riwayatMapel->where('status', 'Alpa')->count();
        @endphp
        <div class="grid grid-cols-4 gap-2 pt-1 text-center">
            <div class="bg-emerald-50 border border-emerald-200 rounded-2xl py-2 px-1">
                <p class="text-[10px] text-emerald-700 font-bold uppercase">Hadir</p>
                <p class="text-sm sm:text-base font-black text-emerald-800">{{ $totHadir }}</p>
            </div>
            <div class="bg-emerald-50 border border-emerald-200 rounded-2xl py-2 px-1">
                <p class="text-[10px] text-emerald-700 font-bold uppercase">Izin</p>
                <p class="text-sm sm:text-base font-black text-emerald-800">{{ $totIzin }}</p>
            </div>
            <div class="bg-amber-50 border border-amber-200 rounded-2xl py-2 px-1">
                <p class="text-[10px] text-amber-700 font-bold uppercase">Sakit</p>
                <p class="text-sm sm:text-base font-black text-amber-800">{{ $totSakit }}</p>
            </div>
            <div class="bg-rose-50 border border-rose-200 rounded-2xl py-2 px-1">
                <p class="text-[10px] text-rose-700 font-bold uppercase">Alpa</p>
                <p class="text-sm sm:text-base font-black text-rose-800">{{ $totAlpa }}</p>
            </div>
        </div>

        {{-- Pesan di bagian bawah persis di gambar --}}
        <div class="text-center py-3.5 px-4 bg-slate-200/60 rounded-2xl text-xs text-slate-600 font-medium">
            Saat ini, data kehadiran E-KBM sudah tidak ada!
        </div>
    @else
        {{-- Saat ini data kosong --}}
        <div class="text-center py-8 px-4 bg-slate-200/60 rounded-2xl text-xs text-slate-600 font-medium">
            Saat ini, data kehadiran E-KBM sudah tidak ada!
        </div>
    @endif
</div>
