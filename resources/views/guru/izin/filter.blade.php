<nav class="guru-izin-filter" aria-label="Status persetujuan pengajuan">
    @foreach(['' => 'Semua'] + $opsiPersetujuan as $nilai => $label)
        <a href="{{ route('guru.izin.index', array_filter(['status' => $filterStatus, 'persetujuan' => $nilai])) }}"
           @if(($filterPersetujuan ?? '') === $nilai) aria-current="page" @endif>{{ $label }}</a>
    @endforeach
</nav>
<form class="guru-izin-jenis" method="GET" action="{{ route('guru.izin.index') }}">
    @if($filterPersetujuan)
        <input type="hidden" name="persetujuan" value="{{ $filterPersetujuan }}">
    @endif
    <label for="guru-izin-jenis">Jenis pengajuan</label>
    <select id="guru-izin-jenis" name="status">
        <option value="">Semua jenis</option>
        @foreach($kategoriList as $kategori)
            <option value="{{ $kategori }}" @selected($filterStatus === $kategori)>{{ $kategori }}</option>
        @endforeach
    </select>
    <button type="submit">Tampilkan</button>
</form>
