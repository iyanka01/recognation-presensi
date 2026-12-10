@php
    $jenisAwal = old('katalog_jenis', 'sekali');
    $sppTersedia = !$unit->spp_jenis_terdaftar || !$tarif;
@endphp
<form method="POST" action="{{ route('bendahara.tagihan-lain.jenis') }}" class="form-panel katalog-form" data-form-katalog
    data-iuran="{{ route('bendahara.tagihan-lain.jenis') }}" data-spp="{{ route('bendahara.spp.tarif') }}">
    @csrf
    <input type="hidden" name="departemen_id" value="{{ $unit->id }}">
    <input type="hidden" name="katalog_baru" value="1">
    <input type="hidden" name="jenis_form" value="katalog">
    <input type="hidden" name="pengaturan_terpadu" value="1">
    <input type="hidden" name="_method" value="PUT" data-khusus-spp disabled>
    <input type="hidden" name="kembali_ke_tarif" value="1" data-khusus-spp disabled>
    <div data-nama-iuran>
        <label for="katalog-nama">Nama biaya</label>
        <input id="katalog-nama" name="nama" value="{{ old('katalog_baru') ? old('nama') : '' }}" placeholder="Contoh: Seragam Sekolah" maxlength="120" required>
    </div>
    <div class="katalog-isian">
        <div>
            <label for="katalog-jenis">Jenis tagihan</label>
            <select id="katalog-jenis" name="katalog_jenis">
                <option value="sekali" @selected($jenisAwal === 'sekali')>Iuran sekali bayar</option>
                <option value="spp" @disabled(!$sppTersedia) @selected($sppTersedia && $jenisAwal === 'spp')>{{ $sppTersedia ? 'SPP bulanan' : 'SPP bulanan sudah terdaftar' }}</option>
            </select>
        </div>
        <div>
            <label for="katalog-nominal" data-label-nominal>Nominal per siswa (Rp)</label>
            <input id="katalog-nominal" name="nominal" type="number" min="1" max="1000000000" value="{{ old('katalog_baru') ? old('nominal') : '' }}" placeholder="Contoh: 150000" required>
        </div>
    </div>
    <div class="katalog-isian">
        @include('bendahara.referensi-pembayaran-input', ['awalan' => 'katalog-baru', 'modeForm' => 'katalog', 'nilai' => [], 'tanpaPetunjuk' => true])
    </div>
    <details class="pemasukan-opsional" data-rencana-spp hidden @if(old('mulai_tagihan') || $errors->hasAny(['total_pembayaran', 'jumlah_cicilan', 'mulai_tagihan'])) open @endif>
        <summary>Atur awal dan jumlah cicilan <small>Opsional</small></summary>
        <div class="form-panel terima-tambahan">
            <label for="katalog-mulai">Mulai tagihan</label>
            <input id="katalog-mulai" type="month" name="mulai_tagihan" value="{{ old('katalog_baru') ? old('mulai_tagihan') : '' }}" data-khusus-spp disabled>
            <label for="katalog-cicilan">Jumlah cicilan bulanan</label>
            <input id="katalog-cicilan" type="number" name="jumlah_cicilan" min="1" max="120" value="{{ old('katalog_baru') ? old('jumlah_cicilan') : '' }}" data-khusus-spp disabled>
            <label for="katalog-total">Total pembayaran (Rp)</label>
            <input id="katalog-total" type="number" name="total_pembayaran" min="1" max="120000000000" value="{{ old('katalog_baru') ? old('total_pembayaran') : '' }}" data-khusus-spp disabled>
        </div>
    </details>
    <div class="katalog-aksi">
        <button type="button" class="sekunder" data-dialog-tutup>Batal</button>
        <button type="submit" data-simpan-katalog>Simpan dan Siapkan Tagihan</button>
    </div>
</form>
