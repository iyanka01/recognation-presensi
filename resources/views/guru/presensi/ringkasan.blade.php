<header class="guru-presensi-heading">
    <h1 id="presensi-hari-ini">Presensi Hari Ini</h1>
    <p>{{ $hariIni->copy()->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
</header>
<section class="guru-presensi-ringkasan" aria-labelledby="presensi-absen-status">
    <h2 id="presensi-absen-status">
        @if($presensiHariIni?->jam_pulang)
            Sudah absen pulang
        @elseif($presensiHariIni?->jam_masuk)
            Sudah absen masuk
        @else
            {{ $presensiHariIni?->status ?? (isset($tanggalLibur[$hariIni->toDateString()]) ? 'Hari libur' : 'Belum absen masuk') }}
        @endif
    </h2>
    <dl>
        <div><dt>Jam masuk</dt><dd>{{ $presensiHariIni?->jam_masuk ? substr($presensiHariIni->jam_masuk, 0, 5) : '—' }}</dd></div>
        <div><dt>Jam pulang</dt><dd>{{ $presensiHariIni?->jam_pulang ? substr($presensiHariIni->jam_pulang, 0, 5) : '—' }}</dd></div>
    </dl>
    <div class="guru-presensi-links">
        <a href="{{ route('dashboard') }}#presensi-beranda">Buka tombol absen</a>
        <a href="{{ route('guru.face-scan') }}">Pemindai wajah</a>
    </div>
</section>
