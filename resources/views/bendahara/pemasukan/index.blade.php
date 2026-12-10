@extends('bendahara.layout')
@section('title', 'Penerimaan')
@section('width', 'ruang-pilihan penerimaan-padat')
@section('content')
<header class="kepala-halaman penerimaan-kepala">
    <div><h1>Penerimaan</h1><p>Pilih siswa untuk melihat tagihan dan menerima pembayaran.</p></div>
    @if($unit)
        <div class="aksi-pemasukan">
            <a href="{{ route('bendahara.spp.verifikasi', ['departemen_id' => $unit->id]) }}">Verifikasi Bukti</a>
            @include('bendahara.dialog-buka', ['dialog' => 'pemasukan-input', 'judul' => 'Tambah Pemasukan Lainnya', 'kolom' => 'request_id'])
                @include('bendahara.pemasukan.form-lain')
            </dialog>
        </div>
    @endif
</header>
@if($unit)
    <nav class="penerimaan-tautan" aria-label="Menu penerimaan">
        <a href="{{ route('bendahara.buku-tagihan', ['departemen_id' => $unit->id]) }}">Tagihan Siswa</a>
        <a href="{{ route('bendahara.spp', ['departemen_id' => $unit->id]) }}">Tagihan SPP</a>
        <a href="{{ route('bendahara.tagihan-lain', ['departemen_id' => $unit->id]) }}">Tagihan Lain</a>
        <a href="{{ route('bendahara.riwayat', ['departemen_id' => $unit->id]) }}">Riwayat Penerimaan</a>
        <a href="{{ route('bendahara.keringanan', ['departemen_id' => $unit->id]) }}">Keringanan</a>
        <a href="{{ route('bendahara.uang-saku', ['departemen_id' => $unit->id]) }}">Uang Saku</a>
    </nav>
    <div class="penerimaan-grid @if($siswaTerpilih) penerimaan-siswa-aktif @endif">
        @include('bendahara.pemasukan.daftar-siswa')
        @include('bendahara.pemasukan.detail-siswa')
    </div>
@else
    <p>Belum ada instansi aktif dalam cakupan akun ini.</p>
@endif
<script src="{{ asset('assets/bendahara/pembayaran.js') }}?v=2" defer></script>
@endsection
