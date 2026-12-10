@extends('bendahara.layout')
@section('title', 'Riwayat Transaksi')
@section('width', 'ruang-pilihan')
@section('content')
<header class="kepala-halaman"><div><h1>Riwayat Transaksi</h1><p>Penerimaan iuran sekolah dan pemasukan lainnya.</p></div></header>
@include('bendahara.laporan.filter', ['rute' => 'bendahara.riwayat'])
<section class="spp-kartu spp-tabel" aria-label="Daftar transaksi">
    <table>
        <thead><tr><th scope="col">No.</th><th>Kuitansi</th><th>Tanggal bayar</th><th>Siswa / Penyetor</th><th>Instansi</th><th>Metode</th><th>Rekening / Dana</th><th>Total</th><th>Petugas</th></tr></thead>
        <tbody>
            @forelse($transaksi as $item)
                <tr><td>{{ ($transaksi instanceof \Illuminate\Contracts\Pagination\Paginator ? $transaksi->firstItem() : 1) + $loop->index }}</td>
                    <td><a href="{{ route('bendahara.spp.kuitansi', $item->id) }}">{{ $item->nomorCetak() }}</a></td>
                    <td>{{ $item->tanggal_bayar->locale('id')->isoFormat('D MMM Y') }}</td>
                    <td>{{ $item->tagihans->first()?->nama_siswa ?? $item->nama_penyetor ?? '—' }}</td>
                    <td>{{ $item->departemen->nama_departemen }}</td>
                    <td>{{ ucfirst($item->metode) }}</td>
                    <td>{{ $item->kode_rekening ?? '—' }}<br><small>{{ $item->kode_sumber_dana ?? '—' }}</small></td>
                    <td>Rp{{ number_format($item->total, 0, ',', '.') }}</td>
                    <td>{{ $item->nama_petugas }}</td>
                </tr>
            @empty
                <tr><td colspan="9">Belum ada transaksi pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
    @include('bendahara.paginasi', ['halaman' => $transaksi])
</section>
@endsection
