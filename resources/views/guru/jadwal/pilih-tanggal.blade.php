<form class="guru-jadwal-filter" method="GET" action="{{ route('guru.jadwal.index') }}">
    <label for="guru-jadwal-tanggal">Tanggal jadwal
        <input id="guru-jadwal-tanggal" type="date" name="tanggal" value="{{ $tanggal->toDateString() }}" required>
    </label>
    <button type="submit">Tampilkan</button>
</form>
