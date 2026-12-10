@extends('bendahara.layout')
@section('title', $tagihan->jenis_iuran_id ? 'Catat Pembayaran Tagihan' : 'Catat Pembayaran SPP')
@section('width', 'ruang-pilihan')
@section('content')
@if($tagihan->jenis_iuran_id)
    <a href="{{ route('bendahara.tagihan-lain', ['departemen_id' => $tagihan->departemen_id, 'jenis_iuran_id' => $tagihan->jenis_iuran_id]) }}">← Tagihan Lain</a>
    <h1>Catat Pembayaran Tagihan</h1>
@else
    <a href="{{ route('bendahara.spp', ['departemen_id' => $tagihan->departemen_id, 'bulan' => $tagihan->periode->format('Y-m')]) }}">← SPP Bulanan</a>
    <h1>Catat Pembayaran SPP</h1>
@endif
<p><strong>{{ $tagihan->nama_siswa }}</strong> · NIS {{ $tagihan->nis ?? '—' }} · Kelas {{ $tagihan->kelas }} · {{ $tagihan->departemen->nama_departemen }}</p>

@include('bendahara.dialog-buka', ['dialog' => 'pembayaran-input', 'judul' => 'Catat pembayaran', 'kolom' => 'tagihan_ids', 'langsung' => true])
@include('bendahara.pemasukan.form-bayar')
</dialog>
<script src="{{ asset('assets/bendahara/pembayaran.js') }}?v=2" defer></script>
@endsection
