@extends('layouts.app')

@section('title', 'Laporan Pelanggaran')

@section('content')
<div class="tema-pelanggaran mx-auto max-w-7xl space-y-5">
    @include('pelanggaran.header', [
        'judul' => 'Laporan Pelanggaran',
        'ikonJudul' => 'ti-chart-bar',
        'deskripsi' => 'Lihat jumlah kejadian dan total poin pelanggaran per siswa dan kelas.',
    ])
    @include('pelanggaran.pesan')
    @include('pelanggaran.catatan.filter', ['filterUrl' => route('pelanggaran.laporan')])
    @include('pelanggaran.laporan.ringkasan')
    @include('pelanggaran.laporan.tabel')
</div>
@endsection
