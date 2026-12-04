<nav class="siswa-nav" aria-label="Navigasi Portal Siswa">
    <div>
        @foreach([
            ['siswa.dashboard', 'Beranda', 'home'],
            ['siswa.presensi', 'Riwayat', 'clock'],
            ['siswa.izin', 'Perizinan', 'clipboard'],
            ['siswa.kartu-nama', 'Kartu', 'credit-card'],
            ['siswa.akun', 'Akun', 'user'],
        ] as [$rute, $label, $ikon])
            <a href="{{ route($rute) }}" @if(request()->routeIs($rute, $rute.'.*')) aria-current="page" @endif
               @if($rute === 'siswa.kartu-nama') target="_blank" rel="noopener" @endif>
                <img src="{{ asset('admin-assets/fonts/feather-icons/icons/'.$ikon.'.svg') }}" alt="" width="21" height="21">
                <span>{{ $label }}</span>
            </a>
        @endforeach
    </div>
</nav>
