@extends('bendahara.layout')
@section('title', 'Kuitansi Pengeluaran')
@section('width', 'ruang-pilihan halaman-kuitansi')
@section('content')
<div class="aksi-panel aksi-cetak">
    <a href="{{ route('bendahara.pengeluaran', ['departemen_id' => $pengeluaran->departemen_id]) }}">← Pengeluaran</a>
    <button type="button" data-cetak-kuitansi="a5">Cetak A5</button>
</div>
<article class="lembar-kuitansi">
<header class="kuitansi-kop">
    <strong>{{ $globalLembaga?->nama_yayasan ?: $globalLembaga?->nama_lembaga }}</strong>
    <p>{{ $pengeluaran->departemen->nama_departemen }}</p>
    <h1>{{ $urutan ? 'Kuitansi Pengeluaran' : 'Bukti Pengeluaran' }}</h1>
</header>
<section class="kuitansi-isi">
    <dl class="kuitansi-identitas">
        <dt>Nomor</dt><dd>{{ $pengeluaran->nomor_kuitansi ?? 'KK-'.$pengeluaran->id }}@if($urutan)/{{ str_pad($urutan, 2, '0', STR_PAD_LEFT) }}@endif</dd>
        <dt>Tanggal</dt><dd>{{ $pengeluaran->tanggal->locale('id')->isoFormat('D MMMM Y') }}</dd>
        <dt>Keterangan</dt><dd>{{ $pengeluaran->keterangan }}</dd>
        <dt>Dibayar dari</dt><dd>{{ ucfirst($pengeluaran->sumber) }}</dd>
    </dl>
    <div class="spp-tabel">
        <table>
            <thead><tr><th>No.</th><th>Penerima</th><th>Nominal</th></tr></thead>
            <tbody>
                @foreach($penerima as $orang)
                    <tr><td>{{ $loop->iteration }}</td><td>{{ $orang['nama'] }}</td><td>Rp{{ number_format($orang['nominal'], 0, ',', '.') }}</td></tr>
                @endforeach
            </tbody>
            <tfoot><tr><th colspan="2" scope="row">Total</th><td>Rp{{ number_format($urutan ? $penerima[0]['nominal'] : $pengeluaran->nominal, 0, ',', '.') }}</td></tr></tfoot>
        </table>
    </div>
    <div class="kuitansi-ttd"><p>{{ $urutan ? 'Penerima' : 'Bendahara' }}</p><strong>{{ $urutan ? $penerima[0]['nama'] : '____________________' }}</strong></div>
</section>
</article>
<script src="{{ asset('assets/bendahara/cetak-kuitansi.js') }}" defer></script>
@endsection
