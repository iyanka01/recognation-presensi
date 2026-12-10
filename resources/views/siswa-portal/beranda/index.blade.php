@extends('layouts.siswa')
@section('title', 'Beranda')

@section('content')
<div class="siswa-beranda">
    @if($needChangePassword)
    <div class="siswa-beranda-peringatan text-white rounded-2xl p-3.5 shadow-md flex items-center justify-between gap-3 text-xs">
        <div class="flex items-center gap-2.5">
            <span class="text-base">⚠️</span>
            <span>Password akun Anda masih default (<b>siswa123</b>). Silakan ubah demi keamanan.</span>
        </div>
        <a href="{{ route('siswa.password') }}" class="px-3 py-1.5 bg-white text-emerald-800 font-bold rounded-xl shrink-0 shadow-sm">
            Ubah
        </a>
    </div>
    @endif
    @include('siswa-portal.beranda.identitas')
    @if($tagihanSppBulanIni)
        <a href="{{ route('siswa.keuangan.iuran') }}" class="rounded-2xl border border-emerald-200 bg-white px-4 py-3 text-slate-800">
            <strong>Tagihan SPP Bulan Ini</strong>
            <span class="mt-1 block text-slate-600">
                {{ $tagihanSppBulanIni->periode->locale('id')->isoFormat('MMMM Y') }} · Rp{{ number_format($tagihanSppBulanIni->nominal, 0, ',', '.') }}
                @if($tagihanSppBulanIni->nominal === 0) · Dibebaskan
                @elseif($tagihanSppBulanIni->spp_pembayaran_id) · Lunas
                @elseif($tagihanSppBulanIni->spp_pengajuan_id) · Ada pengajuan
                @endif
            </span>
        </a>
    @endif
    @include('siswa-portal.beranda.pintasan')
    @include('siswa-portal.beranda.pengumuman')
</div>
@endsection
