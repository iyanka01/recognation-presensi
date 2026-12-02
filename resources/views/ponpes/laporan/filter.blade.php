<form class="card fields school-filter" method="GET" action="{{ request()->url() }}">
    <label>Dari tanggal <input type="date" name="dari" value="{{ $bulan ? '' : $dari }}"></label>
    <label>Sampai tanggal <input type="date" name="sampai" value="{{ $bulan ? '' : $sampai }}"></label>
    <label>Atau per bulan <input type="month" name="bulan" value="{{ $bulan }}"></label>
    <label>Kelas Ponpes
        <select name="kelas">
            <option value="">Semua kelas</option>
            @foreach ($kelasList as $item)
                <option value="{{ $item->id }}" @selected($kelas == $item->id)>{{ $item->nama }}</option>
            @endforeach
        </select>
    </label>
    @if ($laporanJam)
        <label>Ustadz dan Ustadzah
            <select name="pengajar">
                <option value="">Semua pengajar</option>
                @foreach ($pengajarList as $item)
                    <option value="{{ $item->id }}" @selected($pengajarFilter == $item->id)>{{ $item->nama }}</option>
                @endforeach
            </select>
        </label>
    @elseif (request()->routeIs('ponpes.laporan'))
        <label>Santri
            <select name="santri">
                <option value="">Semua santri</option>
                @foreach ($santriList as $item)
                    <option value="{{ $item->id }}" @selected($santri === $item->id)>{{ $item->nama_lengkap }}</option>
                @endforeach
            </select>
        </label>
    @endif
    <button class="school-primary">Terapkan Filter</button>
    <a href="{{ request()->url() }}">Reset</a>
</form>
