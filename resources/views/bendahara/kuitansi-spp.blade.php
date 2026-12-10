@extends('bendahara.layout')
@section('title', 'Kuitansi Pembayaran')
@section('width', 'ruang-pilihan halaman-kuitansi')
@section('content')
@php
    $pemasukanLain = $pembayaran->jenis_pemasukan === 'lain';
    $identitas = $pembayaran->tagihans->first();
    $iuranLain = (bool) $identitas?->jenis_iuran_id;
@endphp
<div class="aksi-panel aksi-cetak">
    @if($portalSiswa ?? false)
        <a href="{{ route('siswa.keuangan.iuran') }}">← Iuran Wajib</a>
    @else
        <a href="{{ route('bendahara.pemasukan', ['departemen_id' => $pembayaran->departemen_id, 'siswa_id' => $identitas?->siswa_id, 'jenis' => $identitas?->jenis_iuran_id]) }}">← Penerimaan</a>
    @endif
    <label for="lebar-termal">Lebar termal
        <select id="lebar-termal"><option value="58">58 mm</option><option value="80">80 mm</option></select>
    </label>
    <button type="button" data-cetak-kuitansi="termal">Cetak Termal</button>
    <button type="button" data-cetak-kuitansi="a5">Cetak A5</button>
    @if($pemasukanLain && $pembayaran->bukti && !($portalSiswa ?? false))
        <a href="{{ route('bendahara.pemasukan.bukti', $pembayaran->id) }}">Unduh bukti</a>
    @endif
</div>
<article class="lembar-kuitansi">
<header class="kuitansi-kop">
    <strong class="kuitansi-yayasan">{{ $globalLembaga?->nama_yayasan ?: $globalLembaga?->nama_lembaga }}</strong>
    <p class="kuitansi-instansi">{{ $pembayaran->departemen->nama_departemen }}</p>
    <h1>Kuitansi Penerimaan</h1>
    <small>{{ $pemasukanLain ? 'Pemasukan Lainnya' : ($iuranLain ? 'Kuitansi Iuran Sekolah' : 'SPP') }}</small>
</header>
<section class="kuitansi-isi">
    <dl class="kuitansi-identitas">
        <dt>No. kuitansi</dt><dd class="kuitansi-nomor">{{ $pembayaran->nomorCetak() }}</dd>
        @if($pembayaran->nama_penyetor)<dt>Diterima dari</dt><dd>{{ $pembayaran->nama_penyetor }}</dd>@endif
        @if($identitas)<dt>Siswa</dt><dd><strong>{{ $identitas->nama_siswa }}</strong><br><span class="kuitansi-siswa-meta">NIS {{ $identitas->nis ?? '—' }} · Kelas {{ $identitas->kelas }}</span></dd>@endif
        <dt>Tanggal bayar</dt><dd>{{ $pembayaran->tanggal_bayar->locale('id')->isoFormat('D MMMM Y') }}</dd>
        <dt>Metode</dt><dd>{{ ucfirst($pembayaran->metode) }}</dd>
        @if($pembayaran->referensi)<dt>Referensi</dt><dd>{{ $pembayaran->referensi }}</dd>@endif
            @if($pembayaran->kode_rekening)<dt>Kode rekening</dt><dd>{{ $pembayaran->kode_rekening }}</dd>@endif
            @if($pembayaran->kode_sumber_dana)<dt>Sumber dana</dt><dd>{{ $pembayaran->kode_sumber_dana }}</dd>@endif
        <dt class="kuitansi-petugas">Petugas</dt><dd class="kuitansi-petugas">{{ $pembayaran->nama_petugas }}</dd>
    </dl>
    <div class="spp-tabel">
        <table aria-label="Rincian pembayaran">
            <thead><tr><th scope="col">{{ $pemasukanLain ? 'Keterangan' : ($iuranLain ? 'Tagihan' : 'Periode SPP') }}</th><th scope="col">Dibayar</th></tr></thead>
            <tbody>
                @if($pemasukanLain)
                    <tr><td>{{ $pembayaran->keterangan }}</td><td>Rp{{ number_format($pembayaran->total, 0, ',', '.') }}</td></tr>
                @endif
                @foreach($pembayaran->tagihans as $tagihan)
                    <tr><td>{{ $tagihan->nama_iuran ?? $tagihan->periode->locale('id')->isoFormat('MMMM Y') }}</td><td>Rp{{ number_format($tagihan->nominal, 0, ',', '.') }}</td></tr>
                @endforeach
            </tbody>
            <tfoot><tr><th scope="row">Total Diterima</th><td><strong>Rp{{ number_format($pembayaran->total, 0, ',', '.') }}</strong></td></tr></tfoot>
        </table>
    </div>
    <div class="kuitansi-ttd"><p>Bendahara Penerima</p><strong>{{ $pembayaran->nama_petugas }}</strong></div>
</section>
</article>
<script src="{{ asset('assets/bendahara/cetak-kuitansi.js') }}" defer></script>
@endsection
