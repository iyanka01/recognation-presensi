<nav aria-label="Pilih hari jadwal" class="grid grid-cols-4 gap-2">
    @foreach($hariList as $hari)
        <a href="{{ route('siswa.jadwal', ['hari' => $hari]) }}"
           @if($hari === $hariDipilih) aria-current="page" @endif
           @class([
               'flex min-h-11 items-center justify-center rounded-xl border px-1 py-2 text-xs font-bold',
               'border-emerald-800 bg-emerald-800 text-white' => $hari === $hariDipilih,
               'border-emerald-200 bg-white text-emerald-900 hover:bg-emerald-50' => $hari !== $hariDipilih,
           ])>{{ $hari }}</a>
    @endforeach
</nav>
