<form method="GET" action="{{ route('siswa.presensi') }}" rel="noopener" class="siswa-presensi-panel siswa-presensi-filter">
    <input type="hidden" name="tab" value="{{ $tab }}">
    <fieldset>
        <legend>Rentang tanggal khusus</legend>
        <div class="siswa-presensi-tanggal">
            <div>
                <label for="presensi-dari">Tanggal awal</label>
                <input id="presensi-dari" type="date" name="dari" value="{{ old('dari', $dari) }}" required>
            </div>
            <div>
                <label for="presensi-sampai">Tanggal akhir</label>
                <input id="presensi-sampai" type="date" name="sampai" value="{{ old('sampai', $sampai) }}" required>
            </div>
        </div>
    </fieldset>
    @if($tab === 'mapel')
        <div class="siswa-presensi-tanggal">
            <div>
                <label for="presensi-mapel">Mata pelajaran</label>
                <select id="presensi-mapel" name="mapel_id">
                    <option value="">Semua mata pelajaran</option>
                    @foreach($mapelTersedia as $mapel)
                        <option value="{{ $mapel->id }}" @selected(old('mapel_id', $mapelDipilih?->id) === $mapel->id)>{{ $mapel->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    @endif
    @foreach(['dari', 'sampai', 'mapel_id'] as $kolom)
        @error($kolom)
            <p role="alert" class="text-sm text-rose-700">{{ $message }}</p>
        @enderror
    @endforeach
    <div class="siswa-presensi-actions">
        <button type="submit">Tampilkan</button>
        @if($tab === 'mapel')
            <button type="submit" class="siswa-presensi-cetak" formaction="{{ route('siswa.presensi.cetak') }}" formtarget="_blank">Cetak laporan pelajaran</button>
        @endif
    </div>
</form>
