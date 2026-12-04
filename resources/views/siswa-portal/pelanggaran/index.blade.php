@extends('layouts.siswa')

@section('title', 'Pelanggaran Siswa')
@section('back_url', route('siswa.dashboard'))

@section('content')
<div class="space-y-4">
    <header class="rounded-3xl bg-emerald-900 p-5 text-white">
        <h1 class="text-xl font-extrabold">Pelanggaran Siswa</h1>
        <p class="mt-1 text-sm text-emerald-100">Lihat catatan pelanggaran dan surat sanksi dari sekolah.</p>
    </header>

    <dl class="grid grid-cols-2 gap-3">
        <div class="rounded-2xl border border-emerald-100 bg-white p-3.5">
            <dt class="text-xs font-semibold text-emerald-900">Jumlah catatan</dt>
            <dd class="mt-1 text-xl font-extrabold tabular-nums text-emerald-950">{{ number_format($pelanggaran->total(), 0, ',', '.') }}</dd>
        </div>
        <div class="rounded-2xl border border-emerald-100 bg-emerald-50 p-3.5">
            <dt class="text-xs font-semibold text-emerald-900">Total poin</dt>
            <dd class="mt-1 text-xl font-extrabold tabular-nums text-emerald-950">{{ number_format($totalPoin, 0, ',', '.') }}</dd>
        </div>
    </dl>

    @include('siswa-portal.pelanggaran.riwayat')
    @include('siswa-portal.pelanggaran.sanksi')
</div>
@endsection
