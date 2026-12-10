@php
    $modeForm = (string) ($item?->id ?? 'baru');
    $formId = 'pengaturan-iuran-'.$modeForm;
    $memulihkan = old('jenis_form') === $modeForm;
@endphp
<form method="POST" action="{{ $item ? route('bendahara.tagihan-lain.jenis-update', $item->id) : route('bendahara.tagihan-lain.jenis') }}" class="form-panel katalog-form">
    @csrf
    @if($item) @method('PUT') @endif
    <input type="hidden" name="departemen_id" value="{{ $unit->id }}">
    <input type="hidden" name="jenis_form" value="{{ $modeForm }}">
    <input type="hidden" name="pengaturan_terpadu" value="1">
    <label for="{{ $formId }}-nama">Nama iuran</label>
    <input id="{{ $formId }}-nama" name="nama" value="{{ $memulihkan ? old('nama') : $item?->nama }}" maxlength="120" required>
    <div class="katalog-isian">
        <div><label for="{{ $formId }}-jenis">Jenis tagihan</label><input id="{{ $formId }}-jenis" value="Iuran sekali bayar" readonly></div>
        <div><label for="{{ $formId }}-nominal">Nominal per siswa (Rp)</label>
    <input id="{{ $formId }}-nominal" type="number" name="nominal" min="1" max="1000000000" value="{{ $memulihkan ? old('nominal') : $item?->nominal }}" required></div>
    </div>
    <div class="katalog-isian">
    @include('bendahara.referensi-pembayaran-input', ['awalan' => $formId, 'tanpaPetunjuk' => true, 'nilai' => $item?->only(['kode_rekening', 'kode_sumber_dana']) ?? []])
    </div>
    <div class="katalog-aksi"><button type="button" class="sekunder" data-dialog-tutup>Batal</button>
        <button type="submit">{{ $item ? 'Simpan Perubahan' : 'Simpan dan Siapkan Tagihan' }}</button></div>
</form>
