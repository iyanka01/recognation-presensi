@extends('layouts.guru')

@section('title', 'Dashboard Guru')
@section('body_class', 'guru-beranda-page')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
@endpush

@section('content')
<div class="guru-beranda space-y-4 pb-6">
    @include('guru.beranda.peringatan-akun')
    @include('guru.beranda.ringkasan-hari-ini')
    @include('guru.beranda.pintasan')
    @include('guru.beranda.kegiatan')
    @include('guru.beranda.informasi')
</div>

@include('guru.presensi.verifikasi-wajah')
@include('guru.presensi.hasil')
@include('guru.presensi.terkunci')
@include('guru.presensi.pulang-lebih-awal')
@endsection

@push('scripts')
@include('guru.presensi.skrip')
@endpush
