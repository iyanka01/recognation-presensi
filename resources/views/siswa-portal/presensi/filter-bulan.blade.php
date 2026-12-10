<form method="GET" action="{{ route('siswa.presensi') }}" class="siswa-presensi-panel siswa-presensi-filter">
    <input type="hidden" name="tab" value="{{ $tab }}">
    @if($tab === 'mapel' && $mapelDipilih)
        <input type="hidden" name="mapel_id" value="{{ $mapelDipilih->id }}">
    @endif
    <div class="siswa-presensi-tanggal">
        <div>
            <label for="presensi-bulan">Rekap bulanan</label>
            <input id="presensi-bulan" type="month" name="bulan"
                   value="{{ $awal->format('Y-m') }}" required>
        </div>
        <div class="siswa-presensi-actions siswa-presensi-bulan-aksi">
            <button type="submit">Tampilkan Bulan</button>
        </div>
    </div>
    @error('bulan')
        <p role="alert" class="text-sm text-rose-700">{{ $message }}</p>
    @enderror
</form>
