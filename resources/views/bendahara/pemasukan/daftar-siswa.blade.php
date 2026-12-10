<aside class="spp-kartu penerimaan-daftar" aria-label="Daftar siswa">
    <h2>Daftar Siswa</h2>
    @if($instansi->count() > 1)
        @include('bendahara.pilih-instansi', ['rute' => 'bendahara.pemasukan'])
    @else
        <p>{{ $unit->nama_departemen }}</p>
    @endif
    <form class="form-panel" method="GET" action="{{ route('bendahara.pemasukan') }}">
        <input type="hidden" name="departemen_id" value="{{ $unit->id }}">
        @if($jenis !== null)<input type="hidden" name="jenis" value="{{ $jenis }}">@endif
        <label for="kelas-penerimaan">Kelas</label>
        <select name="kelas_id" id="kelas-penerimaan">
            <option value="">Semua kelas</option>
            @foreach($kelas as $rombel)
                <option value="{{ $rombel->id }}" @selected(($filter['kelas_id'] ?? null) === $rombel->id)>{{ $rombel->nama_rombel }}</option>
            @endforeach
        </select>
        <label for="cari-siswa">Nama atau NIS</label>
        <input id="cari-siswa" name="cari" type="search" maxlength="120" value="{{ $filter['cari'] ?? '' }}" placeholder="Cari nama atau scan barcode NIS">
        <button type="submit" class="sekunder">Cari Siswa</button>
    </form>
    <ul class="penerimaan-siswa">
        @forelse($daftarSiswa as $siswa)
            <li><a href="{{ route('bendahara.pemasukan', array_replace($filter, ['departemen_id' => $unit->id, 'siswa_id' => $siswa->id, 'hasil' => $daftarSiswa->currentPage()])) }}"
                   @if($siswaTerpilih?->is($siswa)) aria-current="true" @endif>
                <strong>{{ $siswa->nama_lengkap }}</strong>
                <small>NIS {{ $siswa->nis }} · {{ $siswa->kelas?->nama_rombel }}</small>
            </a></li>
        @empty
            <li>Tidak ada siswa yang ditemukan.</li>
        @endforelse
    </ul>
    @include('bendahara.paginasi', ['halaman' => $daftarSiswa])
</aside>
