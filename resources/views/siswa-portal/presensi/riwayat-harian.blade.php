@if($rincianHarian->isNotEmpty())
    <section id="rekap-harian" class="siswa-presensi-detail" aria-labelledby="judul-riwayat-harian">
        <h2 id="judul-riwayat-harian">Rincian Masuk dan Pulang</h2>
        <p class="siswa-presensi-periode">{{ $rincianHarian->firstItem() }}–{{ $rincianHarian->lastItem() }} dari {{ $rincianHarian->total() }} catatan</p>
        @if($rincianHarian->hasPages())
            <nav class="siswa-presensi-actions" aria-label="Halaman rincian harian">
                @if($rincianHarian->previousPageUrl())
                    <a href="{{ $rincianHarian->previousPageUrl() }}" rel="prev">Lebih baru</a>
                @endif
                @if($rincianHarian->nextPageUrl())
                    <a href="{{ $rincianHarian->nextPageUrl() }}" rel="next">Lebih lama</a>
                @endif
            </nav>
        @endif
        <ul class="siswa-presensi-list">
            @foreach($rincianHarian as $p)
                <li class="siswa-presensi-baris">
                    <div class="siswa-presensi-baris-judul">
                        <h3>{{ \Carbon\Carbon::parse($p->tanggal)->locale('id')->isoFormat('dddd, D MMMM Y') }}</h3>
                        <span class="siswa-presensi-status">{{ $p->status === 'Alpa' ? 'Tanpa keterangan' : $p->status }}</span>
                    </div>
                    <dl class="siswa-presensi-jam">
                        <div><dt>Jam masuk</dt><dd>{{ $p->jam_masuk ? substr($p->jam_masuk, 0, 5).' WIB' : '—' }}</dd></div>
                        <div><dt>Jam pulang</dt><dd>{{ $p->jam_pulang ? substr($p->jam_pulang, 0, 5).' WIB' : '—' }}</dd></div>
                    </dl>
                </li>
            @endforeach
        </ul>
    </section>
@endif
