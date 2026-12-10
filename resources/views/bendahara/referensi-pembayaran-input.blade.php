@unless($tanpaPetunjuk ?? false)<p>Kode berikut akan digunakan otomatis saat pembayaran dicatat.</p>@endunless
@foreach(['kode-rekening' => ['kode_rekening', 'Kode rekening pendapatan'], 'sumber-dana' => ['kode_sumber_dana', 'Sumber dana']] as $jenisReferensi => [$kolom, $label])
    <div>
        <label for="{{ $awalan }}-{{ $kolom }}">{{ $label }}</label>
        <select id="{{ $awalan }}-{{ $kolom }}" name="{{ $kolom }}">
            <option value="">Belum ditetapkan</option>
            @foreach($referensi[$jenisReferensi] ?? [] as $ref)
                <option value="{{ $ref->kode }}" @selected((old('jenis_form') === $modeForm ? old($kolom) : ($nilai[$kolom] ?? null)) === $ref->kode)>{{ $ref->kode }} · {{ $ref->nama }}</option>
            @endforeach
        </select>
        @if(empty($referensi[$jenisReferensi]))
            <small><a href="{{ route('bendahara.referensi', [$jenisReferensi, 'departemen_id' => $unit->id]) }}">Tambahkan melalui Referensi</a></small>
        @endif
    </div>
@endforeach
