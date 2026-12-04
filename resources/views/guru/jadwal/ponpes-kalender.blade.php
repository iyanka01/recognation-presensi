@php
    $bulan = \Carbon\CarbonImmutable::parse($tanggal)->locale('id')->startOfMonth();
    $parameter = ['mode' => 'ponpes', 'tampilan' => 'kalender'];
@endphp
<section class="agenda-ponpes-kalender" aria-labelledby="agenda-ponpes-bulan">
    <div class="agenda-ponpes-bulan">
        <a href="{{ route('absensi-mapel.index', $parameter + ['tanggal' => $bulan->subMonth()->toDateString()]) }}" aria-label="Bulan sebelumnya">‹</a>
        <h2 id="agenda-ponpes-bulan">{{ $bulan->isoFormat('MMMM YYYY') }}</h2>
        <a href="{{ route('absensi-mapel.index', $parameter + ['tanggal' => $bulan->addMonth()->toDateString()]) }}" aria-label="Bulan berikutnya">›</a>
    </div>
    <div class="agenda-ponpes-hari">
        @foreach(['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $hariPekan)
            <span>{{ $hariPekan }}</span>
        @endforeach
        @for($offset = 1; $offset < $bulan->dayOfWeekIso; $offset++)
            <span aria-hidden="true"></span>
        @endfor
        @for($nomor = 1; $nomor <= $bulan->daysInMonth; $nomor++)
            @php($hariKalender = $bulan->day($nomor))
            <a href="{{ route('absensi-mapel.index', $parameter + ['tanggal' => $hariKalender->toDateString()]) }}"
               aria-label="{{ $hariKalender->isoFormat('dddd, D MMMM YYYY') }}"
               @if($tanggal === $hariKalender->toDateString()) aria-current="date" @endif>{{ $nomor }}</a>
        @endfor
    </div>
</section>
