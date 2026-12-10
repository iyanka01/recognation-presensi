<form id="pemasukan-lain" method="POST" action="{{ route('bendahara.pemasukan.store') }}" enctype="multipart/form-data" class="form-panel">
    @csrf
    <input type="hidden" name="departemen_id" value="{{ $unit->id }}">
    <input type="hidden" name="request_id" value="{{ old('request_id', $requestId) }}">
    <div class="pemasukan-kolom">
        <div>
            <label for="penyetor">Nama penyetor</label>
            <input id="penyetor" name="nama_penyetor" value="{{ old('nama_penyetor') }}" maxlength="120" placeholder="Nama orang atau lembaga" required>
        </div>
        <div>
            <label for="total">Nominal</label>
            <div class="pemasukan-rupiah"><span aria-hidden="true">Rp</span>
                <input id="total" name="total" type="number" min="1" max="1000000000000" step="1" value="{{ old('total') }}" aria-label="Nominal dalam rupiah" placeholder="0" required>
            </div>
        </div>
        <div>
            <label for="tanggal-bayar">Tanggal penerimaan</label>
            <input id="tanggal-bayar" name="tanggal_bayar" type="date" max="{{ today()->toDateString() }}" value="{{ old('tanggal_bayar', today()->toDateString()) }}" required>
        </div>
        <div>
            <label for="metode">Masuk ke</label>
            <select id="metode" name="metode" required>
                <option value="tunai" @selected(old('metode') === 'tunai')>Kas Tunai</option>
                <option value="transfer" @selected(old('metode') === 'transfer')>Rekening Bank</option>
            </select>
        </div>
    </div>
    <div>
        <label for="keterangan">Untuk pembayaran</label>
        <textarea id="keterangan" name="keterangan" maxlength="255" rows="2" placeholder="Contoh: Donasi perpustakaan" required>{{ old('keterangan') }}</textarea>
    </div>
    <details class="pemasukan-opsional" @if(old('kode_rekening') || old('kode_sumber_dana') || old('referensi') || $errors->has('bukti')) open @endif>
        <summary>Referensi dan bukti <small>Opsional</small></summary>
        <div class="pemasukan-kolom">
            @foreach(['kode-rekening' => ['kode_rekening', 'Kode rekening pendapatan'], 'sumber-dana' => ['kode_sumber_dana', 'Sumber dana']] as $jenis => [$kolom, $label])
                <div>
                    <label for="{{ $kolom }}">{{ $label }}</label>
                    <select id="{{ $kolom }}" name="{{ $kolom }}">
                        <option value="">{{ isset($referensi[$jenis]) ? 'Pilih referensi' : 'Belum ada referensi' }}</option>
                        @foreach($referensi[$jenis] ?? [] as $ref)
                            <option value="{{ $ref->kode }}" @selected(old($kolom) === $ref->kode)>{{ $ref->kode }} · {{ $ref->nama }}</option>
                        @endforeach
                    </select>
                </div>
            @endforeach
            <div><label for="referensi">Referensi transfer</label><input id="referensi" name="referensi" maxlength="100" value="{{ old('referensi') }}"></div>
            <div><label for="bukti">Bukti penerimaan</label><input id="bukti" name="bukti" type="file" accept="image/jpeg,image/png,application/pdf">
                <small>JPG, PNG, atau PDF hingga 5 MB.</small></div>
        </div>
    </details>
    <div class="pemasukan-aksi">
        <button type="button" class="sekunder" data-dialog-tutup>Batal</button>
        <button type="submit">Simpan Pemasukan</button>
    </div>
</form>
