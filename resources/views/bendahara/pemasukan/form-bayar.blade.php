@php
    $dipilih = array_map('strval', (array) old('tagihan_ids', $pilihTagihanAwal ?? [$tagihan->id]));
    $awal = $pilihan->filter(fn ($item) => in_array((string) $item->id, $dipilih, true));
@endphp
<form method="POST" action="{{ route('bendahara.spp.bayar.store', $tagihan->id) }}" class="form-panel form-terima-bayar" data-form-pembayaran>
    @csrf
    <fieldset class="spp-pilihan terima-tagihan">
        <legend>Pilih tagihan yang dibayar</legend>
        <p>Centang satu atau beberapa tagihan. Nominal mengikuti tagihan siswa.</p>
        <div class="terima-tagihan-daftar">
            @foreach($pilihan as $item)
                <label class="spp-pilihan-baris">
                    <input type="checkbox" name="tagihan_ids[]" value="{{ $item->id }}" data-nominal="{{ $item->nominal }}"
                           @checked(in_array((string) $item->id, $dipilih, true))>
                    <span>{{ $item->nama_iuran ?? $item->periode->locale('id')->isoFormat('MMMM Y') }}
                        @php($kode = $referensiTagihan->get($item->id))
                        @if($kode['kode_rekening'] || $kode['kode_sumber_dana'])
                            <small class="tagihan-referensi">Rekening {{ $kode['kode_rekening'] ?? '—' }} · Dana {{ $kode['kode_sumber_dana'] ?? '—' }}</small>
                        @endif
                    </span>
                    <strong>Rp{{ number_format($item->nominal, 0, ',', '.') }}</strong>
                </label>
            @endforeach
        </div>
    </fieldset>
    <div class="terima-metode">
        <div>
            <label for="metode">Diterima melalui</label>
            <select id="metode" name="metode" required>
                <option value="tunai" @selected(old('metode') === 'tunai')>Tunai · Kas Tunai</option>
                <option value="transfer" @selected(old('metode') === 'transfer')>Transfer · Rekening Bank</option>
            </select>
        </div>
        <div>
            <label for="tanggal-bayar">Tanggal bayar</label>
            <input id="tanggal-bayar" name="tanggal_bayar" type="date" max="{{ today()->toDateString() }}" value="{{ old('tanggal_bayar', today()->toDateString()) }}" required>
        </div>
    </div>
    <details class="pemasukan-opsional" @if(old('nama_penyetor') || old('referensi') || old('kirim_whatsapp') || $errors->hasAny(['nama_penyetor', 'referensi', 'kirim_whatsapp'])) open @endif>
        <summary>Detail tambahan <small>Opsional</small></summary>
        <div class="form-panel terima-tambahan">
            <label for="nama_penyetor">Nama penyetor</label>
            <input id="nama_penyetor" name="nama_penyetor" maxlength="120" value="{{ old('nama_penyetor') }}">
            <div data-detail-transfer>
                <label for="referensi">Referensi transfer</label>
                <input id="referensi" name="referensi" maxlength="100" value="{{ old('referensi') }}">
            </div>
            <label class="spp-konfirmasi"><input type="checkbox" name="kirim_whatsapp" value="1" @checked(old('kirim_whatsapp'))> Kirim konfirmasi WhatsApp ke wali murid</label>
        </div>
    </details>
    <footer class="terima-total">
        <div aria-live="polite" aria-atomic="true">
            <small data-jumlah-tagihan>{{ $awal->isEmpty() ? 'Belum ada tagihan dipilih' : $awal->count().' tagihan dipilih' }}</small>
            <span>Total dibayar</span>
            <strong data-total-pembayaran>Rp{{ number_format($awal->sum('nominal'), 0, ',', '.') }}</strong>
        </div>
        <button type="submit">Simpan Pembayaran</button>
    </footer>
</form>
