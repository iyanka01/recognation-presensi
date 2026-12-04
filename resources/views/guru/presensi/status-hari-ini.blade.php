@php($liburHariIni = isset($tanggalLibur[$hariIni->toDateString()]))
<dl class="guru-presensi-metrik">
    <div>
        <dt>Jam kerja</dt>
        <dd>{{ $liburHariIni ? 'Libur' : ($jadwal ? substr($jadwal->jam_mulai, 0, 5).' – '.substr($jadwal->jam_pulang, 0, 5).' WIB' : 'Belum diatur') }}</dd>
    </div>
    <div>
        <dt>Durasi tercatat</dt>
        <dd>{{ $durasiMenit === null ? '—' : intdiv($durasiMenit, 60).' jam '.($durasiMenit % 60).' menit' }}</dd>
    </div>
</dl>
<section class="guru-presensi-status" aria-labelledby="presensi-status-kehadiran">
    <h2 id="presensi-status-kehadiran">Status Kehadiran</h2>
    <p>{{ $presensiHariIni?->status ?? ($liburHariIni ? 'Libur' : 'Belum tercatat') }}</p>
    @if($presensiHariIni?->alasan_pulang_awal)
        <details><summary>Pulang lebih awal</summary><p>{{ $presensiHariIni->alasan_pulang_awal }}</p></details>
    @endif
</section>
