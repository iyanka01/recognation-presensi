<section aria-labelledby="judul-jadwal" class="rounded-3xl border border-emerald-100 bg-white p-4 shadow-sm">
    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
        <h2 id="judul-jadwal" class="font-extrabold text-emerald-950">{{ $hariDipilih }}</h2>
        @if($hariDipilih === $hariIni)
            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-900">Hari ini</span>
        @endif
    </div>

    @if($jadwalHari->isEmpty())
        @include('siswa-portal.jadwal.kosong')
    @else
        <ol class="space-y-2">
            @foreach($jadwalHari as $jadwal)
                <li class="rounded-2xl border border-emerald-100 bg-emerald-50 p-3">
                    <p class="text-xs font-bold tabular-nums text-emerald-800">
                        {{ substr($jadwal->jam_mulai, 0, 5) }} &ndash; {{ substr($jadwal->jam_selesai, 0, 5) }}
                    </p>
                    <p class="mt-1 break-words text-sm font-extrabold text-emerald-950">{{ $jadwal->mataPelajaran->nama_mapel ?? 'Mata pelajaran' }}</p>
                    <p class="mt-0.5 break-words text-xs text-slate-700">{{ $jadwal->guru->nama_lengkap ?? 'Guru belum ditetapkan' }}</p>
                </li>
            @endforeach
        </ol>
    @endif
</section>
