@extends('bendahara.layout')
@section('title', $judul)
@section('width', 'ruang-pilihan')
@section('content')
@php($perSiswa = $kelompok === 'per-siswa')
<header class="kepala-halaman"><div><h1>{{ $judul }}</h1><p>Ringkasan tagihan, pembayaran, dan sisa per periode.</p></div></header>
<form method="GET" class="form-panel spp-kartu filter-panel">
    <div><label for="departemen_id">Instansi</label><select id="departemen_id" name="departemen_id">
        <option value="">Semua instansi</option>
        @foreach($instansi as $unit)
            <option value="{{ $unit->id }}" @selected(($filter['departemen_id'] ?? null) === $unit->id)>{{ $unit->nama_departemen }}</option>
        @endforeach
    </select></div>
    @if($perSiswa)
        <div><label for="nama">Nama atau NIS</label><input id="nama" name="nama" value="{{ $filter['nama'] ?? '' }}"></div>
    @endif
    <div><label for="kelas">Nama kelas</label><input id="kelas" name="kelas" value="{{ $filter['kelas'] ?? '' }}"></div>
    <div><label for="dari">Dari bulan</label><input id="dari" name="dari" type="month" value="{{ $filter['dari'] ?? '' }}"></div>
    <div><label for="sampai">Sampai bulan</label><input id="sampai" name="sampai" type="month" value="{{ $filter['sampai'] ?? '' }}"></div>
    <button type="submit">Tampilkan</button>
</form>
<section class="spp-kartu spp-tabel">
    <table>
        <thead><tr><th>No.</th>@if($perSiswa)<th>Siswa</th>@endif<th>Kelas</th><th>Instansi</th><th>Tagihan</th><th>Dibayar</th><th>Sisa</th></tr></thead>
        <tbody>
        @forelse($daftar as $item)
            <tr><td>{{ $daftar->firstItem() + $loop->index }}</td>
                @if($perSiswa)<td>{{ $item->nama_siswa }}<br><small>{{ $item->nis }}</small></td>@endif
                <td>{{ $item->kelas }}</td><td>{{ $item->departemen?->nama_departemen }}</td>
                <td>Rp{{ number_format($item->total, 0, ',', '.') }}</td>
                <td>Rp{{ number_format($item->dibayar, 0, ',', '.') }}</td>
                <td>Rp{{ number_format($item->total - $item->dibayar, 0, ',', '.') }}</td></tr>
        @empty
            <tr><td colspan="{{ $perSiswa ? 7 : 6 }}">Belum ada tagihan untuk filter ini.</td></tr>
        @endforelse
        </tbody>
    </table>
    @include('bendahara.paginasi', ['halaman' => $daftar])
</section>
@endsection
