@extends('bendahara.layout')
@section('title', 'Verifikasi Pembayaran')
@section('width', 'ruang-pilihan')
@section('content')
<a href="{{ route('bendahara.pemasukan', ['departemen_id' => $departemenId]) }}">← Pemasukan</a>
<header class="kepala-halaman"><div><h1>Verifikasi Pembayaran</h1><p>Periksa bukti transfer untuk SPP dan tagihan lain.</p></div></header>
<form method="GET" action="{{ route('bendahara.spp.verifikasi') }}" class="form-panel spp-kartu filter-panel">
    <div>
        <label for="filter-status">Status</label>
        <select id="filter-status" name="status">
            <option value="">Semua status</option>
            @foreach(\App\Models\SppPengajuan::STATUS as $nilai => $label)
                <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="filter-instansi">Instansi</label>
        <select id="filter-instansi" name="departemen_id">
            <option value="">Semua instansi dalam cakupan</option>
            @foreach($instansi as $unit)
                <option value="{{ $unit->id }}" @selected($departemenId === $unit->id)>{{ $unit->nama_departemen }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit">Terapkan filter</button>
</form>
<div class="spp-kartu spp-tabel">
    <table>
        <thead><tr><th scope="col">No.</th><th>Siswa</th><th>Instansi</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse($pengajuan as $item)
                <tr><td>{{ ($pengajuan instanceof \Illuminate\Contracts\Pagination\Paginator ? $pengajuan->firstItem() : 1) + $loop->index }}</td>
                    <td>{{ $item->nama_siswa }}</td>
                    <td>{{ $item->departemen->nama_departemen }}</td>
                    <td>Rp{{ number_format($item->total, 0, ',', '.') }}</td>
                    <td><span class="status-panel status-{{ $item->status }}">{{ \App\Models\SppPengajuan::STATUS[$item->status] }}</span></td>
                    <td><a class="{{ $item->status === 'menunggu' ? 'tombol-panel' : 'tautan-panel' }}" href="{{ route('bendahara.spp.proses', $item->id) }}">{{ $item->status === 'menunggu' ? 'Proses' : 'Lihat detail' }}</a></td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada pengajuan pembayaran.</td></tr>
            @endforelse
        </tbody>
    </table>
    @include('bendahara.paginasi', ['halaman' => $pengajuan])
</div>
@endsection
