<form method="GET" action="{{ route('absensi-mapel.index') }}" class="absen-mapel-filter">
    @if($modePonpes ?? false)
        <input type="hidden" name="mode" value="ponpes">
    @endif
    <div>
        <label for="absen-mapel-tanggal">Tanggal absensi</label>
        <input id="absen-mapel-tanggal" type="date" name="tanggal" value="{{ $tanggal }}"
               required>
    </div>
    <button type="submit">Tampilkan</button>
</form>
