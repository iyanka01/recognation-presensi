<form method="GET" action="{{ route($rute) }}" class="form-panel spp-kartu filter-panel">
    <div>
        <label for="filter-unit">Instansi</label>
        <select id="filter-unit" name="departemen_id">
            <option value="">Semua instansi</option>
            @foreach($instansi as $unit)
                <option value="{{ $unit->id }}" @selected(($filter['departemen_id'] ?? null) === $unit->id)>{{ $unit->nama_departemen }}</option>
            @endforeach
        </select>
    </div>
    @if($rute === 'bendahara.tunggakan')
        <div>
            <label for="filter-status-tagihan">Status tagihan</label>
            <select id="filter-status-tagihan" name="status">
                <option value="tunggakan" @selected(($filter['status'] ?? 'tunggakan') === 'tunggakan')>Lewat jatuh tempo</option>
                <option value="belum-lunas" @selected(($filter['status'] ?? null) === 'belum-lunas')>Semua belum lunas</option>
            </select>
        </div>
        <div>
            <label for="filter-bulan">Bulan tagihan</label>
            <input id="filter-bulan" type="month" name="bulan" value="{{ $filter['bulan'] ?? '' }}">
        </div>
    @else
        <div>
            <label for="filter-metode">Metode</label>
            <select id="filter-metode" name="metode">
                <option value="">Semua metode</option>
                <option value="tunai" @selected(($filter['metode'] ?? null) === 'tunai')>Tunai</option>
                <option value="transfer" @selected(($filter['metode'] ?? null) === 'transfer')>Transfer</option>
            </select>
        </div>
        <div><label for="filter-dari">Dari</label><input id="filter-dari" type="date" name="dari" value="{{ $filter['dari'] }}" required></div>
        <div><label for="filter-sampai">Sampai</label><input id="filter-sampai" type="date" name="sampai" value="{{ $filter['sampai'] }}" required></div>
    @endif
    <button type="submit">Terapkan filter</button>
</form>
