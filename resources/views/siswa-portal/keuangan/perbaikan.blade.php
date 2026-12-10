@extends('layouts.siswa')
@section('title', 'Perbarui Bukti Transfer')
@section('back_url', route('siswa.keuangan.iuran'))
@section('content')
<section class="rounded-2xl border border-slate-200 bg-white p-4">
    <p class="font-bold text-slate-900">Total Rp{{ number_format($pengajuan->total, 0, ',', '.') }}</p>
    <p class="mt-1 text-slate-600">{{ $pengajuan->catatan }}</p>
    <form method="POST" enctype="multipart/form-data" action="{{ route('siswa.keuangan.perbaikan.update', $pengajuan->id) }}" class="mt-4 grid gap-3">
        @csrf @method('PUT')
        @include('siswa-portal.keuangan.form-bukti', ['tanggalBukti' => $pengajuan->tanggal_transfer->toDateString()])
    </form>
</section>
@endsection
