@extends('layouts.siswa')

@section('title', 'Rekap Kehadiran')
@section('back_url', route('siswa.dashboard'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/siswa/presensi.css') }}">
@endpush

@section('content')
@php
    $tab = request()->query('tab') === 'mapel' ? 'mapel' : 'harian';
    $periode = ['dari' => $dari, 'sampai' => $sampai];
    $awal = \Carbon\Carbon::parse($dari)->locale('id');
    $akhir = \Carbon\Carbon::parse($sampai)->locale('id');
@endphp
<div class="siswa-presensi">
    <header class="siswa-presensi-hero">
        <h1>Rekap Kehadiran</h1>
        <p>{{ $siswa->nama_lengkap }} @if($siswa->kelas?->nama_rombel) · Kelas {{ $siswa->kelas->nama_rombel }} @endif</p>
    </header>

    @include('siswa-portal.presensi.tab')
    @include('siswa-portal.presensi.filter-bulan')
    @include('siswa-portal.presensi.filter')

    <section class="siswa-presensi-panel" aria-labelledby="ringkasan-kehadiran">
        <h2 id="ringkasan-kehadiran">Ringkasan {{ $tab === 'mapel' ? 'per Pelajaran' : 'Harian' }}</h2>
        <p class="siswa-presensi-periode">
            {{ $awal->isoFormat('D MMM Y') }}@if(!$awal->isSameDay($akhir)) – {{ $akhir->isoFormat('D MMM Y') }}@endif
        </p>
        @include('siswa-portal.presensi.ringkasan', [
            'catatan' => $tab === 'mapel' ? $riwayatMapel : $riwayatHarian,
            'satuan' => $tab === 'mapel' ? 'pertemuan' : 'hari',
        ])
    </section>

    @if($tab === 'mapel')
        @include('siswa-portal.presensi.riwayat-ekbm')
    @else
        @include('siswa-portal.presensi.riwayat-harian')
    @endif
</div>
@endsection
