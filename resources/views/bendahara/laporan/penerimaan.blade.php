@extends('bendahara.layout')
@section('title', 'Laporan Keuangan')
@section('width', 'ruang-pilihan')
@section('content')
<header class="kepala-halaman">
    <div><h1>Laporan Keuangan</h1><p>{{ \Carbon\Carbon::parse($filter['dari'])->locale('id')->isoFormat('D MMM YYYY') }} – {{ \Carbon\Carbon::parse($filter['sampai'])->locale('id')->isoFormat('D MMM YYYY') }}</p></div>
    <div class="aksi-panel aksi-cetak">
        @if($cetak)
            <a href="{{ route('bendahara.laporan', $filter) }}">Kembali ke laporan</a>
            <button type="button" data-cetak-kuitansi>Cetak laporan</button>
        @else
            <a href="{{ route('bendahara.laporan', $filter + ['cetak' => 1]) }}">Tampilan cetak</a>
            <a class="tombol-panel" href="{{ route('bendahara.laporan.excel', $filter) }}">Unduh Excel</a>
        @endif
    </div>
</header>
@unless($cetak)
    @include('bendahara.laporan.filter', ['rute' => 'bendahara.laporan'])
@endunless
<section class="spp-kartu spp-tabel" aria-label="Ringkasan penerimaan">
    <h2>Penerimaan Iuran</h2>
    <table>
        <thead><tr><th scope="col">No.</th><th>Instansi</th><th>Metode</th><th>Jumlah transaksi</th><th>Penerimaan</th></tr></thead>
        <tbody>
            @forelse($ringkasan as $item)
                <tr><td>{{ ($ringkasan instanceof \Illuminate\Contracts\Pagination\Paginator ? $ringkasan->firstItem() : 1) + $loop->index }}</td>
                    <td>{{ $item->departemen->nama_departemen }}</td>
                    <td>{{ ucfirst($item->metode) }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>Rp{{ number_format($item->penerimaan, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada penerimaan pada periode ini.</td></tr>
            @endforelse
        </tbody>
        <tfoot><tr><th colspan="2" scope="row">Total</th><td>{{ $ringkasan->sum('jumlah') }}</td><td><strong>Rp{{ number_format($ringkasan->sum('penerimaan'), 0, ',', '.') }}</strong></td></tr></tfoot>
    </table>
</section>
<section class="spp-kartu spp-tabel laporan-keluar" aria-label="Ringkasan pengeluaran">
    <h2>Pengeluaran</h2>
    <table>
        <thead><tr><th scope="col">No.</th><th>Instansi</th><th>Sumber</th><th>Jumlah transaksi</th><th>Pengeluaran</th></tr></thead>
        <tbody>
            @forelse($pengeluaran as $item)
                <tr><td>{{ ($pengeluaran instanceof \Illuminate\Contracts\Pagination\Paginator ? $pengeluaran->firstItem() : 1) + $loop->index }}</td><td>{{ $item->departemen->nama_departemen }}</td><td>{{ ucfirst($item->sumber) }}</td>
                    <td>{{ $item->jumlah }}</td><td>Rp{{ number_format($item->pengeluaran, 0, ',', '.') }}</td></tr>
            @empty
                <tr><td colspan="5">Belum ada pengeluaran pada periode ini.</td></tr>
            @endforelse
        </tbody>
        <tfoot><tr><th colspan="2" scope="row">Total</th><td>{{ $pengeluaran->sum('jumlah') }}</td>
            <td><strong>Rp{{ number_format($pengeluaran->sum('pengeluaran'), 0, ',', '.') }}</strong></td></tr></tfoot>
    </table>
</section>
@if($cetak)<script src="{{ asset('assets/bendahara/pembayaran.js') }}" defer></script>@endif
@endsection
