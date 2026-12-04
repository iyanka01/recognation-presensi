@php
    $tanggalAgenda = \Carbon\CarbonImmutable::parse($tanggal);
    $hariIniAgenda = \Carbon\CarbonImmutable::today();
@endphp
<nav class="agenda-ponpes-nav" aria-label="Tanggal jadwal Ponpes">
    <a href="{{ route('absensi-mapel.index', ['mode' => 'ponpes', 'tanggal' => $tanggalAgenda->subDay()->toDateString()]) }}">← Sebelumnya</a>
    <a href="{{ route('absensi-mapel.index', ['mode' => 'ponpes']) }}"
       @if($tanggalAgenda->isSameDay($hariIniAgenda)) aria-current="date" @endif>Hari ini</a>
    <a href="{{ route('absensi-mapel.index', ['mode' => 'ponpes', 'tanggal' => $tanggalAgenda->addDay()->toDateString()]) }}">Berikutnya →</a>
</nav>
