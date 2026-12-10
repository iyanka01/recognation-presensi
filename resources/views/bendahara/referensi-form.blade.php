@php
    $formId = 'ref-'.($item?->id ?? 'baru');
    $memulihkan = old('referensi_form') === (string) ($item?->id ?? 'baru');
@endphp
        <form method="POST" action="{{ $item ? route('bendahara.referensi.update', [$jenis, $item->id]) : route('bendahara.referensi.store', $jenis) }}" class="form-panel">
            @if($jenis === 'tahun-buku')
                <p>Kode tahun buku dipakai pada nomor kuitansi untuk transaksi dalam rentang tanggal ini. Contoh kode <strong>2026-2027</strong>.</p>
            @endif
            @csrf
            @if($item) @method('PUT') @endif
            <input type="hidden" name="referensi_form" value="{{ $item?->id ?? 'baru' }}">
            <input type="hidden" name="departemen_id" value="{{ $unit->id }}">
            <label for="{{ $formId }}-kode">Kode</label><input id="{{ $formId }}-kode" name="kode" value="{{ $memulihkan ? old('kode', $item?->kode) : $item?->kode }}" maxlength="24" required>
            <label for="{{ $formId }}-nama">Nama</label><input id="{{ $formId }}-nama" name="nama" value="{{ $memulihkan ? old('nama', $item?->nama) : $item?->nama }}" maxlength="120" required>
            @if($jenis === 'tahun-buku')
                <label for="{{ $formId }}-mulai">Tanggal mulai</label><input id="{{ $formId }}-mulai" name="mulai" type="date" value="{{ $memulihkan ? old('mulai', $item?->mulai) : $item?->mulai }}" required>
                <label for="{{ $formId }}-selesai">Tanggal selesai</label><input id="{{ $formId }}-selesai" name="selesai" type="date" value="{{ $memulihkan ? old('selesai', $item?->selesai) : $item?->selesai }}" required>
            @endif
            @if($jenis === 'kode-rekening')
                @php($arus = $memulihkan ? old('arus_kas') : $item?->arus_kas)
                <label for="{{ $formId }}-arus">Jenis arus kas</label>
                <select id="{{ $formId }}-arus" name="arus_kas" required>
                    <option value="">Pilih jenis</option>
                    <option value="pemasukan" @selected($arus === 'pemasukan')>Pemasukan</option>
                    <option value="pengeluaran" @selected($arus === 'pengeluaran')>Pengeluaran</option>
                </select>
            @endif
            <button type="submit">Simpan {{ $jenis === 'kode-rekening' ? 'Pos' : 'Referensi' }}</button>
        </form>
