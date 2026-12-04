@php
    $pintasanGuru = [
        ['absensi-mapel.index', [], 'Absen Mapel', 'book-open'],
        ['guru.pelanggaran.index', [], 'Pelanggaran', 'alert-circle'],
        ['guru.jadwal.index', [], 'Jadwal Mengajar', 'calendar'],
        ['absensi-mapel.index', ['mode' => 'ponpes'], 'Jadwal Ponpes', 'flag'],
        ['guru.rekap-kehadiran.index', [], 'Rekap', 'bar-chart-2'],
        ['guru.izin.index', ['open' => 1], 'Izin / Cuti', 'clipboard'],
        ['guru.kegiatan.index', [], 'Kegiatan', 'activity'],
        ['guru.informasi.index', [], 'Informasi', 'volume-2'],
        ['guru.face-scan', [], 'Daftar Wajah', 'camera'],
    ];
@endphp
<nav class="guru-beranda-pintasan" aria-label="Pintasan Portal Guru">
    @foreach($pintasanGuru as [$namaRute, $parameter, $label, $ikon])
        <a href="{{ route($namaRute, $parameter) }}">
            <span class="guru-pintasan-ikon" aria-hidden="true">
                <img src="{{ asset('admin-assets/fonts/feather-icons/icons/'.$ikon.'.svg') }}" alt="" width="22" height="22">
            </span>
            <span class="guru-pintasan-label">{{ $label }}</span>
            @if($namaRute === 'guru.kegiatan.index' && ($kegiatanSiswaHariIni ?? collect())->isNotEmpty())
                <span class="guru-pintasan-aktif"><span class="sr-only">Ada kegiatan hari ini</span></span>
            @endif
        </a>
    @endforeach
</nav>
