@if($riwayatMapel->isNotEmpty())
    <section id="rekap-ekbm" class="siswa-presensi-detail" aria-labelledby="judul-riwayat-mapel">
        <h2 id="judul-riwayat-mapel">Rincian per Pelajaran</h2>
        @foreach($riwayatMapel->groupBy('tanggal') as $tanggal => $items)
            <h3 class="siswa-presensi-hari">{{ \Carbon\Carbon::parse($tanggal)->locale('id')->isoFormat('dddd, D MMMM Y') }}</h3>
            <ul class="siswa-presensi-list">
                @foreach($items as $catatan)
                    @php
                        $jadwal = $catatan->jadwal;
                    @endphp
                    <li class="siswa-presensi-baris">
                        <div class="siswa-presensi-baris-judul">
                            <h4>{{ $jadwal?->mataPelajaran?->nama_mapel ?? 'Mata pelajaran' }}</h4>
                            <span class="siswa-presensi-status">{{ $catatan->status === 'Alpa' ? 'Tanpa keterangan' : $catatan->status }}</span>
                        </div>
                        <div class="siswa-presensi-meta">
                            @if($jadwal?->guru?->nama_lengkap)<span>{{ $jadwal->guru->nama_lengkap }}</span>@endif
                            @if($jadwal?->jam_mulai && $jadwal?->jam_selesai)
                                <span>{{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }} WIB</span>
                            @endif
                            @if($jadwal?->kelas?->nama_rombel)<span>Kelas {{ $jadwal->kelas->nama_rombel }}</span>@endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endforeach
    </section>
@endif
