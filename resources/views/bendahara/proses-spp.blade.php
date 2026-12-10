@extends('bendahara.layout')
@section('title', 'Proses Pembayaran SPP')
@section('width', 'ruang-pilihan')
@section('content')
<a href="{{ route('bendahara.spp.verifikasi') }}">← Verifikasi Pembayaran</a>
<h1>Pengajuan Pembayaran</h1>
<p>{{ $pengajuan->nama_siswa }} · {{ $pengajuan->departemen->nama_departemen }}</p>
<div class="spp-grid">
    <section class="spp-kartu">
        <h2>Bukti Transfer</h2>
        <p>Transfer pada {{ $pengajuan->tanggal_transfer->locale('id')->isoFormat('D MMMM Y') }}</p>
        @if($buktiTersedia)
            <a href="{{ route('bendahara.spp.bukti', $pengajuan->id) }}">Unduh bukti transfer</a>
        @else
            <p>Bukti transfer tidak tersedia.</p>
            @if($pengajuan->status === 'menunggu')<p>Pilih Minta perbaikan agar siswa bisa mengunggah ulang.</p>@endif
        @endif
        <p>Status <strong>{{ \App\Models\SppPengajuan::STATUS[$pengajuan->status] }}</strong></p>
        @if($pengajuan->catatan)<p>{{ $pengajuan->catatan }}</p>@endif
        @if($pengajuan->spp_pembayaran_id)
            <a href="{{ route('bendahara.spp.kuitansi', $pengajuan->spp_pembayaran_id) }}">Lihat kuitansi</a>
        @endif
    </section>
    <section class="spp-kartu">
        <h2>Tagihan yang Dipilih</h2>
        <ul>
            @foreach($pengajuan->tagihans as $item)
                <li>{{ $item->nama_iuran ?? ('SPP '.$item->periode->locale('id')->isoFormat('MMMM Y')) }} · Rp{{ number_format($item->nominal, 0, ',', '.') }}</li>
            @endforeach
        </ul>
        <p><strong>Total Rp{{ number_format($pengajuan->total, 0, ',', '.') }}</strong></p>
    </section>
</div>
@if($pengajuan->status === 'menunggu')
    <form method="POST" action="{{ route('bendahara.spp.putuskan', $pengajuan->id) }}" class="form-panel spp-kartu">
        @csrf @method('PATCH')
        <label for="aksi">Keputusan</label>
        <select id="aksi" name="aksi" required>
            <option value="">Pilih keputusan</option>
            <option value="setujui" @disabled(!$buktiTersedia) @selected($buktiTersedia && old('aksi') === 'setujui')>Setujui pembayaran</option>
            <option value="perbaikan" @selected(old('aksi') === 'perbaikan')>Minta perbaikan</option>
            <option value="tolak" @selected(old('aksi') === 'tolak')>Tolak pengajuan</option>
        </select>
        <label class="spp-konfirmasi"><input type="checkbox" name="mutasi_sesuai" value="1" @checked(old('mutasi_sesuai'))> Saya sudah mencocokkan transfer dan total dengan mutasi rekening.</label>
        <label for="catatan">Alasan jika meminta perbaikan atau menolak</label>
        <textarea id="catatan" name="catatan" maxlength="500" rows="3">{{ old('catatan') }}</textarea>
        <label class="spp-konfirmasi"><input type="checkbox" name="kirim_whatsapp" value="1" @checked(old('kirim_whatsapp'))> Kirim konfirmasi WhatsApp jika pembayaran disetujui</label>
        <button type="submit">Simpan keputusan</button>
    </form>
@endif
@endsection
