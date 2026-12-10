@extends('layouts.siswa')
@section('title', 'Keuangan')
@section('back_url', route('siswa.dashboard'))
@section('content')
<div class="grid gap-3">
    <a href="{{ route('siswa.keuangan.iuran') }}" class="block rounded-2xl border border-emerald-200 bg-white p-4">
        <h1 class="font-bold text-slate-900">Iuran Wajib</h1>
        <p class="mt-1 text-slate-600">Lihat SPP dan tagihan sekolah lain, unggah bukti transfer, dan buka kuitansi.</p>
    </a>
    <a href="{{ route('siswa.keuangan.uang-saku') }}" class="block rounded-2xl border border-emerald-200 bg-white p-4">
        <h2 class="font-bold text-slate-900">Uang Saku</h2>
        <p class="mt-1 text-slate-600">Lihat saldo, isi saldo, dan pantau pengeluaran.</p>
    </a>
</div>
@endsection
