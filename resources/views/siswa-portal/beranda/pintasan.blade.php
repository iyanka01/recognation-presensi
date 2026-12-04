<nav class="siswa-pintasan" aria-label="Pintasan Portal Siswa">
    @foreach([
        [route('siswa.presensi', ['tab' => 'harian']), 'Rekap Absensi', 'check-square'],
        [route('siswa.presensi').'#rekap-ekbm', 'Rekap E-KBM', 'book-open'],
        [route('siswa.jadwal'), 'Jadwal Pelajaran', 'calendar'],
        [route('siswa.izin'), 'Perizinan', 'clipboard'],
        [route('siswa.pelanggaran'), 'Pelanggaran', 'alert-circle'],
        ['#informasi-section', 'Informasi', 'volume-2'],
        [route('siswa.akun'), 'Akun', 'user'],
        [route('siswa.kartu-nama'), 'Kartu Pelajar', 'credit-card'],
    ] as [$url, $label, $ikon])
        <a href="{{ $url }}">
            <img src="{{ asset('admin-assets/fonts/feather-icons/icons/'.$ikon.'.svg') }}" alt="" width="23" height="23">
            <span>{{ $label }}</span>
        </a>
    @endforeach
</nav>
