<nav class="guru-rekap-tab" aria-label="Jenis periode rekap">
    @foreach(['mingguan' => 'Mingguan', 'bulanan' => 'Bulanan', 'tahunan' => 'Tahunan'] as $key => $label)
        <a href="{{ route('guru.rekap-kehadiran.index', ['periode' => $key, 'tanggal' => $tanggal->toDateString()]) }}"
           @if($periode === $key) aria-current="page" @endif>{{ $label }}</a>
    @endforeach
</nav>
<nav class="guru-rekap-periode" aria-label="Pindah periode rekap">
    <a href="{{ route('guru.rekap-kehadiran.index', ['periode' => $periode, 'tanggal' => $sebelumnya]) }}" aria-label="Periode sebelumnya">‹</a>
    <strong>{{ $bulanStr }}</strong>
    @if($berikutnya)
        <a href="{{ route('guru.rekap-kehadiran.index', ['periode' => $periode, 'tanggal' => $berikutnya]) }}" aria-label="Periode berikutnya">›</a>
    @else
        <span aria-hidden="true">›</span>
    @endif
</nav>
<details class="guru-rekap-lompat">
    <summary>Pilih tanggal lain</summary>
    <form class="guru-rekap-filter" action="{{ route('guru.rekap-kehadiran.index') }}" method="GET">
        <input type="hidden" name="periode" value="{{ $periode }}">
        <label>Tanggal acuan
            <input type="date" name="tanggal" value="{{ $tanggal->toDateString() }}" max="{{ $today->toDateString() }}" required>
        </label>
        <button type="submit">Tampilkan</button>
    </form>
</details>
