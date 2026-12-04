<nav class="guru-jadwal-hari" aria-label="Hari mengajar">
    @foreach($hariList as $hari)
        <a href="{{ route('guru.jadwal.index', ['tanggal' => $tanggalPerHari[$hari]->toDateString()]) }}"
           @if($selectedHari === $hari) aria-current="date" @endif>
            <span>{{ $hari }}</span>
            <small>{{ $tanggalPerHari[$hari]->isSameDay($today) ? 'Hari ini' : count($jadwalPerHari[$hari] ?? []).' sesi' }}</small>
        </a>
    @endforeach
</nav>
