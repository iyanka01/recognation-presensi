<nav class="agenda-ponpes-tab" aria-label="Tampilan Jadwal Ponpes">
    @foreach(['agenda' => 'Agenda', 'kalender' => 'Kalender'] as $mode => $label)
        <a href="{{ route('absensi-mapel.index', ['mode' => 'ponpes', 'tanggal' => $tanggal, 'tampilan' => $mode]) }}"
           @if($tampilanPonpes === $mode) aria-current="page" @endif>{{ $label }}</a>
    @endforeach
</nav>
