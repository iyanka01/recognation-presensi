@extends('ponpes.layouts.app')
@section('title', 'Laporan Presensi Santri')
@section('content')
    <header class="school-heading school-heading-actions">
        <div><h1>Laporan &amp; Rekapitulasi Presensi Santri</h1><p>Ringkasan kehadiran per tanggal berdasarkan sesi Ponpes yang sudah diisi.</p></div>
        <a class="button school-primary" href="{{ route('ponpes.laporan', request()->only('dari', 'sampai', 'bulan', 'kelas', 'santri') + ['cetak' => 1]) }}" target="_blank" rel="noopener">Cetak Rekap (PDF)</a>
    </header>
    @include('ponpes.laporan.filter')
    @include('ponpes.laporan.matriks')
@endsection
