@extends('bendahara.layout')
@section('title', 'Tunggakan Iuran')
@section('width', 'ruang-pilihan')
@section('content')
<header class="kepala-halaman"><div><h1>Tunggakan Iuran</h1><p>Lihat tunggakan atau semua tagihan yang belum lunas.</p></div></header>
@include('bendahara.laporan.filter', ['rute' => 'bendahara.tunggakan'])
@foreach($belumTerdaftar as $unit)
    <p class="pesan-panel">{{ $unit->nama_departemen }} sudah memiliki tarif SPP.
        <a href="{{ route('bendahara.besar-pembayaran', ['departemen_id' => $unit->id]) }}#pengaturan-tarif">Daftarkan SPP Bulanan</a>
        agar tagihan bulanan bisa terbit otomatis.
    </p>
@endforeach
<section class="spp-kartu spp-tabel" aria-label="Daftar tunggakan">
    <h2>{{ $tagihan->total() }} tagihan · Rp{{ number_format($total, 0, ',', '.') }}</h2>
    <table>
        <thead><tr><th scope="col">No.</th><th>Siswa</th><th>Kelas dan instansi</th><th>Tagihan</th><th>Jatuh tempo</th><th>Sisa</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse($tagihan as $item)
                <tr><td>{{ ($tagihan instanceof \Illuminate\Contracts\Pagination\Paginator ? $tagihan->firstItem() : 1) + $loop->index }}</td>
                    <td>{{ $item->nama_siswa }} @if($item->nis)<br><small>NIS {{ $item->nis }}</small>@endif</td>
                    <td>{{ $item->kelas }} · {{ $item->departemen->nama_departemen }}</td>
                    <td>{{ $item->nama_iuran ?? ('SPP '.$item->periode->locale('id')->isoFormat('MMMM Y')) }}</td>
                    <td>{{ $item->jatuh_tempo->locale('id')->isoFormat('D MMM Y') }}</td>
                    <td>Rp{{ number_format($item->nominal, 0, ',', '.') }}</td>
                    <td>
                        @if($item->spp_pengajuan_id)
                            <a href="{{ route('bendahara.spp.proses', $item->spp_pengajuan_id) }}">Lihat pengajuan</a>
                        @elseif($item->siswa_id)
                            <a href="{{ route('bendahara.spp.bayar', $item->id) }}">Catat bayar</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">{{ $status === 'tunggakan' ? 'Tidak ada tunggakan. Tagihan yang belum jatuh tempo dapat dilihat lewat filter Semua belum lunas.' : 'Tidak ada tagihan belum lunas pada pilihan ini.' }}</td></tr>
            @endforelse
        </tbody>
    </table>
    @include('bendahara.paginasi', ['halaman' => $tagihan])
</section>
@endsection
