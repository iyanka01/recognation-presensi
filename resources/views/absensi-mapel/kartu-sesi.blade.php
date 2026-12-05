<li class="absen-mapel-card">
    <div class="absen-mapel-card-top">
        <div class="absen-mapel-waktu">{{ substr($sesi->jam_mulai, 0, 5) }} – {{ substr($sesi->jam_selesai, 0, 5) }} WIB</div>
        @if($sesi->libur ?? false)
            <span class="absen-mapel-status">Libur</span>
        @elseif($sesi->total_terisi > 0)
            <span class="absen-mapel-status absen-mapel-terisi">Terisi ({{ $sesi->total_terisi }}/{{ $sesi->total_siswa }})</span>
        @else
            <span class="absen-mapel-status">Belum diisi</span>
        @endif
    </div>
    <h3>{{ $sesi->mataPelajaran?->nama_mapel ?? 'Mapel Terhapus' }}</h3>
    <p>Kelas {{ $sesi->kelas?->tingkat }} {{ $sesi->kelas?->nama_rombel }} · {{ $sesi->total_siswa }} siswa</p>
    <div class="absen-mapel-actions">
        @if($sesi->libur ?? false)
            <p>{{ $sesi->libur }}</p>
        @elseif($sesi->can_absen)
            <a class="absen-mapel-action" href="{{ route(($modePonpes ?? false) ? 'guru.ponpes.edit' : 'absensi-mapel.show', [$sesi->id, 'tanggal' => $tanggal]) }}">
                {{ $sesi->total_terisi > 0 ? 'Edit absensi' : 'Isi absensi' }} <span aria-hidden="true">→</span>
            </a>
        @elseif($sesi->belum_absen_masuk ?? false)
            <p>Absen masuk terlebih dahulu untuk membuka sesi.</p>
            <a href="{{ route('dashboard') }}">Ke Beranda</a>
        @elseif($sesi->is_future)
            <p>Absensi dibuka saat sesi berlangsung.</p>
        @else
            <p>Sesi sudah selesai.</p>
        @endif
    </div>
</li>
