@if(!$tarif && $katalog->isEmpty())
    <p>Belum ada biaya yang bisa ditagihkan.</p>
    <a href="{{ route('bendahara.besar-pembayaran', ['departemen_id' => $unit->id]) }}">Buka Katalog Biaya</a>
@else
    <form method="GET" action="{{ route('bendahara.buku-tagihan.pratinjau') }}" class="form-panel">
        <input type="hidden" name="departemen_id" value="{{ $unit->id }}">
        <p>{{ $unit->nama_departemen }}</p>
        @if($siswa)
            <label class="spp-konfirmasi"><input type="checkbox" name="siswa_id" value="{{ $siswa->id }}" checked> Hanya {{ $siswa->nama_lengkap }}</label>
        @endif
        <label for="paket-tahun">Tahun ajaran</label>
        <select id="paket-tahun" name="tahun_ajaran_id">
            <option value="">Semua tahun ajaran</option>
            @foreach($tahun as $item)<option value="{{ $item->id }}" @selected(old('tahun_ajaran_id', $filter['tahun_ajaran_id'] ?? null) === $item->id)>{{ $item->tahun_ajaran }}</option>@endforeach
        </select>
        <label for="paket-kelas">Kelas sasaran</label>
        <select id="paket-kelas" name="kelas_id">
            <option value="">Semua kelas</option>
            @foreach($kelas as $item)<option value="{{ $item->id }}" @selected(old('kelas_id', $filter['kelas_id'] ?? null) === $item->id)>{{ $item->nama_rombel }}</option>@endforeach
        </select>
        <fieldset class="spp-pilihan">
            <legend>Centang biaya yang akan ditagihkan</legend>
            @if($tarif)
                <label class="spp-pilihan-baris"><input type="checkbox" name="biaya[]" value="spp" @checked(in_array('spp', (array) old('biaya', [$filter['biaya_awal'] ?? null]), true))>
                    <span>SPP · semua bulan dalam periode tarif</span><strong>Rp{{ number_format($tarif->nominal, 0, ',', '.') }}</strong></label>
            @endif
            @foreach($katalog as $item)
                <label class="spp-pilihan-baris"><input type="checkbox" name="biaya[]" value="{{ $item->id }}" @checked(in_array((string) $item->id, (array) old('biaya', [$filter['biaya_awal'] ?? null]), true))>
                    <span>{{ $item->nama }} · sekali bayar</span><strong>Rp{{ number_format($item->nominal, 0, ',', '.') }}</strong></label>
            @endforeach
        </fieldset>
        <label for="batas-paket">Batas pembayaran iuran sekali bayar</label>
        <input id="batas-paket" name="jatuh_tempo" type="date" value="{{ old('jatuh_tempo') }}">
        <small>Jatuh tempo SPP mengikuti akhir masing-masing bulan. Isi tanggal ini hanya jika ada iuran sekali bayar yang dicentang.</small>
        <p>Tagihan yang sudah terbit akan ditampilkan di pratinjau dan dilewati saat dibuat ulang.</p>
        <button type="submit">Tinjau Tagihan</button>
    </form>
@endif
