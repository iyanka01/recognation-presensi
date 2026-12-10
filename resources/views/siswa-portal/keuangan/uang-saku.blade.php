@extends('layouts.siswa')
@section('title', 'Uang Saku')
@section('back_url', route('siswa.keuangan.index'))
@section('content')
<div class="grid gap-4">
    <section class="rounded-2xl border border-emerald-200 bg-white p-4">
        <h1 class="font-bold text-slate-900">Saldo Uang Saku</h1>
        <p class="text-xl font-extrabold text-slate-900">Rp{{ number_format($rekening->sum('saldo'), 0, ',', '.') }}</p>
        @if($rekening->count() > 1)
            @foreach($rekening as $item)
                <p class="text-slate-600">{{ $item->departemen->nama_departemen }} · Rp{{ number_format($item->saldo, 0, ',', '.') }}</p>
            @endforeach
        @endif
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-4">
        <h2 class="font-bold text-slate-900">Isi Saldo</h2>
        @if($unit?->status === 'Aktif' && $unit->spp_nomor_rekening)
            <p class="my-2 text-slate-700">{{ $unit->spp_bank }} · {{ $unit->spp_nomor_rekening }}<br>Atas nama {{ $unit->spp_nama_pemilik }}</p>
            <form method="POST" enctype="multipart/form-data" action="{{ route('siswa.keuangan.uang-saku.store') }}" class="mt-3 grid gap-3">
                @csrf
                <input type="hidden" name="request_id" value="{{ old('request_id', $requestId) }}">
                <label class="grid gap-1 font-semibold">Nominal isi saldo (Rp)
                    <input name="nominal" type="number" min="1" max="1000000000" value="{{ old('nominal') }}" class="rounded-lg border border-slate-300 p-2" required>
                </label>
                @include('siswa-portal.keuangan.form-bukti', ['labelTombolBukti' => 'Ajukan isi saldo'])
            </form>
        @else
            <p class="text-slate-600">Rekening tujuan belum tersedia. Hubungi Bendahara.</p>
        @endif
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-4">
        <h2 class="font-bold text-slate-900">Pengajuan Isi Saldo</h2>
        @forelse($pengajuan as $item)
            <p class="my-2 text-slate-700">Rp{{ number_format($item->nominal, 0, ',', '.') }} · <strong>{{ \App\Models\UangSakuPengajuan::STATUS[$item->status] }}</strong>
                @if($item->catatan)<br>{{ $item->catatan }}@endif
            </p>
        @empty
            <p class="text-slate-600">Belum ada pengajuan isi saldo.</p>
        @endforelse
        @include('bendahara.paginasi', ['halaman' => $pengajuan->appends(['mutasi' => $mutasi->currentPage()])])
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-4">
        <h2 class="font-bold text-slate-900">Riwayat Uang Saku</h2>
        @forelse($mutasi as $item)
            <p class="my-2 text-slate-700">{{ $item->created_at->format('d/m/Y') }} · {{ $item->keterangan }} · <strong>{{ $item->jenis === 'masuk' ? '+' : '−' }}Rp{{ number_format($item->nominal, 0, ',', '.') }}</strong></p>
        @empty
            <p class="text-slate-600">Belum ada mutasi.</p>
        @endforelse
        @include('bendahara.paginasi', ['halaman' => $mutasi->appends(['pengajuan' => $pengajuan->currentPage()])])
    </section>
</div>
@endsection
