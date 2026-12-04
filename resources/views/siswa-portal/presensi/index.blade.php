@extends('layouts.siswa')

@section('title', 'Riwayat Presensi')
@section('back_url', route('siswa.dashboard'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/siswa/presensi.css') }}">
@endpush

@section('content')
<div class="siswa-presensi" x-data="{ tab: @js(request()->query('tab') === 'harian' ? 'harian' : 'mapel') }">
    @include('siswa-portal.presensi.tab')
    @include('siswa-portal.presensi.filter')
    @include('siswa-portal.presensi.riwayat-ekbm')
    @include('siswa-portal.presensi.riwayat-harian')
</div>
@endsection
