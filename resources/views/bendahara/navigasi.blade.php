<aside class="sisi-panel">
    <a class="identitas-panel" href="{{ route('bendahara.dashboard') }}">
        <span class="lambang-panel" aria-hidden="true"><img src="{{ asset('admin-assets/fonts/feather-icons/icons/layers.svg') }}" alt=""></span>
        <span><strong>Panel Bendahara</strong><small>{{ $globalLembaga?->nama_yayasan ?: 'Mayantara Presensi' }}</small></span>
    </a>
    <nav class="navigasi-panel" aria-label="Navigasi Bendahara">
        <a href="{{ route('bendahara.dashboard') }}" @if(request()->routeIs('bendahara.dashboard')) aria-current="page" @endif>Dashboard</a>
        @foreach([
            'Referensi' => ['bendahara.data-master' => 'Data Siswa dan Kelas', 'bendahara.besar-pembayaran' => 'Katalog Biaya', 'bendahara.buku-tagihan' => 'Tagihan Siswa'],
            'Pengaturan' => ['bendahara.format-pesan' => 'Format WhatsApp', 'bendahara.akun' => 'Akun'],
            'Transaksi' => ['bendahara.pemasukan' => 'Penerimaan', 'bendahara.pengeluaran' => 'Pengeluaran'],
            'Laporan' => ['bendahara.laporan' => 'Penerimaan', 'bendahara.tunggakan' => 'Siswa Menunggak'],
        ] as $bagian => $menu)
            <details @if(request()->routeIs(...array_keys($menu)) || ($bagian === 'Transaksi' && request()->routeIs('bendahara.riwayat', 'bendahara.spp.verifikasi', 'bendahara.spp.proses', 'bendahara.spp.bayar', 'bendahara.pengeluaran.kuitansi')) || ($bagian === 'Referensi' && request()->routeIs('bendahara.referensi', 'bendahara.buku-tagihan.*')) || ($bagian === 'Laporan' && request()->routeIs('bendahara.laporan.tagihan'))) open @endif>
                <summary>{{ $bagian }}</summary>
                @if($bagian === 'Referensi')
                    @foreach(\App\Http\Controllers\Bendahara\ReferensiController::JUDUL as $jenis => $judul)
                        <a href="{{ route('bendahara.referensi', $jenis) }}" @if(request()->route('jenis') === $jenis) aria-current="page" @endif>{{ $judul }}</a>
                    @endforeach
                @endif
                @if($bagian === 'Laporan')
                    @foreach(['per-siswa' => 'Per Siswa', 'per-kelas' => 'Per Kelas'] as $kelompok => $judul)
                        <a href="{{ route('bendahara.laporan.tagihan', $kelompok) }}" @if(request()->route('kelompok') === $kelompok) aria-current="page" @endif>{{ $judul }}</a>
                    @endforeach
                @endif
                @foreach($menu as $rute => $label)
                    <a href="{{ route($rute) }}" @if(request()->routeIs($rute, $rute.'.*')) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </details>
        @endforeach
    </nav>
    <div class="sesi-panel">
        <div><strong>{{ $akunPanel->guru?->nama_lengkap }}</strong><small>{{ $akunPanel->semua_instansi ? 'Semua Instansi' : 'Instansi Terpilih' }}</small></div>
        <form method="POST" action="{{ route('bendahara.logout') }}">
            @csrf
            <button type="submit" class="keluar-panel" aria-label="Keluar dari Panel Bendahara" title="Keluar">
                <img src="{{ asset('admin-assets/fonts/feather-icons/icons/log-out.svg') }}" alt="">
            </button>
        </form>
    </div>
</aside>
