@extends('layouts.siswa')
@section('title', 'Iuran Wajib')
@section('back_url', route('siswa.keuangan.index'))
@section('content')
<div class="grid gap-4">
    <section aria-labelledby="tagihan-spp">
        <h1 id="tagihan-spp" class="mb-2 font-bold">Tagihan Sekolah</h1>
        <ul class="grid gap-2">
            @forelse($tagihan as $item)
                <li class="rounded-2xl border border-emerald-200 bg-white p-4">
                    <strong class="text-slate-900">{{ $item->nama_iuran ?? ('SPP '.$item->periode->locale('id')->isoFormat('MMMM Y')) }}</strong>
                    <p class="text-slate-600">{{ $item->departemen->nama_departemen }} · Jatuh tempo {{ $item->jatuh_tempo->locale('id')->isoFormat('D MMM Y') }}</p>
                    <p class="my-1 font-bold text-slate-900">Rp{{ number_format($item->nominal, 0, ',', '.') }}</p>
                    @if($item->potongan)
                        <p class="text-slate-600">Tarif awal Rp{{ number_format($item->nominal_awal, 0, ',', '.') }} · Potongan Rp{{ number_format($item->potongan, 0, ',', '.') }}</p>
                    @endif
                    @if($item->nominal === 0)
                        <span class="text-slate-600">Dibebaskan</span>
                    @elseif($item->spp_pembayaran_id)
                        <a class="underline" href="{{ route('siswa.keuangan.kuitansi', $item->spp_pembayaran_id) }}">Lunas · Lihat kuitansi</a>
                    @elseif($item->spp_pengajuan_id)
                        <span class="text-slate-600">Lihat status di Pengajuan Pembayaran</span>
                    @else
                        <a class="underline" href="{{ route('siswa.keuangan.bayar', $item->id) }}">Bayar tagihan</a>
                    @endif
                </li>
            @empty
                <li class="rounded-2xl border border-slate-200 bg-white p-4 text-slate-600">Belum ada tagihan sekolah.</li>
            @endforelse
        </ul>
        @include('bendahara.paginasi', ['halaman' => $tagihan->appends(['pengajuan' => $pengajuan->currentPage()])])
    </section>

    <section aria-labelledby="pengajuan-spp">
        <h2 id="pengajuan-spp" class="mb-2 font-bold">Pengajuan Pembayaran</h2>
        <ul class="grid gap-2">
            @forelse($pengajuan as $item)
                <li class="rounded-2xl border border-slate-200 bg-white p-4">
                    <strong class="text-slate-900">{{ \App\Models\SppPengajuan::STATUS[$item->status] }}</strong>
                    <p class="text-slate-600">{{ $item->tanggal_transfer->locale('id')->isoFormat('D MMM Y') }} · Rp{{ number_format($item->total, 0, ',', '.') }}</p>
                    @if($item->catatan)<p class="my-1 text-slate-700">{{ $item->catatan }}</p>@endif
                    @if($item->status === 'perbaikan')
                        <a class="underline" href="{{ route('siswa.keuangan.perbaikan', $item->id) }}">Perbarui bukti</a>
                    @endif
                </li>
            @empty
                <li class="text-slate-600">Belum ada pengajuan.</li>
            @endforelse
        </ul>
        @include('bendahara.paginasi', ['halaman' => $pengajuan->appends(['tagihan' => $tagihan->currentPage()])])
    </section>
</div>
@endsection
