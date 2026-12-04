<section aria-labelledby="guru-jadwal-judul">
    <div class="guru-jadwal-judul">
        <h2 id="guru-jadwal-judul">{{ $tanggal->copy()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</h2>
        <span>{{ count($currentJadwals) }} sesi</span>
    </div>
    @if(count($currentJadwals) === 0)
        <p class="guru-jadwal-kosong">Tidak ada jadwal mengajar pada hari {{ $selectedHari }}.</p>
    @else
        <ol class="guru-jadwal-lini">
            @foreach($currentJadwals as $sesi)
                <li class="guru-jadwal-sesi {{ $sesi->can_absen ? 'guru-jadwal-sesi-aktif' : '' }}">
                    <div class="guru-jadwal-waktu">{{ substr($sesi->jam_mulai, 0, 5) }} – {{ substr($sesi->jam_selesai, 0, 5) }}</div>
                    <h3>{{ $sesi->mataPelajaran?->nama_mapel ?? 'Mapel Terhapus' }}</h3>
                    <p>Kelas {{ $sesi->kelas?->tingkat }} {{ $sesi->kelas?->nama_rombel }} · {{ $sesi->total_siswa }} siswa</p>
                    @if($sesi->can_absen)
                        <span class="guru-jadwal-status">Sedang berlangsung</span>
                    @elseif($sesi->is_past)
                        <span class="guru-jadwal-status">Selesai</span>
                    @else
                        <span class="guru-jadwal-status">Terjadwal</span>
                    @endif
                </li>
            @endforeach
        </ol>
    @endif
</section>
