@if($unit)
<form method="GET" action="{{ route($rute, $parameterRute ?? []) }}" class="form-panel spp-kartu filter-panel pilih-instansi">
    <div>
        <label for="pilih-instansi">Instansi</label>
        <select id="pilih-instansi" name="departemen_id">
            @foreach($instansi as $item)
                <option value="{{ $item->id }}" @selected($item->is($unit))>{{ $item->nama_departemen }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="sekunder">Buka instansi</button>
</form>
@endif
