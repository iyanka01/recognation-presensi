@php
    $tahapPresensi = (int) filled($presensiHariIni?->jam_masuk) + (int) filled($presensiHariIni?->jam_pulang);
@endphp
<section class="guru-beranda-profil" aria-label="Profil dan presensi hari ini">
    @include('guru.beranda.jam')
    <x-portal.profil :nama="$guru->nama_lengkap" :foto="$guru->foto_guru">
        <span>NRY/NIP {{ $guru->nip ?: '—' }}</span>
        <span>{{ $stat['kelas_diajar'] ?? 0 }} kelas</span>
    </x-portal.profil>
    <div class="guru-beranda-presensi-isi">
        <div class="guru-beranda-jam-kerja">
            <span>Jam kerja sekolah</span>
            <strong>{{ ($liburHariIni && !$presensiHariIni?->jam_masuk) ? 'Libur' : ($pengaturanJam ? substr($pengaturanJam->jam_mulai, 0, 5).' – '.substr($pengaturanJam->jam_pulang, 0, 5).' WIB' : 'Belum diatur') }}</strong>
        </div>
        <progress class="guru-beranda-progres" value="{{ $tahapPresensi }}" max="2" aria-label="Tahap presensi tercatat">{{ $tahapPresensi }} dari 2</progress>
        @include('guru.beranda.aksi-presensi')
    </div>
</section>
