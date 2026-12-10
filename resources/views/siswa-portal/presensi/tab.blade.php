<nav class="siswa-presensi-tab" aria-label="Jenis rekap kehadiran">
    <a href="{{ route('siswa.presensi', ['tab' => 'harian'] + $periode) }}" @if($tab === 'harian') aria-current="page" @endif>Harian</a>
    <a href="{{ route('siswa.presensi', ['tab' => 'mapel'] + $periode) }}" @if($tab === 'mapel') aria-current="page" @endif>Per Pelajaran</a>
</nav>
